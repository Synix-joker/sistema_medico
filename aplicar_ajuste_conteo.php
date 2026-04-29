<?php
require_once "includes/auth.php";
require_once "config/database.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data["conteo_id"])) {
    echo json_encode([
        "success" => false,
        "message" => "No llegó el ID del conteo"
    ]);
    exit;
}

$conteo_id = (int)$data["conteo_id"];
$usuario_id = $_SESSION["usuario_id"];

$sql = "SELECT *
        FROM inventario_conteo
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $conteo_id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "Conteo no encontrado"
    ]);
    exit;
}

$conteo = $resultado->fetch_assoc();

if ($conteo["estado"] === "aplicado") {
    echo json_encode([
        "success" => false,
        "message" => "Este conteo ya fue aplicado"
    ]);
    exit;
}

$producto_id = $conteo["producto_id"];
$stock_antes = $conteo["cantidad_sistema"];
$stock_despues = $conteo["cantidad_fisica"];
$diferencia = $conteo["diferencia"];

$conn->begin_transaction();

try {
    $sql = "UPDATE productos
            SET stock_actual = ?
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $stock_despues, $producto_id);
    $stmt->execute();

    $tipo_movimiento = $diferencia >= 0 ? "ajuste_entrada_conteo" : "ajuste_salida_conteo";
    $cantidad_movimiento = abs($diferencia);
    $motivo = "Ajuste por conteo físico ID " . $conteo_id;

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
    ) VALUES (?, ?, ?, 'inventario_conteo', ?, ?, ?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "isiiiisi",
        $producto_id,
        $tipo_movimiento,
        $conteo_id,
        $cantidad_movimiento,
        $stock_antes,
        $stock_despues,
        $motivo,
        $usuario_id
    );
    $stmt->execute();

    $sql = "UPDATE inventario_conteo
            SET estado = 'aplicado'
            WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $conteo_id);
    $stmt->execute();

    $conn->commit();

    echo json_encode([
        "success" => true,
        "message" => "Inventario ajustado correctamente"
    ]);

} catch (Exception $e) {
    $conn->rollback();

    echo json_encode([
        "success" => false,
        "message" => "Error al ajustar inventario: " . $e->getMessage()
    ]);
}