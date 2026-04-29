<?php
require_once "includes/auth.php";
require_once "config/database.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: devoluciones.php");
    exit;
}

$sql = "SELECT 
            d.*,
            c.nombre_completo,
            c.razon_social AS cliente_razon_social,
            p.nombre_comercial AS proveedor,
            u.nombre AS usuario
        FROM devoluciones d
        LEFT JOIN clientes c ON d.cliente_id = c.id
        LEFT JOIN proveedores p ON d.proveedor_id = p.id
        INNER JOIN usuarios u ON d.usuario_id = u.id
        WHERE d.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    header("Location: devoluciones.php");
    exit;
}

$devolucion = $resultado->fetch_assoc();

if ($devolucion["tipo_devolucion"] == "devolucion_cliente") {
    $origen = $devolucion["cliente_razon_social"] ?: $devolucion["nombre_completo"];
} else {
    $origen = $devolucion["proveedor"];
}

$sql = "SELECT 
            dd.*,
            p.codigo,
            p.nombre AS producto
        FROM detalle_devoluciones dd
        INNER JOIN productos p ON dd.producto_id = p.id
        WHERE dd.devolucion_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$detalles = $stmt->get_result();
?>

<h1>Detalle de devolución</h1>

<a href="devoluciones.php">Volver a devoluciones</a>

<hr>

<p><strong>Folio:</strong> <?php echo htmlspecialchars($devolucion["folio"]); ?></p>
<p><strong>Tipo:</strong> <?php echo htmlspecialchars($devolucion["tipo_devolucion"]); ?></p>
<p><strong>Cliente / Proveedor:</strong> <?php echo htmlspecialchars($origen); ?></p>
<p><strong>Usuario:</strong> <?php echo htmlspecialchars($devolucion["usuario"]); ?></p>
<p><strong>Fecha:</strong> <?php echo $devolucion["fecha_devolucion"]; ?></p>
<p><strong>Total:</strong> <?php echo $devolucion["subtotal"]; ?></p>
<p><strong>Motivo:</strong> <?php echo htmlspecialchars($devolucion["motivo_general"]); ?></p>
<p><strong>Estado:</strong> <?php echo htmlspecialchars($devolucion["estado"]); ?></p>

<hr>

<h2>Productos devueltos</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Código</th>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio unitario</th>
        <th>Subtotal</th>
        <th>Motivo</th>
    </tr>

    <?php while ($detalle = $detalles->fetch_assoc()): ?>
        <tr>
            <td><?php echo $detalle["id"]; ?></td>
            <td><?php echo htmlspecialchars($detalle["codigo"]); ?></td>
            <td><?php echo htmlspecialchars($detalle["producto"]); ?></td>
            <td><?php echo $detalle["cantidad"]; ?></td>
            <td><?php echo $detalle["precio_unitario"]; ?></td>
            <td><?php echo $detalle["subtotal"]; ?></td>
            <td><?php echo htmlspecialchars($detalle["motivo_detalle"]); ?></td>
        </tr>
    <?php endwhile; ?>
</table>