<?php
require_once "includes/auth.php";
require_once "config/database.php";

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

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket de venta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #333;
        }

        .ticket {
            max-width: 800px;
            margin: auto;
        }

        .header {
            text-align: center;
        }

        .header img {
            max-width: 120px;
            margin-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            color: #102a43;
        }

        .info {
            margin-top: 20px;
        }

        .info p {
            margin: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th {
            background: #102a43;
            color: white;
            padding: 10px;
        }

        table td {
            border-bottom: 1px solid #ddd;
            padding: 8px;
        }

        .right {
            text-align: right;
        }

        .totales {
            margin-top: 20px;
            text-align: right;
        }

        .totales p {
            margin: 4px 0;
            font-size: 16px;
        }

        .total-final {
            font-size: 20px;
            font-weight: bold;
            color: #102a43;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 13px;
            color: #777;
        }

        .acciones {
            margin-top: 20px;
            text-align: center;
        }

        button {
            background: #0967d2;
            color: white;
            padding: 10px 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        @media print {
            .acciones {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="ticket">

    <div class="header">
        <img src="assets/img/logo.png" alt="MEDSESA">
        <h2>MEDSESA</h2>
        <p>Sistema de ventas</p>
    </div>

    <div class="info">
        <p><strong>Folio:</strong> <?php echo htmlspecialchars($venta["folio"]); ?></p>
        <p><strong>Fecha:</strong> <?php echo $venta["fecha_venta"]; ?></p>
        <p><strong>Cliente:</strong> <?php echo htmlspecialchars($cliente); ?></p>
        <p><strong>Vendedor:</strong> <?php echo htmlspecialchars($venta["usuario"]); ?></p>
        <p><strong>Forma de pago:</strong> <?php echo htmlspecialchars($venta["forma_pago"]); ?></p>
    </div>

    <table>
        <tr>
            <th>Producto</th>
            <th>Cant</th>
            <th>Precio</th>
            <th>Subtotal</th>
            <th>IVA</th>
            <th>Total línea</th>
        </tr>

        <?php while ($detalle = $detalles->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($detalle["producto"]); ?></td>
            <td><?php echo $detalle["cantidad"]; ?></td>
            <td class="right">$<?php echo number_format($detalle["precio_unitario"], 2); ?></td>
            <td class="right">$<?php echo number_format($detalle["subtotal"], 2); ?></td>
            <td class="right">$<?php echo number_format($detalle["iva"], 2); ?></td>
            <td class="right">$<?php echo number_format($detalle["subtotal"] + $detalle["iva"], 2); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="totales">
        <p>Subtotal: $<?php echo number_format($venta["subtotal"], 2); ?></p>
        <p>Descuento: $<?php echo number_format($venta["descuento"], 2); ?></p>
        <p>IVA: $<?php echo number_format($venta["iva"], 2); ?></p>
        <p class="total-final">Total: $<?php echo number_format($venta["total"], 2); ?></p>
    </div>

    <div class="footer">
        <p>Gracias por su compra</p>
    </div>

    <div class="acciones">
        <button onclick="window.print()">Imprimir</button>
        <br><br>
        <a href="venta_ver.php?id=<?php echo $id; ?>">Volver</a>
    </div>

</div>

</body>
</html>