<?php
require_once "includes/auth.php";
require_once "config/database.php";

header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=inventario_bajo.csv");

$output = fopen("php://output", "w");

// BOM para que Excel abra bien acentos
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

fputcsv($output, [
    "ID",
    "Código",
    "Código de barras",
    "Producto",
    "Categoría",
    "Stock actual",
    "Stock mínimo",
    "Estado"
]);

$sql = "SELECT 
            id,
            codigo,
            codigo_barras,
            nombre,
            categoria,
            stock_actual,
            stock_minimo,
            estado
        FROM productos
        WHERE stock_actual <= stock_minimo
        ORDER BY stock_actual ASC";

$resultado = $conn->query($sql);

while ($producto = $resultado->fetch_assoc()) {
    fputcsv($output, [
        $producto["id"],
        $producto["codigo"],
        $producto["codigo_barras"],
        $producto["nombre"],
        $producto["categoria"],
        $producto["stock_actual"],
        $producto["stock_minimo"],
        $producto["estado"] == 1 ? "Activo" : "Inactivo"
    ]);
}

fclose($output);
exit;