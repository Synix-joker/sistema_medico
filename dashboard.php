<?php
require_once "includes/auth.php";
require_once "config/database.php";

$inicio_mes = date("Y-m-01");
$hoy = date("Y-m-d");

$sql = "SELECT IFNULL(SUM(total), 0) AS total 
        FROM ventas 
        WHERE estado = 'registrada'
        AND fecha_venta BETWEEN ? AND ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $inicio_mes, $hoy);
$stmt->execute();
$total_ventas_mes = $stmt->get_result()->fetch_assoc()["total"];

$sql = "SELECT IFNULL(SUM(total), 0) AS total 
        FROM compras 
        WHERE estado = 'registrada'
        AND fecha_compra BETWEEN ? AND ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $inicio_mes, $hoy);
$stmt->execute();
$total_compras_mes = $stmt->get_result()->fetch_assoc()["total"];

$sql = "SELECT COUNT(*) AS total 
        FROM productos 
        WHERE stock_actual <= stock_minimo";
$productos_bajo_stock = $conn->query($sql)->fetch_assoc()["total"];

$sql = "SELECT COUNT(*) AS total 
        FROM cotizaciones 
        WHERE estado = 'pendiente'";
$cotizaciones_pendientes = $conn->query($sql)->fetch_assoc()["total"];

require_once "includes/header.php";
?>

<h1>Dashboard</h1>

<p>Bienvenido: <?php echo $_SESSION["usuario_nombre"]; ?></p>

<div class="card-grid">
    <div class="card">
        <h3>Ventas del mes</h3>
        <div class="big">$<?php echo number_format($total_ventas_mes, 2); ?></div>
        <p>Ventas registradas del mes actual</p>
    </div>

    <div class="card">
        <h3>Compras del mes</h3>
        <div class="big">$<?php echo number_format($total_compras_mes, 2); ?></div>
        <p>Compras registradas del mes actual</p>
    </div>

    <div class="card">
        <h3>Inventario bajo</h3>
        <div class="big"><?php echo $productos_bajo_stock; ?></div>
        <p>Productos en mínimo o agotados</p>
    </div>

    <div class="card">
        <h3>Cotizaciones pendientes</h3>
        <div class="big"><?php echo $cotizaciones_pendientes; ?></div>
        <p>Cotizaciones sin convertir a venta</p>
    </div>
</div>

<hr>

<h2>Accesos rápidos</h2>

<div class="menu">
    <a href="productos.php">Productos</a>
    <a href="clientes.php">Clientes</a>
    <a href="proveedores.php">Proveedores</a>
    <a href="compras.php">Compras</a>
    <a href="ventas.php">Ventas</a>
    <a href="cotizaciones.php">Cotizaciones</a>
    <a href="inventario.php">Inventario</a>
    <a href="devoluciones.php">Devoluciones</a>
    <a href="reportes.php">Reportes</a>
</div>

<!-- mejora dashboard -->

<?php require_once "includes/footer.php"; ?>