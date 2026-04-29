<?php
require_once "includes/auth.php";
require_once "config/database.php";

$fecha_inicio = $_GET["fecha_inicio"] ?? date("Y-m-01");
$fecha_fin = $_GET["fecha_fin"] ?? date("Y-m-d");

header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=reporte_ventas.csv");

$output = fopen("php://output", "w");

// BOM para que Excel abra bien acentos
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

fputcsv($output, [
    "ID",
    "Folio",
    "Cliente",
    "Usuario",
    "Fecha",
    "Forma de pago",
    "Total",
    "Estado"
]);

$sql = "SELECT 
            v.id,
            v.folio,
            v.fecha_venta,
            v.forma_pago,
            v.total,
            v.estado,
            c.nombre_completo,
            c.razon_social,
            u.nombre AS usuario
        FROM ventas v
        INNER JOIN clientes c ON v.cliente_id = c.id
        INNER JOIN usuarios u ON v.usuario_id = u.id
        WHERE v.fecha_venta BETWEEN ? AND ?
        ORDER BY v.fecha_venta DESC, v.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt->execute();
$resultado = $stmt->get_result();

while ($venta = $resultado->fetch_assoc()) {
    $cliente = $venta["razon_social"] ?: $venta["nombre_completo"];

    fputcsv($output, [
        $venta["id"],
        $venta["folio"],
        $cliente,
        $venta["usuario"],
        $venta["fecha_venta"],
        $venta["forma_pago"],
        $venta["total"],
        $venta["estado"]
    ]);
}

fclose($output);
exit;