<?php
require_once "includes/auth.php";
require_once "config/database.php";
validarPermiso([1, 3]);
require_once "includes/header.php";

$busqueda = $_GET["busqueda"] ?? "";

if ($busqueda !== "") {
    $sql = "SELECT * FROM productos
            WHERE codigo LIKE ?
            OR codigo_barras LIKE ?
            OR nombre LIKE ?
            OR categoria LIKE ?
            ORDER BY id DESC";

    $param = "%" . $busqueda . "%";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $param, $param, $param, $param);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $sql = "SELECT * FROM productos ORDER BY id DESC";
    $resultado = $conn->query($sql);
}
?>

<h1>Productos</h1>

<a href="dashboard.php">Volver al menú</a> |
<a href="producto_crear.php">Nuevo producto</a>

<br><br>

<form method="GET">
    <input type="text" name="busqueda" placeholder="Buscar por código, barras, nombre o categoría" value="<?php echo htmlspecialchars($busqueda); ?>">
    <button type="submit">Buscar</button>
    <a href="productos.php">Limpiar</a>
</form>

<br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Código</th>
        <th>Código barras</th>
        <th>Nombre</th>
        <th>Categoría</th>
        <th>Precio venta</th>
        <th>Stock actual</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

    <?php while ($producto = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?php echo $producto["id"]; ?></td>
            <td><?php echo htmlspecialchars($producto["codigo"]); ?></td>
            <td><?php echo htmlspecialchars($producto["codigo_barras"]); ?></td>
            <td><?php echo htmlspecialchars($producto["nombre"]); ?></td>
            <td><?php echo htmlspecialchars($producto["categoria"]); ?></td>
            <td><?php echo $producto["precio_venta"]; ?></td>
            <td><?php echo $producto["stock_actual"]; ?></td>
            <td><?php echo $producto["estado"] == 1 ? "Activo" : "Inactivo"; ?></td>
            <td>
             <a href="producto_editar.php?id=<?php echo $producto["id"]; ?>">Editar</a>
                |
             <a href="producto_inactivar.php?id=<?php echo $producto["id"]; ?>" onclick="return confirm('¿Seguro que deseas cambiar el estado de este producto?')">
            <?php echo $producto["estado"] == 1 ? "Inactivar" : "Activar"; ?>
            </a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
<?php require_once "includes/footer.php"; ?>