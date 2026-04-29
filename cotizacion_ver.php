<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/numero_letra.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: cotizaciones.php");
    exit;
}

$sql = "SELECT 
            c.*,
            cl.nombre_completo,
            cl.razon_social
        FROM cotizaciones c
        INNER JOIN clientes cl ON c.cliente_id = cl.id
        WHERE c.id = ?";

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
    margin: 30px;
    color: #333;
}

.contenedor {
    max-width: 900px;
    margin: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header img {
    width: 140px;
}

.datos-empresa {
    text-align: right;
    font-size: 14px;
}

.titulo {
    text-align: right;
    color: #28a745;
    font-size: 28px;
    font-weight: bold;
    margin-top: 10px;
}

.info {
    margin-top: 20px;
}

.info p {
    margin: 5px 0;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th {
    background: #28a745;
    color: white;
    padding: 10px;
}

td {
    border-bottom: 1px solid #ddd;
    padding: 8px;
}

.right {
    text-align: right;
}

.total {
    margin-top: 15px;
    text-align: right;
    font-size: 18px;
    font-weight: bold;
}

.total-letra {
    margin-top: 5px;
    text-align: right;
    font-size: 14px;
    color: #555;
}

.footer {
    margin-top: 30px;
    font-size: 13px;
}

button {
    margin-top: 15px;
    padding: 10px 15px;
    background: #0967d2;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

@media print {
    button {
        display: none;
    }
}
</style>
</head>

<body>

<div class="contenedor">

    <div class="header">
        <img src="assets/img/logo.png">

        <div class="datos-empresa">
            <strong>MEDSESA</strong><br>
            Distribuidora de Medicamentos<br>
            Tel: 55 0000 0000<br>
            contacto@medsesa.com
        </div>
    </div>

    <div class="titulo">
        COTIZACIÓN
    </div>

    <div class="info">
        <p><strong>Folio:</strong> <?php echo htmlspecialchars($cotizacion["folio"]); ?></p>
        <p><strong>Fecha:</strong> <?php echo $cotizacion["fecha_cotizacion"]; ?></p>
        <p><strong>Vigencia:</strong> <?php echo $cotizacion["fecha_vigencia"]; ?></p>
        <p><strong>Cliente:</strong> <?php echo htmlspecialchars($cliente); ?></p>
        <p><strong>Forma de pago:</strong> <?php echo htmlspecialchars($cotizacion["forma_pago"]); ?></p>
    </div>

    <table>
        <tr>
            <th>Descripción</th>
            <th>Cantidad</th>
            <th>Precio Unit.</th>
            <th>IVA</th>
            <th>Total</th>
        </tr>

        <?php while ($d = $detalles->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($d["producto"]); ?></td>
            <td class="right"><?php echo $d["cantidad"]; ?></td>
            <td class="right">$<?php echo number_format($d["precio_unitario"], 2); ?></td>
            <td class="right">$<?php echo number_format($d["iva"], 2); ?></td>
            <td class="right">$<?php echo number_format($d["subtotal"] + $d["iva"], 2); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="total">
        TOTAL: $<?php echo number_format($cotizacion["total"], 2); ?>
    </div>

    <div class="total-letra">
        (<?php echo numeroALetras($cotizacion["total"]); ?>)
    </div>

    <div class="footer">
        <p>Precios sujetos a cambio sin previo aviso.</p>
    </div>

    <button onclick="window.print()">Imprimir</button>

    <br><br>

    <button onclick="cancelarCotizacion(<?php echo $cotizacion['id']; ?>)">
        Cancelar cotización
    </button>

</div>

<script>
async function cancelarCotizacion(id) {
    if (!confirm("¿Cancelar cotización?")) return;

    const res = await fetch("cancelar_cotizacion.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({ cotizacion_id: id })
    });

    const data = await res.json();

    alert(data.message);

    if (data.success) {
        window.location.href = "cotizaciones.php";
    }
}
</script>

</body>
</html>