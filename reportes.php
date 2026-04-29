<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";
?>

<h1>Reportes</h1>

<div class="menu">
    <a href="reporte_ventas.php">Reporte de ventas</a>
    <a href="reporte_compras.php">Reporte de compras</a>
    <a href="reporte_inventario_bajo.php">Inventario bajo</a>
</div>

<?php require_once "includes/footer.php"; ?>