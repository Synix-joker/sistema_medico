<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: compras.php");
    exit;
}

$sql = "SELECT 
            c.*,
            p.nombre_comercial AS proveedor,
            u.nombre AS usuario
        FROM compras c
        INNER JOIN proveedores p ON c.proveedor_id = p.id
        INNER JOIN usuarios u ON c.usuario_id = u.id
        WHERE c.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    header("Location: compras.php");
    exit;
}

$compra = $resultado->fetch_assoc();

$sql = "SELECT 
            dc.*,
            pr.codigo,
            pr.nombre AS producto
        FROM detalle_compras dc
        INNER JOIN productos pr ON dc.producto_id = pr.id
        WHERE dc.compra_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$detalles = $stmt->get_result();
?>

<h1>Detalle de compra</h1>

<a href="compras.php">Volver a compras</a>

<?php if ($compra["estado"] !== "cancelada"): ?>
 |
<button onclick="cancelarCompra(<?php echo $compra['id']; ?>)">
    Cancelar compra
</button>
<?php endif; ?>

<hr>

<p><strong>Folio:</strong> <?php echo htmlspecialchars($compra["folio"]); ?></p>
<p><strong>Proveedor:</strong> <?php echo htmlspecialchars($compra["proveedor"]); ?></p>
<p><strong>Usuario:</strong> <?php echo htmlspecialchars($compra["usuario"]); ?></p>
<p><strong>Fecha:</strong> <?php echo $compra["fecha_compra"]; ?></p>
<p><strong>Total:</strong> <?php echo $compra["total"]; ?></p>
<p><strong>Estado:</strong> <?php echo htmlspecialchars($compra["estado"]); ?></p>

<hr>

<h2>Productos comprados</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Código</th>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Costo unitario</th>
        <th>Subtotal</th>
    </tr>

    <?php while ($detalle = $detalles->fetch_assoc()): ?>
        <tr>
            <td><?php echo $detalle["id"]; ?></td>
            <td><?php echo htmlspecialchars($detalle["codigo"]); ?></td>
            <td><?php echo htmlspecialchars($detalle["producto"]); ?></td>
            <td><?php echo $detalle["cantidad"]; ?></td>
            <td><?php echo $detalle["costo_unitario"]; ?></td>
            <td><?php echo $detalle["subtotal"]; ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<!-- 🔥 SCRIPT PARA CANCELAR -->
<script>
async function cancelarCompra(id) {
    if (!confirm("¿Seguro que deseas cancelar esta compra?")) return;

    const res = await fetch("cancelar_compra.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            compra_id: id
        })
    });

    const data = await res.json();

    alert(data.message);

    if (data.success) {
        location.reload();
    }
}
</script>

<?php require_once "includes/footer.php"; ?>