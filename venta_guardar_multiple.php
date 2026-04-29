<?php
require_once "includes/auth.php";
require_once "config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ventas.php");
    exit;
}

$cliente_id = $_POST["cliente_id"];
$forma_pago = $_POST["forma_pago"];
$productos = $_POST["productos"];

$items_validos = [];
$subtotal_general = 0;

foreach ($productos as $item) {
    if (
        !empty($item["producto_id"]) &&
        !empty($item["cantidad"]) &&
        !empty($item["precio_unitario"])
    ) {
        $producto_id = (int)$item["producto_id"];
        $cantidad = (int)$item["cantidad"];
        $precio_unitario = (float)$item["precio_unitario"];

        if ($cantidad > 0 && $precio_unitario > 0) {

            $sql_stock = "SELECT nombre, stock_actual 
                          FROM productos 
                          WHERE id = ?";

            $stmt_stock = $conn->prepare($sql_stock);
            $stmt_stock->bind_param("i", $producto_id);
            $stmt_stock->execute();
            $stock_data = $stmt_stock->get_result()->fetch_assoc();

            if (!$stock_data) {
                $_SESSION["error"] = "Producto no encontrado.";
                header("Location: venta_crear_multiple.php");
                exit;
            }

            if ($cantidad > $stock_data["stock_actual"]) {
                $_SESSION["error"] = "Stock insuficiente para el producto: " . $stock_data["nombre"] .
                    " (Disponible: " . $stock_data["stock_actual"] .
                    ", Solicitado: " . $cantidad . ")";

                header("Location: venta_crear_multiple.php");
                exit;
            }

            $sql_precio = "SELECT precio 
                           FROM productos_precios 
                           WHERE producto_id = ? 
                           AND cantidad_minima <= ? 
                           AND (cantidad_maxima IS NULL OR cantidad_maxima >= ?)
                           AND estado = 1
                           ORDER BY cantidad_minima DESC 
                           LIMIT 1";

            $stmt_precio = $conn->prepare($sql_precio);
            $stmt_precio->bind_param("iii", $producto_id, $cantidad, $cantidad);
            $stmt_precio->execute();
            $result_precio = $stmt_precio->get_result();

            if ($row_precio = $result_precio->fetch_assoc()) {
                $precio_unitario = (float)$row_precio["precio"];
            }

            $subtotal = $cantidad * $precio_unitario;

            $items_validos[] = [
                "producto_id" => $producto_id,
                "cantidad" => $cantidad,
                "precio_unitario" => $precio_unitario,
                "subtotal" => $subtotal
            ];

            $subtotal_general += $subtotal;
        }
    }
}

if (count($items_validos) === 0) {
    $_SESSION["error"] = "Debes agregar al menos un producto válido.";
    header("Location: venta_crear_multiple.php");
    exit;
}

$descuento = 0;
$total_inicial = $subtotal_general;
$folio = "VTA-M-" . time();
$usuario_id = $_SESSION["usuario_id"];
$fecha = date("Y-m-d");

$sql_cliente = "SELECT nombre_completo, razon_social, telefono FROM clientes WHERE id = ?";
$stmt_cliente = $conn->prepare($sql_cliente);
$stmt_cliente->bind_param("i", $cliente_id);
$stmt_cliente->execute();
$cliente_data = $stmt_cliente->get_result()->fetch_assoc();

$cliente_nombre = $cliente_data["razon_social"] ?: $cliente_data["nombre_completo"];
$cliente_telefono = $cliente_data["telefono"];

$conn->begin_transaction();

try {
    $sql = "INSERT INTO ventas (
        folio, cliente_id, usuario_id, fecha_venta, forma_pago,
        cliente_nombre_snapshot, cliente_telefono_snapshot,
        subtotal, descuento, iva, total, observaciones, estado
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0.00, ?, ?, 'registrada')";

    $observaciones = "Venta múltiple registrada desde sistema";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "siissssddds",
        $folio,
        $cliente_id,
        $usuario_id,
        $fecha,
        $forma_pago,
        $cliente_nombre,
        $cliente_telefono,
        $subtotal_general,
        $descuento,
        $total_inicial,
        $observaciones
    );
    $stmt->execute();

    $venta_id = $conn->insert_id;

    $sql_detalle = "INSERT INTO detalle_ventas (
        venta_id, producto_id, cantidad, precio_unitario, subtotal
    ) VALUES (?, ?, ?, ?, ?)";

    $stmt_detalle = $conn->prepare($sql_detalle);

    foreach ($items_validos as $item) {
        $stmt_detalle->bind_param(
            "iiidd",
            $venta_id,
            $item["producto_id"],
            $item["cantidad"],
            $item["precio_unitario"],
            $item["subtotal"]
        );

        $stmt_detalle->execute();
    }

    $conn->commit();

    $_SESSION["success"] = "Venta registrada correctamente.";
    header("Location: venta_ver.php?id=" . $venta_id);
    exit;

} catch (Exception $e) {
    $conn->rollback();

    $_SESSION["error"] = "Error al guardar venta múltiple: " . $e->getMessage();
    header("Location: venta_crear_multiple.php");
    exit;
}