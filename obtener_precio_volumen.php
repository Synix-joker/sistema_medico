<?php
require_once "includes/auth.php";
require_once "config/database.php";

header("Content-Type: application/json");

$producto_id = $_GET["producto_id"] ?? null;
$cantidad = $_GET["cantidad"] ?? null;

if (!$producto_id || !$cantidad) {
    echo json_encode([
        "success" => false,
        "message" => "Faltan datos"
    ]);
    exit;
}

$producto_id = (int)$producto_id;
$cantidad = (int)$cantidad;

$sql = "SELECT precio 
        FROM productos_precios 
        WHERE producto_id = ?
        AND cantidad_minima <= ?
        AND (cantidad_maxima IS NULL OR cantidad_maxima >= ?)
        AND estado = 1
        ORDER BY cantidad_minima DESC
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $producto_id, $cantidad, $cantidad);
$stmt->execute();
$resultado = $stmt->get_result();

if ($precio = $resultado->fetch_assoc()) {
    echo json_encode([
        "success" => true,
        "precio" => $precio["precio"],
        "origen" => "volumen"
    ]);
    exit;
}

$sql = "SELECT precio_venta 
        FROM productos 
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $producto_id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($producto = $resultado->fetch_assoc()) {
    echo json_encode([
        "success" => true,
        "precio" => $producto["precio_venta"],
        "origen" => "normal"
    ]);
    exit;
}

echo json_encode([
    "success" => false,
    "message" => "Producto no encontrado"
]);