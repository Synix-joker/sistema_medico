<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: ventas.php");
    exit;
}

$sql = "SELECT 
            v.*,
            c.nombre_completo,
            c.razon_social,
            u.nombre AS usuario
        FROM ventas v
        INNER JOIN clientes c ON v.cliente_id = c.id
        INNER JOIN usuarios u ON v.usuario_id = u.id
        WHERE v.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    header("Location: ventas.php");
    exit;
}

$venta = $resultado->fetch_assoc();
$cliente = $venta["razon_social"] ?: $venta["nombre_completo"];

$sql = "SELECT 
            dv.*,
            p.codigo,
            p.nombre AS producto
        FROM detalle_ventas dv
        INNER JOIN productos p ON dv.producto_id = p.id
        WHERE dv.venta_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$detalles = $stmt->get_result();
?>

<h1>Detalle de venta</h1>

<a href="ventas.php">Volver a ventas</a>
 |
<a href="venta_ticket.php?id=<?php echo $id; ?>" target="_blank">Imprimir ticket</a>
<button onclick="cancelarVenta(<?php echo $venta['id']; ?>)">
    Cancelar venta
</button>

<hr>

<p><strong>Folio:</strong> <?php echo htmlspecialchars($venta["folio"]); ?></p>
<p><strong>Cliente:</strong> <?php echo htmlspecialchars($cliente); ?></p>
<p><strong>Usuario:</strong> <?php echo htmlspecialchars($venta["usuario"]); ?></p>
<p><strong>Fecha:</strong> <?php echo $venta["fecha_venta"]; ?></p>
<p><strong>Forma de pago:</strong> <?php echo htmlspecialchars($venta["forma_pago"]); ?></p>
<p><strong>Estado:</strong> <?php echo htmlspecialchars($venta["estado"]); ?></p>

<p><strong>Subtotal:</strong> $<?php echo number_format($venta["subtotal"], 2); ?></p>
<p><strong>Descuento:</strong> $<?php echo number_format($venta["descuento"], 2); ?></p>
<p><strong>IVA:</strong> $<?php echo number_format($venta["iva"], 2); ?></p>
<p><strong>Total:</strong> $<?php echo number_format($venta["total"], 2); ?></p>

<hr>

<h2>Productos vendidos</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Código</th>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio unitario</th>
        <th>Subtotal</th>
        <th>IVA</th>
        <th>Total línea</th>
    </tr>

    <?php while ($detalle = $detalles->fetch_assoc()): ?>
        <tr>
            <td><?php echo $detalle["id"]; ?></td>
            <td><?php echo htmlspecialchars($detalle["codigo"]); ?></td>
            <td><?php echo htmlspecialchars($detalle["producto"]); ?></td>
            <td><?php echo $detalle["cantidad"]; ?></td>
            <td>$<?php echo number_format($detalle["precio_unitario"], 2); ?></td>
            <td>$<?php echo number_format($detalle["subtotal"], 2); ?></td>
            <td>$<?php echo number_format($detalle["iva"], 2); ?></td>
            <td>$<?php echo number_format($detalle["subtotal"] + $detalle["iva"], 2); ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<script>
async function cancelarVenta(id) {
    if (!confirm("¿Seguro que deseas cancelar esta venta?")) return;

    const res = await fetch("cancelar_venta.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ venta_id: id })
    });

    const data = await res.json();

    alert(data.message);

    if (data.success) {
        location.reload();
    }
}
</script>

<?php require_once "includes/footer.php"; ?>