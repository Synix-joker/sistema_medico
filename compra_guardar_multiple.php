<?php
require_once "includes/auth.php";
require_once "config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: compras.php");
    exit;
}

$proveedor_id = $_POST["proveedor_id"];
$productos = $_POST["productos"];

$items_validos = [];
$subtotal_general = 0;

foreach ($productos as $item) {
    if (
        !empty($item["producto_id"]) &&
        !empty($item["cantidad"]) &&
        !empty($item["costo_unitario"])
    ) {
        $producto_id = (int)$item["producto_id"];
        $cantidad = (int)$item["cantidad"];
        $costo_unitario = (float)$item["costo_unitario"];
        $subtotal = $cantidad * $costo_unitario;

        if ($cantidad > 0 && $costo_unitario > 0) {
            $items_validos[] = [
                "producto_id" => $producto_id,
                "cantidad" => $cantidad,
                "costo_unitario" => $costo_unitario,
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
$folio = "COMP-M-" . time();
$usuario_id = $_SESSION["usuario_id"];
$fecha = date("Y-m-d");

$conn->begin_transaction();

try {
    $sql = "INSERT INTO compras (
        folio, proveedor_id, usuario_id, fecha_compra,
        subtotal, descuento, total, observaciones, estado
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'registrada')";

    $observaciones = "Compra múltiple registrada desde sistema";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "siisddds",
        $folio,
        $proveedor_id,
        $usuario_id,
        $fecha,
        $subtotal_general,
        $descuento,
        $total,
        $observaciones
    );
    $stmt->execute();

    $compra_id = $conn->insert_id;

    $sql_detalle = "INSERT INTO detalle_compras (
        compra_id, producto_id, cantidad, costo_unitario, subtotal
    ) VALUES (?, ?, ?, ?, ?)";

    $stmt_detalle = $conn->prepare($sql_detalle);

    foreach ($items_validos as $item) {
        $stmt_detalle->bind_param(
            "iiidd",
            $compra_id,
            $item["producto_id"],
            $item["cantidad"],
            $item["costo_unitario"],
            $item["subtotal"]
        );

        $stmt_detalle->execute();
    }

    $conn->commit();

    header("Location: compra_ver.php?id=" . $compra_id);
    exit;

} catch (Exception $e) {
    $conn->rollback();
    die("Error al guardar compra múltiple: " . $e->getMessage());
}