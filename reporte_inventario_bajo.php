<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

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
?>

<h1>Reporte de inventario bajo</h1>

<a href="reportes.php">Volver a reportes</a>
 |
<a class="btn" href="exportar_inventario_bajo_csv.php">Exportar CSV</a>

<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Código</th>
        <th>Código barras</th>
        <th>Producto</th>
        <th>Categoría</th>
        <th>Stock actual</th>
        <th>Stock mínimo</th>
        <th>Estado</th>
    </tr>

    <?php while ($producto = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?php echo $producto["id"]; ?></td>
            <td><?php echo htmlspecialchars($producto["codigo"]); ?></td>
            <td><?php echo htmlspecialchars($producto["codigo_barras"]); ?></td>
            <td><?php echo htmlspecialchars($producto["nombre"]); ?></td>
            <td><?php echo htmlspecialchars($producto["categoria"]); ?></td>
            <td class="alerta"><?php echo $producto["stock_actual"]; ?></td>
            <td><?php echo $producto["stock_minimo"]; ?></td>
            <td><?php echo $producto["estado"] == 1 ? "Activo" : "Inactivo"; ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<?php require_once "includes/footer.php"; ?>