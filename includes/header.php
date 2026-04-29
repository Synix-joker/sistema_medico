<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema MEDSESA</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="topbar">
    <strong>Sistema MEDSESA</strong>

    <a href="dashboard.php">Inicio</a>

    <?php if (esAdministrador() || esCompras()): ?>
        <a href="productos.php">Productos</a>
        <a href="proveedores.php">Proveedores</a>
        <a href="compras.php">Compras</a>
    <?php endif; ?>

    <?php if (esAdministrador() || esVentas()): ?>
        <a href="clientes.php">Clientes</a>
        <a href="ventas.php">Ventas</a>
        <a href="cotizaciones.php">Cotizaciones</a>
    <?php endif; ?>

    <?php if (esAdministrador() || esVentas() || esCompras()): ?>
    	<a href="inventario.php">Inventario</a>
    	<a href="inventario_conteo.php">Conteo inventario</a>
	<a href="inventario_conteos_historial.php">Historial conteos</a>
    <?php endif; ?>

    <?php if (esAdministrador()): ?>
        <a href="devoluciones.php">Devoluciones</a>
        <a href="reportes.php">Reportes</a>
    <?php endif; ?>

    <a href="logout.php" style="float:right;">Cerrar sesión</a>
</div>

<div class="container">

<?php if (isset($_SESSION["error"])): ?>
    <div style="background:#dc3545; color:white; padding:10px; margin-bottom:10px; border-radius:5px;">
        <?php 
            echo $_SESSION["error"]; 
            unset($_SESSION["error"]);
        ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION["success"])): ?>
    <div style="background:#28a745; color:white; padding:10px; margin-bottom:10px; border-radius:5px;">
        <?php 
            echo $_SESSION["success"]; 
            unset($_SESSION["success"]);
        ?>
    </div>
<?php endif; ?>