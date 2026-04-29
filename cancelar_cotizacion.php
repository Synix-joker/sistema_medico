<?php
require_once "includes/auth.php";
require_once "config/database.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || empty($data["cotizacion_id"])) {
    echo json_encode([
        "success" => false,
        "message" => "No llegó el ID"
    ]);
    exit;
}

$cotizacion_id = (int)$data["cotizacion_id"];

$sql = "SELECT estado FROM cotizaciones WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cotizacion_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "No encontrada"
    ]);
    exit;
}

$cot = $res->fetch_assoc();

if ($cot["estado"] == "cancelada") {
    echo json_encode([
        "success" => false,
        "message" => "Ya está cancelada"
    ]);
    exit;
}

$sql = "UPDATE cotizaciones SET estado = 'cancelada' WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cotizacion_id);
$stmt->execute();

echo json_encode([
    "success" => true,
    "message" => "Cotización cancelada"
]);