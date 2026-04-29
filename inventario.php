<?php
require_once "includes/auth.php";
require_once "config/database.php";
validarPermiso([1, 2, 3]);
require_once "includes/header.php";

$sql = "SELECT id, codigo, codigo_barras, nombre, categoria, stock_actual, stock_minimo, estado
        FROM productos
        ORDER BY nombre ASC";

$resultado = $conn->query($sql);
?>

<h1>Inventario</h1>

<a href="dashboard.php">Volver al menú</a>
 |
<a href="movimientos_inventario.php">Ver movimientos</a>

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
	<th>Semáforo</th>
        <th>Alerta</th>
        <th>Estado</th>
    </tr>

    <?php while ($producto = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?php echo $producto["id"]; ?></td>
            <td><?php echo htmlspecialchars($producto["codigo"]); ?></td>
            <td><?php echo htmlspecialchars($producto["codigo_barras"]); ?></td>
            <td><?php echo htmlspecialchars($producto["nombre"]); ?></td>
            <td><?php echo htmlspecialchars($producto["categoria"]); ?></td>
            <td><?php echo $producto["stock_actual"]; ?></td>
            <td><?php echo $producto["stock_minimo"]; ?></td>
<td>
    <?php if ($producto["stock_actual"] <= 0): ?>
        <span style="background:#dc3545; color:white; padding:6px 10px; border-radius:5px;">
            ROJO
        </span>
    <?php elseif ($producto["stock_actual"] <= $producto["stock_minimo"]): ?>
        <span style="background:#ffc107; color:black; padding:6px 10px; border-radius:5px;">
            AMARILLO
        </span>
    <?php else: ?>
        <span style="background:#28a745; color:white; padding:6px 10px; border-radius:5px;">
            VERDE
        </span>
    <?php endif; ?>
</td>
            <td>
                <?php
                if ($producto["stock_actual"] <= $producto["stock_minimo"]) {
                    echo "⚠️ Bajo inventario";
                } else {
                    echo "OK";
                }
                ?>
            </td>
            <td><?php echo $producto["estado"] == 1 ? "Activo" : "Inactivo"; ?></td>
        </tr>
    <?php endwhile; ?>
</table>
<?php require_once "includes/footer.php"; ?>