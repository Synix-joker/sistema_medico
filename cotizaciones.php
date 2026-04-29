<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$sql = "SELECT 
            c.*,
            cl.nombre_completo,
            cl.razon_social,
            u.nombre AS usuario
        FROM cotizaciones c
        INNER JOIN clientes cl ON c.cliente_id = cl.id
        INNER JOIN usuarios u ON c.usuario_id = u.id
        ORDER BY c.id DESC";

$resultado = $conn->query($sql);
?>

<h1>Cotizaciones</h1>

<a href="dashboard.php">Volver al menú</a> |
<a href="cotizacion_crear.php">Nueva cotización simple</a> |
<a href="cotizacion_crear_multiple.php">Nueva cotización múltiple</a>

<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Folio</th>
        <th>Cliente</th>
        <th>Usuario</th>
        <th>Fecha</th>
        <th>Vigencia</th>
        <th>Forma pago</th>
        <th>Total</th>
        <th>Estado</th>
        <th>Semáforo</th>
        <th>Venta ID</th>
        <th>Acciones</th>
    </tr>

    <?php while ($cotizacion = $resultado->fetch_assoc()): ?>
        <?php 
            $cliente = $cotizacion["razon_social"] ?: $cotizacion["nombre_completo"];
        ?>

        <tr>
            <td><?php echo $cotizacion["id"]; ?></td>

            <td><?php echo htmlspecialchars($cotizacion["folio"]); ?></td>

            <td><?php echo htmlspecialchars($cliente); ?></td>

            <td><?php echo htmlspecialchars($cotizacion["usuario"]); ?></td>

            <td><?php echo $cotizacion["fecha_cotizacion"]; ?></td>

            <td><?php echo $cotizacion["vigencia_hasta"]; ?></td>

            <td><?php echo htmlspecialchars($cotizacion["forma_pago"]); ?></td>

            <td>$<?php echo number_format($cotizacion["total"], 2); ?></td>

            <!-- ESTADO -->
            <td>
                <?php if ($cotizacion["estado"] == "convertida"): ?>
                    <span class="badge badge-verde">VERDE</span>
                <?php elseif ($cotizacion["estado"] == "cancelada"): ?>
                    <span class="badge badge-rojo">ROJO</span>
                <?php else: ?>
                    <span class="badge badge-amarillo">AMARILLO</span>
                <?php endif; ?>
            </td>

            <!-- SEMÁFORO -->
            <td>
                <?php if ($cotizacion["estado"] == "convertida"): ?>
                    <span class="badge badge-verde">●</span>
                <?php elseif ($cotizacion["estado"] == "cancelada"): ?>
                    <span class="badge badge-rojo">●</span>
                <?php else: ?>
                    <span class="badge badge-amarillo">●</span>
                <?php endif; ?>
            </td>

            <!-- VENTA ID -->
            <td>
                <?php echo $cotizacion["venta_id"] ?: "-"; ?>
            </td>

            <!-- ACCIONES -->
            <td>
                <a href="cotizacion_ver.php?id=<?php echo $cotizacion["id"]; ?>">
                    Ver detalle
                </a>

                <?php if ($cotizacion["estado"] == "pendiente"): ?>
                    | 
                    <a href="cotizacion_convertir.php?id=<?php echo $cotizacion["id"]; ?>">
                        Convertir a venta
                    </a>
                <?php endif; ?>
            </td>
        </tr>

    <?php endwhile; ?>
</table>

<?php require_once "includes/footer.php"; ?>