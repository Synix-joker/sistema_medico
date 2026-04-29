<?php
require_once "includes/auth.php";
require_once "config/database.php";

$fecha_inicio = $_GET["fecha_inicio"] ?? date("Y-m-01");
$fecha_fin = $_GET["fecha_fin"] ?? date("Y-m-d");

header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=reporte_compras.csv");

$output = fopen("php://output", "w");

// BOM para que Excel abra bien acentos
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

fputcsv($output, [
    "ID",
    "Folio",
    "Proveedor",
    "Usuario",
    "Fecha",
    "Total",
    "Estado"
]);

$sql = "SELECT 
            c.id,
            c.folio,
            c.fecha_compra,
            c.total,
            c.estado,
            p.nombre_comercial AS proveedor,
            u.nombre AS usuario
        FROM compras c
        INNER JOIN proveedores p ON c.proveedor_id = p.id
        INNER JOIN usuarios u ON c.usuario_id = u.id
        WHERE c.fecha_compra BETWEEN ? AND ?
        ORDER BY c.fecha_compra DESC, c.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt->execute();
$resultado = $stmt->get_result();

while ($compra = $resultado->fetch_assoc()) {
    fputcsv($output, [
        $compra["id"],
        $compra["folio"],
        $compra["proveedor"],
        $compra["usuario"],
        $compra["fecha_compra"],
        $compra["total"],
        $compra["estado"]
    ]);
}

fclose($output);
exit;