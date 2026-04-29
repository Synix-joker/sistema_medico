<?php
require_once "includes/auth.php";
require_once "config/database.php";

header("Content-Type: application/json");

$codigo_barras = $_GET["codigo_barras"] ?? "";

if ($codigo_barras == "") {
    echo json_encode([
        "success" => false,
        "message" => "Código vacío"
    ]);
    exit;
}

$sql = "SELECT id, codigo, codigo_barras, nombre, precio_venta, stock_actual, lleva_iva
        FROM productos
        WHERE codigo_barras = ?
        AND estado = 1
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $codigo_barras);
$stmt->execute();
$resultado = $stmt->get_result();

if ($producto = $resultado->fetch_assoc()) {
    echo json_encode([
        "success" => true,
        "producto" => $producto
    ]);
    exit;
}

echo json_encode([
    "success" => false,
    "message" => "Producto no encontrado"
]);