<?php
require_once "includes/auth.php";
require_once "config/database.php";
validarPermiso([1, 2]);
require_once "includes/header.php";

$busqueda = $_GET["busqueda"] ?? "";

if ($busqueda !== "") {
    $sql = "SELECT * FROM clientes
            WHERE nombre_completo LIKE ?
            OR razon_social LIKE ?
            OR rfc LIKE ?
            OR telefono LIKE ?
            OR email LIKE ?
            ORDER BY id DESC";

    $param = "%" . $busqueda . "%";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $param, $param, $param, $param, $param);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $sql = "SELECT * FROM clientes ORDER BY id DESC";
    $resultado = $conn->query($sql);
}
?>

<h1>Clientes</h1>

<a href="dashboard.php">Volver al menú</a> |
<a href="cliente_crear.php">Nuevo cliente</a>

<br><br>

<form method="GET">
    <input type="text" name="busqueda" placeholder="Buscar cliente" value="<?php echo htmlspecialchars($busqueda); ?>">
    <button type="submit">Buscar</button>
    <a href="clientes.php">Limpiar</a>
</form>

<br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Tipo</th>
        <th>Nombre completo</th>
        <th>Razón social</th>
        <th>RFC</th>
        <th>Teléfono</th>
        <th>Email</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

    <?php while ($cliente = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?php echo $cliente["id"]; ?></td>
            <td><?php echo htmlspecialchars($cliente["tipo_cliente"]); ?></td>
            <td><?php echo htmlspecialchars($cliente["nombre_completo"]); ?></td>
            <td><?php echo htmlspecialchars($cliente["razon_social"]); ?></td>
            <td><?php echo htmlspecialchars($cliente["rfc"]); ?></td>
            <td><?php echo htmlspecialchars($cliente["telefono"]); ?></td>
            <td><?php echo htmlspecialchars($cliente["email"]); ?></td>
            <td><?php echo $cliente["estado"] == 1 ? "Activo" : "Inactivo"; ?></td>
            <td>
    <a href="cliente_editar.php?id=<?php echo $cliente["id"]; ?>">Editar</a>
    |
    <a href="cliente_inactivar.php?id=<?php echo $cliente["id"]; ?>" onclick="return confirm('¿Seguro que deseas cambiar el estado de este cliente?')">
        <?php echo $cliente["estado"] == 1 ? "Inactivar" : "Activar"; ?>
    </a>
</td>
        </tr>
    <?php endwhile; ?>
</table>
<?php require_once "includes/footer.php"; ?>