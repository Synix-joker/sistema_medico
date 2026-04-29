<?php
require_once "includes/auth.php";
require_once "config/database.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: cotizaciones.php");
    exit;
}

$sql = "SELECT 
            co.*,
            c.nombre_completo,
            c.razon_social,
            u.nombre AS usuario
        FROM cotizaciones co
        INNER JOIN clientes c ON co.cliente_id = c.id
        INNER JOIN usuarios u ON co.usuario_id = u.id
        WHERE co.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    header("Location: cotizaciones.php");
    exit;
}

$cotizacion = $resultado->fetch_assoc();
$cliente = $cotizacion["razon_social"] ?: $cotizacion["nombre_completo"];

$sql = "SELECT 
            dc.*,
            p.codigo,
            p.nombre AS producto
        FROM detalle_cotizaciones dc
        INNER JOIN productos p ON dc.producto_id = p.id
        WHERE dc.cotizacion_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$detalles = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cotización</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            width: 700px;
            margin: 0 auto;
            color: #000;
        }

        .documento {
            padding: 20px;
        }

        h1, h2, h3, p {
            margin: 5px 0;
        }

        .titulo {
            text-align: center;
        }

        .linea {
            border-top: 1px solid #000;
            margin: 12px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th {
            background: #eee;
        }

        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }

        .right {
            text-align: right;
        }

        .total {
            font-weight: bold;
            font-size: 15px;
        }

        .no-print {
            margin-top: 20px;
            text-align: center;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 0 auto;
            }
        }
    </style>
</head>
<body>

<div class="documento">
    <div class="titulo">
        <h1>MEDSESA</h1>
        <h2>COTIZACIÓN</h2>
    </div>

    <div class="linea"></div>

    <p><strong>Folio:</strong> <?php echo htmlspecialchars($cotizacion["folio"]); ?></p>
    <p><strong>Fecha:</strong> <?php echo $cotizacion["fecha_cotizacion"]; ?></p>
    <p><strong>Vigencia:</strong> <?php echo $cotizacion["vigencia_hasta"]; ?></p>
    <p><strong>Cliente:</strong> <?php echo htmlspecialchars($cliente); ?></p>
    <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($cotizacion["cliente_telefono_snapshot"]); ?></p>
    <p><strong>Usuario:</strong> <?php echo htmlspecialchars($cotizacion["usuario"]); ?></p>
    <p><strong>Forma de pago:</strong> <?php echo htmlspecialchars($cotizacion["forma_pago"]); ?></p>

    <div class="linea"></div>

    <table>
        <tr>
            <th>Código</th>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio unitario</th>
            <th>Subtotal</th>
        </tr>

        <?php while ($detalle = $detalles->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($detalle["codigo"]); ?></td>
                <td><?php echo htmlspecialchars($detalle["producto"]); ?></td>
                <td><?php echo $detalle["cantidad"]; ?></td>
                <td>$<?php echo number_format($detalle["precio_unitario"], 2); ?></td>
                <td>$<?php echo number_format($detalle["subtotal"], 2); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <div class="linea"></div>

    <p class="right">Subtotal: $<?php echo number_format($cotizacion["subtotal"], 2); ?></p>
    <p class="right">Descuento: $<?php echo number_format($cotizacion["descuento"], 2); ?></p>
    <p class="right total">Total: $<?php echo number_format($cotizacion["total"], 2); ?></p>

    <div class="linea"></div>

    <p><strong>Observaciones:</strong></p>
    <p><?php echo htmlspecialchars($cotizacion["observaciones"]); ?></p>

    <br>
    <p>Precios sujetos a vigencia de la cotización.</p>
</div>

<div class="no-print">
    <button onclick="window.print()">Imprimir</button>
    <br><br>
    <a href="cotizacion_ver.php?id=<?php echo $id; ?>">Volver</a>
</div>

</body>
</html>