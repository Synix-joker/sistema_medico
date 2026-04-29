<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$fecha_inicio = $_GET["fecha_inicio"] ?? date("Y-m-01");
$fecha_fin = $_GET["fecha_fin"] ?? date("Y-m-d");

$sql = "SELECT 
            c.id,
            c.folio,
            c.fecha_compra,
            c.total,
            c.estado,
            p.nombre_comercial AS proveedor,
            u.nombre AS usuario
        FROM compras c
        INNER JOIN proveedores p ON c.proveedor_id = p.id
        INNER JOIN usuarios u ON c.usuario_id = u.id
        WHERE c.fecha_compra BETWEEN ? AND ?
        ORDER BY c.fecha_compra DESC, c.id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $fecha_inicio, $fecha_fin);
$stmt->execute();
$resultado = $stmt->get_result();

$total_compras = 0;
?>

<h1>Reporte de compras</h1>

<a href="reportes.php">Volver a reportes</a>

<br><br>

<form method="GET">
    <label>Fecha inicio:</label><br>
    <input type="date" name="fecha_inicio" value="<?php echo $fecha_inicio; ?>" required><br><br>

    <label>Fecha fin:</label><br>
    <input type="date" name="fecha_fin" value="<?php echo $fecha_fin; ?>" required><br><br>

    <button type="submit">Filtrar</button>
<br><br>
<a class="btn" href="exportar_compras_csv.php?fecha_inicio=<?php echo $fecha_inicio; ?>&fecha_fin=<?php echo $fecha_fin; ?>">
    Exportar CSV
</a>
</form>

<br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Folio</th>
        <th>Proveedor</th>
        <th>Usuario</th>
        <th>Fecha</th>
        <th>Total</th>
        <th>Estado</th>
    </tr>

    <?php while ($compra = $resultado->fetch_assoc()): ?>
        <?php
            if ($compra["estado"] == "registrada") {
                $total_compras += $compra["total"];
            }
        ?>
        <tr>
            <td><?php echo $compra["id"]; ?></td>
            <td><?php echo htmlspecialchars($compra["folio"]); ?></td>
            <td><?php echo htmlspecialchars($compra["proveedor"]); ?></td>
            <td><?php echo htmlspecialchars($compra["usuario"]); ?></td>
            <td><?php echo $compra["fecha_compra"]; ?></td>
            <td><?php echo $compra["total"]; ?></td>
            <td><?php echo htmlspecialchars($compra["estado"]); ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<br>

<h2>Total compras registradas: $<?php echo number_format($total_compras, 2); ?></h2>

<?php require_once "includes/footer.php"; ?>