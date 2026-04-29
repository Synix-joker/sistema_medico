<?php
require_once "includes/auth.php";
require_once "config/database.php";
validarPermiso([1, 2]);
require_once "includes/header.php";

$sql = "SELECT 
            v.id,
            v.folio,
            v.fecha_venta,
            v.forma_pago,
            v.subtotal,
            v.descuento,
	    v.iva,
            v.total,
            v.estado,
            c.nombre_completo,
            c.razon_social,
            u.nombre AS usuario
        FROM ventas v
        INNER JOIN clientes c ON v.cliente_id = c.id
        INNER JOIN usuarios u ON v.usuario_id = u.id
        ORDER BY v.id DESC";

$resultado = $conn->query($sql);
?>

<h1>Ventas</h1>

<a href="dashboard.php">Volver al menú</a> |
<a href="venta_crear.php">Nueva venta simple</a> |
<a href="venta_crear_multiple.php">Nueva venta múltiple</a>

<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Folio</th>
        <th>Cliente</th>
        <th>Usuario</th>
        <th>Fecha</th>
        <th>Forma pago</th>
        <th>Subtotal</th>
        <th>Descuento</th>
	<th>IVA</th>
        <th>Total</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

    <?php while ($venta = $resultado->fetch_assoc()): ?>
        <?php
            $cliente = $venta["razon_social"] ?: $venta["nombre_completo"];
        ?>
        <tr>
            <td><?php echo $venta["id"]; ?></td>
            <td><?php echo htmlspecialchars($venta["folio"]); ?></td>
            <td><?php echo htmlspecialchars($cliente); ?></td>
            <td><?php echo htmlspecialchars($venta["usuario"]); ?></td>
            <td><?php echo $venta["fecha_venta"]; ?></td>
            <td><?php echo htmlspecialchars($venta["forma_pago"]); ?></td>
            <td><?php echo $venta["subtotal"]; ?></td>
            <td><?php echo $venta["descuento"]; ?></td>
	    <td><?php echo $venta["iva"]; ?></td>
            <td><?php echo $venta["total"]; ?></td>
            <td><?php echo htmlspecialchars($venta["estado"]); ?></td>
            <td>
    <a href="venta_ver.php?id=<?php echo $venta["id"]; ?>">Ver detalle</a>
</td>
        </tr>
    <?php endwhile; ?>
</table>
<?php require_once "includes/footer.php"; ?>