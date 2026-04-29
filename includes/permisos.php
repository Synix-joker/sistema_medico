<?php

function esAdministrador() {
    return isset($_SESSION["rol_id"]) && $_SESSION["rol_id"] == 1;
}

function esVentas() {
    return isset($_SESSION["rol_id"]) && $_SESSION["rol_id"] == 2;
}

function esCompras() {
    return isset($_SESSION["rol_id"]) && $_SESSION["rol_id"] == 3;
}

function validarPermiso($rolesPermitidos) {
    if (!isset($_SESSION["rol_id"])) {
        header("Location: login.php");
        exit;
    }

    if (!in_array($_SESSION["rol_id"], $rolesPermitidos)) {
        echo "<h1>Acceso denegado</h1>";
        echo "<p>No tienes permiso para acceder a esta sección.</p>";
        echo "<a href='dashboard.php'>Volver al inicio</a>";
        exit;
    }
}