<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$fecha_inicio = $_GET["fecha_inicio"] ?? date("Y-m-01");
$fecha_fin = $_GET["fecha_fin"] ?? date("Y-m-d");

$sql = "SELECT 
            v.id,
            v.folio,
            v.fecha_venta,
            v.forma_pago,
            v.total,
            v.estado,
            c.nombre_completo,
            c.razon_social,
            u.nombre AS usuario
        FROM ventas v
        INNER JOIN clientes c ON v.cliente_id = c.id
        INNER JOIN usuarios u ON v.usuario_id = u.id
        WHERE v.fecha_venta BETWEEN ? AND ?
        ORDER BY v.fecha_venta DESC, v.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt->execute();
$resultado = $stmt->get_result();

$total_ventas = 0;
?>

<h1>Reporte de ventas</h1>

<a href="reportes.php">Volver a reportes</a>

<br><br>

<form method="GET">
    <label>Fecha inicio:</label><br>
    <input type="date" name="fecha_inicio" value="<?php echo $fecha_inicio; ?>" required><br><br>

    <label>Fecha fin:</label><br>
    <input type="date" name="fecha_fin" value="<?php echo $fecha_fin; ?>" required><br><br>

    <button type="submit">Filtrar</button>
<br><br>
<a class="btn" href="exportar_ventas_csv.php?fecha_inicio=<?php echo $fecha_inicio; ?>&fecha_fin=<?php echo $fecha_fin; ?>">
    Exportar CSV
</a>
</form>

<br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Folio</th>
        <th>Cliente</th>
        <th>Usuario</th>
        <th>Fecha</th>
        <th>Forma pago</th>
        <th>Total</th>
        <th>Estado</th>
    </tr>

    <?php while ($venta = $resultado->fetch_assoc()): ?>
        <?php
            $cliente = $venta["razon_social"] ?: $venta["nombre_completo"];

            if ($venta["estado"] == "registrada") {
                $total_ventas += $venta["total"];
            }
        ?>
        <tr>
            <td><?php echo $venta["id"]; ?></td>
            <td><?php echo htmlspecialchars($venta["folio"]); ?></td>
            <td><?php echo htmlspecialchars($cliente); ?></td>
            <td><?php echo htmlspecialchars($venta["usuario"]); ?></td>
            <td><?php echo $venta["fecha_venta"]; ?></td>
            <td><?php echo htmlspecialchars($venta["forma_pago"]); ?></td>
            <td><?php echo $venta["total"]; ?></td>
            <td><?php echo htmlspecialchars($venta["estado"]); ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<br>

<h2>Total ventas registradas: $<?php echo number_format($total_ventas, 2); ?></h2>

<?php require_once "includes/footer.php"; ?>