<?php
require_once "includes/auth.php";
require_once "config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cotizaciones.php");
    exit;
}

$cliente_id = $_POST["cliente_id"];
$forma_pago = $_POST["forma_pago"];
$vigencia_hasta = $_POST["vigencia_hasta"];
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
        $subtotal = $cantidad * $precio_unitario;

        if ($cantidad > 0 && $precio_unitario > 0) {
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
    die("Debes agregar al menos un producto válido.");
}

$descuento = 0;
$total = $subtotal_general;
$folio = "COT-M-" . time();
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
    $sql = "INSERT INTO cotizaciones (
        folio, cliente_id, usuario_id, fecha_cotizacion, vigencia_hasta,
        forma_pago, cliente_nombre_snapshot, cliente_telefono_snapshot,
        subtotal, descuento, total, observaciones, estado, venta_id
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pendiente', NULL)";

    $observaciones = "Cotización múltiple registrada desde sistema";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "siisssssddds",
        $folio,
        $cliente_id,
        $usuario_id,
        $fecha,
        $vigencia_hasta,
        $forma_pago,
        $cliente_nombre,
        $cliente_telefono,
        $subtotal_general,
        $descuento,
        $total,
        $observaciones
    );
    $stmt->execute();

    $cotizacion_id = $conn->insert_id;

    $sql_detalle = "INSERT INTO detalle_cotizaciones (
        cotizacion_id, producto_id, cantidad, precio_unitario, subtotal
    ) VALUES (?, ?, ?, ?, ?)";

    $stmt_detalle = $conn->prepare($sql_detalle);

    foreach ($items_validos as $item) {
        $stmt_detalle->bind_param(
            "iiidd",
            $cotizacion_id,
            $item["producto_id"],
            $item["cantidad"],
            $item["precio_unitario"],
            $item["subtotal"]
        );

        $stmt_detalle->execute();
    }

    $conn->commit();

    header("Location: cotizacion_ver.php?id=" . $cotizacion_id);
    exit;

} catch (Exception $e) {
    $conn->rollback();
    die("Error al guardar cotización múltiple: " . $e->getMessage());
}