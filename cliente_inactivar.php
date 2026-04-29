<?php
require_once "includes/auth.php";
require_once "config/database.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: clientes.php");
    exit;
}

$sql = "SELECT estado FROM clientes WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    header("Location: clientes.php");
    exit;
}

$cliente = $resultado->fetch_assoc();
$nuevo_estado = $cliente["estado"] == 1 ? 0 : 1;

$sql = "UPDATE clientes SET estado = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $nuevo_estado, $id);
$stmt->execute();

header("Location: clientes.php");
exit;