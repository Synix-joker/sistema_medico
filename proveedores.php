<?php
require_once "includes/auth.php";
require_once "config/database.php";
validarPermiso([1, 3]);
require_once "includes/header.php";

$busqueda = $_GET["busqueda"] ?? "";

if ($busqueda !== "") {
    $sql = "SELECT * FROM proveedores
            WHERE nombre_comercial LIKE ?
            OR razon_social LIKE ?
            OR rfc LIKE ?
            OR nombre_contacto LIKE ?
            OR telefono LIKE ?
            OR email LIKE ?
            ORDER BY id DESC";

    $param = "%" . $busqueda . "%";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $param, $param, $param, $param, $param, $param);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $sql = "SELECT * FROM proveedores ORDER BY id DESC";
    $resultado = $conn->query($sql);
}
?>

<h1>Proveedores</h1>

<a href="dashboard.php">Volver al menú</a> |
<a href="proveedor_crear.php">Nuevo proveedor</a>

<br><br>

<form method="GET">
    <input type="text" name="busqueda" placeholder="Buscar proveedor" value="<?php echo htmlspecialchars($busqueda); ?>">
    <button type="submit">Buscar</button>
    <a href="proveedores.php">Limpiar</a>
</form>

<br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Tipo</th>
        <th>Nombre comercial</th>
        <th>Razón social</th>
        <th>RFC</th>
        <th>Contacto</th>
        <th>Teléfono</th>
        <th>Email</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

    <?php while ($proveedor = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?php echo $proveedor["id"]; ?></td>
            <td><?php echo htmlspecialchars($proveedor["tipo_proveedor"]); ?></td>
            <td><?php echo htmlspecialchars($proveedor["nombre_comercial"]); ?></td>
            <td><?php echo htmlspecialchars($proveedor["razon_social"]); ?></td>
            <td><?php echo htmlspecialchars($proveedor["rfc"]); ?></td>
            <td><?php echo htmlspecialchars($proveedor["nombre_contacto"]); ?></td>
            <td><?php echo htmlspecialchars($proveedor["telefono"]); ?></td>
            <td><?php echo htmlspecialchars($proveedor["email"]); ?></td>
            <td><?php echo $proveedor["estado"] == 1 ? "Activo" : "Inactivo"; ?></td>
            <td>
    <a href="proveedor_editar.php?id=<?php echo $proveedor["id"]; ?>">Editar</a>
    |
    <a href="proveedor_inactivar.php?id=<?php echo $proveedor["id"]; ?>" onclick="return confirm('¿Seguro que deseas cambiar el estado de este proveedor?')">
        <?php echo $proveedor["estado"] == 1 ? "Inactivar" : "Activar"; ?>
    </a>
</td>
        </tr>
    <?php endwhile; ?>
</table>
<?php require_once "includes/footer.php"; ?>