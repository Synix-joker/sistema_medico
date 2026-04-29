<?php
require_once "includes/auth.php";
require_once "config/database.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode([
        "success" => false,
        "message" => "No llegaron datos"
    ]);
    exit;
}

$producto_id = (int)$data["producto_id"];
$codigo_barras = $data["codigo_barras"];
$nombre = $data["nombre"];
$cantidad_sistema = (int)$data["cantidad_sistema"];
$cantidad_fisica = (int)$data["cantidad_fisica"];
$usuario_id = $_SESSION["usuario_id"];

$diferencia = $cantidad_fisica - $cantidad_sistema;

$sql = "INSERT INTO inventario_conteo (
    producto_id,
    codigo_barras,
    nombre_producto,
    cantidad_sistema,
    cantidad_fisica,
    diferencia,
    usuario_id
) VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "message" => "Error preparando SQL: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param(
    "issiiii",
    $producto_id,
    $codigo_barras,
    $nombre,
    $cantidad_sistema,
    $cantidad_fisica,
    $diferencia,
    $usuario_id
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Conteo guardado. Diferencia: " . $diferencia,
        "conteo_id" => $conn->insert_id
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error al guardar: " . $stmt->error
    ]);
}