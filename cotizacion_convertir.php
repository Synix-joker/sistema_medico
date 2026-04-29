<?php
require_once "includes/auth.php";
require_once "config/database.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: cotizaciones.php");
    exit;
}

$sql = "SELECT * FROM cotizaciones WHERE id = ? AND estado = 'pendiente'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    header("Location: cotizaciones.php");
    exit;
}

$cotizacion = $resultado->fetch_assoc();

$folio_venta = "VTA-COT-" . time();
$usuario_id = $_SESSION["usuario_id"];
$fecha = date("Y-m-d");

$sql = "INSERT INTO ventas (
    folio, cliente_id, usuario_id, fecha_venta, forma_pago,
    cliente_nombre_snapshot, cliente_telefono_snapshot,
    subtotal, descuento, total, observaciones, estado
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'registrada')";

$observaciones = "Venta generada desde cotización " . $cotizacion["folio"];

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "siissssddds",
    $folio_venta,
    $cotizacion["cliente_id"],
    $usuario_id,
    $fecha,
    $cotizacion["forma_pago"],
    $cotizacion["cliente_nombre_snapshot"],
    $cotizacion["cliente_telefono_snapshot"],
    $cotizacion["subtotal"],
    $cotizacion["descuento"],
    $cotizacion["total"],
    $observaciones
);
$stmt->execute();

$venta_id = $conn->insert_id;

$sql = "SELECT * FROM detalle_cotizaciones WHERE cotizacion_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$detalles = $stmt->get_result();

while ($detalle = $detalles->fetch_assoc()) {
    $sql_insert = "INSERT INTO detalle_ventas (
        venta_id, producto_id, cantidad, precio_unitario, subtotal
    ) VALUES (?, ?, ?, ?, ?)";

    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param(
        "iiidd",
        $venta_id,
        $detalle["producto_id"],
        $detalle["cantidad"],
        $detalle["precio_unitario"],
        $detalle["subtotal"]
    );
    $stmt_insert->execute();
}

$sql = "UPDATE cotizaciones
        SET estado = 'convertida', venta_id = ?
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $venta_id, $id);
$stmt->execute();

header("Location: cotizaciones.php");
exit;