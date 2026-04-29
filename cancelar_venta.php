<?php
require_once "includes/auth.php";
require_once "config/database.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data["venta_id"])) {
    echo json_encode([
        "success" => false,
        "message" => "No llegó el ID de venta"
    ]);
    exit;
}

$venta_id = (int)$data["venta_id"];
$usuario_id = $_SESSION["usuario_id"];

// Verificar venta
$sql = "SELECT * FROM ventas WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $venta_id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "Venta no encontrada"
    ]);
    exit;
}

$venta = $resultado->fetch_assoc();

if ($venta["estado"] === "cancelada") {
    echo json_encode([
        "success" => false,
        "message" => "La venta ya está cancelada"
    ]);
    exit;
}

$conn->begin_transaction();

try {
    // Obtener detalle
    $sql = "SELECT * FROM detalle_ventas WHERE venta_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $venta_id);
    $stmt->execute();
    $detalles = $stmt->get_result();

    while ($item = $detalles->fetch_assoc()) {

        $producto_id = $item["producto_id"];
        $cantidad = $item["cantidad"];

        // Obtener stock actual
        $sql = "SELECT stock_actual FROM productos WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $producto_id);
        $stmt->execute();
        $prod = $stmt->get_result()->fetch_assoc();

        $stock_antes = $prod["stock_actual"];
        $stock_despues = $stock_antes + $cantidad;

        // Actualizar stock
        $sql = "UPDATE productos SET stock_actual = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $stock_despues, $producto_id);
        $stmt->execute();

        // Registrar movimiento
        $sql = "INSERT INTO movimientos_inventario (
            producto_id,
            tipo_movimiento,
            referencia_id,
            referencia_tabla,
            cantidad,
            stock_antes,
            stock_despues,
            motivo,
            usuario_id,
            fecha_movimiento
        ) VALUES (?, 'cancelacion_venta', ?, 'ventas', ?, ?, ?, ?, ?, NOW())";

        $motivo = "Cancelación de venta ID " . $venta_id;

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "iiiiisi",
            $producto_id,
            $venta_id,
            $cantidad,
            $stock_antes,
            $stock_despues,
            $motivo,
            $usuario_id
        );
        $stmt->execute();
    }

    // Cambiar estado
    $sql = "UPDATE ventas SET estado = 'cancelada' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $venta_id);
    $stmt->execute();

    $conn->commit();

    echo json_encode([
        "success" => true,
        "message" => "Venta cancelada y stock restaurado"
    ]);

} catch (Exception $e) {
    $conn->rollback();

    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage()
    ]);
}