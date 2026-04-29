<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$sql = "SELECT 
            mi.id,
            mi.tipo_movimiento,
            mi.referencia_tabla,
            mi.referencia_id,
            mi.cantidad,
            mi.stock_antes,
            mi.stock_despues,
            mi.motivo,
            mi.fecha_movimiento,
            p.nombre AS producto,
            u.nombre AS usuario
        FROM movimientos_inventario mi
        INNER JOIN productos p ON mi.producto_id = p.id
        INNER JOIN usuarios u ON mi.usuario_id = u.id
        ORDER BY mi.id DESC";

$resultado = $conn->query($sql);
?>

<h1>Movimientos de inventario</h1>

<a href="inventario.php">Volver a inventario</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Producto</th>
        <th>Tipo</th>
        <th>Cantidad</th>
        <th>Stock antes</th>
        <th>Stock después</th>
        <th>Referencia</th>
        <th>Motivo</th>
        <th>Usuario</th>
        <th>Fecha</th>
    </tr>

    <?php while ($mov = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?php echo $mov["id"]; ?></td>
            <td><?php echo htmlspecialchars($mov["producto"]); ?></td>
            <td><?php echo htmlspecialchars($mov["tipo_movimiento"]); ?></td>
            <td><?php echo $mov["cantidad"]; ?></td>
            <td><?php echo $mov["stock_antes"]; ?></td>
            <td><?php echo $mov["stock_despues"]; ?></td>
            <td><?php echo htmlspecialchars($mov["referencia_tabla"]) . " #" . $mov["referencia_id"]; ?></td>
            <td><?php echo htmlspecialchars($mov["motivo"]); ?></td>
            <td><?php echo htmlspecialchars($mov["usuario"]); ?></td>
            <td><?php echo $mov["fecha_movimiento"]; ?></td>
        </tr>
    <?php endwhile; ?>
</table>
<?php require_once "includes/footer.php"; ?>