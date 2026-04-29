<?php
require_once "includes/auth.php";
require_once "config/database.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data["compra_id"])) {
    echo json_encode([
        "success" => false,
        "message" => "No llegó el ID de compra"
    ]);
    exit;
}

$compra_id = (int)$data["compra_id"];
$usuario_id = $_SESSION["usuario_id"];

$sql = "SELECT * FROM compras WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $compra_id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "Compra no encontrada"
    ]);
    exit;
}

$compra = $resultado->fetch_assoc();

if ($compra["estado"] === "cancelada") {
    echo json_encode([
        "success" => false,
        "message" => "La compra ya está cancelada"
    ]);
    exit;
}

$conn->begin_transaction();

try {
    $sql = "SELECT * FROM detalle_compras WHERE compra_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $compra_id);
    $stmt->execute();
    $detalles = $stmt->get_result();

    while ($item = $detalles->fetch_assoc()) {
        $producto_id = $item["producto_id"];
        $cantidad = $item["cantidad"];

        $sql = "SELECT stock_actual FROM productos WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $producto_id);
        $stmt->execute();
        $prod = $stmt->get_result()->fetch_assoc();

        $stock_antes = $prod["stock_actual"];
        $stock_despues = $stock_antes - $cantidad;

        if ($stock_despues < 0) {
            throw new Exception("No se puede cancelar la compra porque dejaría stock negativo en producto ID " . $producto_id);
        }

        $sql = "UPDATE productos SET stock_actual = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $stock_despues, $producto_id);
        $stmt->execute();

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
        ) VALUES (?, 'cancelacion_compra', ?, 'compras', ?, ?, ?, ?, ?, NOW())";

        $motivo = "Cancelación de compra ID " . $compra_id;

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "iiiiisi",
            $producto_id,
            $compra_id,
            $cantidad,
            $stock_antes,
            $stock_despues,
            $motivo,
            $usuario_id
        );
        $stmt->execute();
    }

    $sql = "UPDATE compras SET estado = 'cancelada' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $compra_id);
    $stmt->execute();

    $conn->commit();

    echo json_encode([
        "success" => true,
        "message" => "Compra cancelada y stock descontado"
    ]);

} catch (Exception $e) {
    $conn->rollback();

    echo json_encode([
        "success" => false,
        "message" => "Error: " . $e->getMessage()
    ]);
}