<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$sql = "SELECT 
            ic.id,
            ic.codigo_barras,
            ic.nombre_producto,
            ic.cantidad_sistema,
            ic.cantidad_fisica,
            ic.diferencia,
            ic.fecha,
	    ic.estado,
            u.nombre AS usuario
        FROM inventario_conteo ic
        LEFT JOIN usuarios u ON ic.usuario_id = u.id
        ORDER BY ic.id DESC";

$resultado = $conn->query($sql);
?>

<h1>Historial de conteos de inventario</h1>

<a href="inventario_conteo.php">Volver a conteo</a>
 |
<a class="btn" href="exportar_conteos_csv.php">Exportar CSV</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Código barras</th>
        <th>Producto</th>
        <th>Cantidad sistema</th>
        <th>Cantidad física</th>
        <th>Diferencia</th>
	<th>Estado</th>
        <th>Usuario</th>
        <th>Fecha</th>	
    </tr>

    <?php while ($conteo = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?php echo $conteo["id"]; ?></td>
            <td><?php echo htmlspecialchars($conteo["codigo_barras"]); ?></td>
            <td><?php echo htmlspecialchars($conteo["nombre_producto"]); ?></td>
            <td><?php echo $conteo["cantidad_sistema"]; ?></td>
            <td><?php echo $conteo["cantidad_fisica"]; ?></td>
	    <td><?php echo htmlspecialchars($conteo["estado"]); ?></td>
            <td>
                <?php
                    if ($conteo["diferencia"] < 0) {
                        echo "<span class='alerta'>" . $conteo["diferencia"] . "</span>";
                    } elseif ($conteo["diferencia"] > 0) {
                        echo "<span class='ok'>+" . $conteo["diferencia"] . "</span>";
                    } else {
                        echo "0";
                    }
                ?>
            </td>
            <td><?php echo htmlspecialchars($conteo["usuario"]); ?></td>
            <td><?php echo $conteo["fecha"]; ?></td>
        </tr>
    <?php endwhile; ?>
</table>

<?php require_once "includes/footer.php"; ?>