<?php
require_once "includes/auth.php";
require_once "config/database.php";
validarPermiso([1]);
require_once "includes/header.php";

$sql = "SELECT 
            d.id,
            d.folio,
            d.tipo_devolucion,
            d.fecha_devolucion,
            d.subtotal,
            d.motivo_general,
            d.estado,
            c.nombre_completo,
            c.razon_social AS cliente_razon_social,
            p.nombre_comercial AS proveedor,
            u.nombre AS usuario
        FROM devoluciones d
        LEFT JOIN clientes c ON d.cliente_id = c.id
        LEFT JOIN proveedores p ON d.proveedor_id = p.id
        INNER JOIN usuarios u ON d.usuario_id = u.id
        ORDER BY d.id DESC";

$resultado = $conn->query($sql);
?>

<h1>Devoluciones</h1>

<a href="dashboard.php">Volver al menú</a> |
<a href="devolucion_crear.php">Nueva devolución</a>

<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Folio</th>
        <th>Tipo</th>
        <th>Cliente / Proveedor</th>
        <th>Usuario</th>
        <th>Fecha</th>
        <th>Subtotal</th>
        <th>Motivo</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

    <?php while ($dev = $resultado->fetch_assoc()): ?>
        <?php
            if ($dev["tipo_devolucion"] == "devolucion_cliente") {
                $origen = $dev["cliente_razon_social"] ?: $dev["nombre_completo"];
            } else {
                $origen = $dev["proveedor"];
            }
        ?>
        <tr>
            <td><?php echo $dev["id"]; ?></td>
            <td><?php echo htmlspecialchars($dev["folio"]); ?></td>
            <td><?php echo htmlspecialchars($dev["tipo_devolucion"]); ?></td>
            <td><?php echo htmlspecialchars($origen); ?></td>
            <td><?php echo htmlspecialchars($dev["usuario"]); ?></td>
            <td><?php echo $dev["fecha_devolucion"]; ?></td>
            <td><?php echo $dev["subtotal"]; ?></td>
            <td><?php echo htmlspecialchars($dev["motivo_general"]); ?></td>
            <td><?php echo htmlspecialchars($dev["estado"]); ?></td>
            <td>
    <a href="devolucion_ver.php?id=<?php echo $dev["id"]; ?>">Ver detalle</a>
</td>
        </tr>
    <?php endwhile; ?>
</table>
<?php require_once "includes/footer.php"; ?>