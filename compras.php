<?php
require_once "includes/auth.php";
require_once "config/database.php";
validarPermiso([1, 3]);
require_once "includes/header.php";

$sql = "SELECT 
            c.id,
            c.folio,
            c.fecha_compra,
            c.subtotal,
            c.descuento,
            c.total,
            c.estado,
            p.nombre_comercial AS proveedor,
            u.nombre AS usuario
        FROM compras c
        INNER JOIN proveedores p ON c.proveedor_id = p.id
        INNER JOIN usuarios u ON c.usuario_id = u.id
        ORDER BY c.id DESC";

$resultado = $conn->query($sql);
?>

<h1>Compras</h1>

<a href="dashboard.php">Volver al menú</a> |
<a href="compra_crear.php">Nueva compra simple</a> |
<a href="compra_crear_multiple.php">Nueva compra múltiple</a>

<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Folio</th>
        <th>Proveedor</th>
        <th>Usuario</th>
        <th>Fecha</th>
        <th>Subtotal</th>
        <th>Descuento</th>
        <th>Total</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

    <?php while ($compra = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?php echo $compra["id"]; ?></td>
            <td><?php echo htmlspecialchars($compra["folio"]); ?></td>
            <td><?php echo htmlspecialchars($compra["proveedor"]); ?></td>
            <td><?php echo htmlspecialchars($compra["usuario"]); ?></td>
            <td><?php echo $compra["fecha_compra"]; ?></td>
            <td><?php echo $compra["subtotal"]; ?></td>
            <td><?php echo $compra["descuento"]; ?></td>
            <td><?php echo $compra["total"]; ?></td>
            <td><?php echo htmlspecialchars($compra["estado"]); ?></td>
            <td>
    <a href="compra_ver.php?id=<?php echo $compra["id"]; ?>">Ver detalle</a>
</td>
        </tr>
    <?php endwhile; ?>
</table>
<?php require_once "includes/footer.php"; ?>