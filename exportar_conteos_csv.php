<?php
require_once "includes/auth.php";
require_once "config/database.php";

header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=conteos_inventario.csv");

$output = fopen("php://output", "w");

// BOM para Excel
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

fputcsv($output, [
    "ID",
    "Código barras",
    "Producto",
    "Cantidad sistema",
    "Cantidad física",
    "Diferencia",
    "Estado",
    "Usuario",
    "Fecha"
]);

$sql = "SELECT 
            ic.id,
            ic.codigo_barras,
            ic.nombre_producto,
            ic.cantidad_sistema,
            ic.cantidad_fisica,
            ic.diferencia,
            ic.estado,
            ic.fecha,
            u.nombre AS usuario
        FROM inventario_conteo ic
        LEFT JOIN usuarios u ON ic.usuario_id = u.id
        ORDER BY ic.id DESC";

$resultado = $conn->query($sql);

while ($conteo = $resultado->fetch_assoc()) {
    fputcsv($output, [
        $conteo["id"],
        $conteo["codigo_barras"],
        $conteo["nombre_producto"],
        $conteo["cantidad_sistema"],
        $conteo["cantidad_fisica"],
        $conteo["diferencia"],
        $conteo["estado"],
        $conteo["usuario"],
        $conteo["fecha"]
    ]);
}

fclose($output);
exit;