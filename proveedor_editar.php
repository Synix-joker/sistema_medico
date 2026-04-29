<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: proveedores.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo_proveedor = $_POST["tipo_proveedor"];
    $nombre_comercial = $_POST["nombre_comercial"];
    $razon_social = $_POST["razon_social"];
    $rfc = $_POST["rfc"];
    $nombre_contacto = $_POST["nombre_contacto"];
    $telefono = $_POST["telefono"];
    $email = $_POST["email"];
    $direccion = $_POST["direccion"];
    $ciudad = $_POST["ciudad"];
    $estado_republica = $_POST["estado_republica"];
    $codigo_postal = $_POST["codigo_postal"];
    $observaciones = $_POST["observaciones"];

    $sql = "UPDATE proveedores SET
        tipo_proveedor = ?,
        nombre_comercial = ?,
        razon_social = ?,
        rfc = ?,
        nombre_contacto = ?,
        telefono = ?,
        email = ?,
        direccion = ?,
        ciudad = ?,
        estado_republica = ?,
        codigo_postal = ?,
        observaciones = ?
        WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssssssssi",
        $tipo_proveedor,
        $nombre_comercial,
        $razon_social,
        $rfc,
        $nombre_contacto,
        $telefono,
        $email,
        $direccion,
        $ciudad,
        $estado_republica,
        $codigo_postal,
        $observaciones,
        $id
    );

    $stmt->execute();

    header("Location: proveedores.php");
    exit;
}

$sql = "SELECT * FROM proveedores WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    header("Location: proveedores.php");
    exit;
}

$proveedor = $resultado->fetch_assoc();
?>

<h1>Editar proveedor</h1>

<a href="proveedores.php">Volver a proveedores</a>
<br><br>

<form method="POST">
    <label>Tipo proveedor:</label><br>
    <input type="text" name="tipo_proveedor" value="<?php echo htmlspecialchars($proveedor["tipo_proveedor"]); ?>"><br><br>

    <label>Nombre comercial:</label><br>
    <input type="text" name="nombre_comercial" value="<?php echo htmlspecialchars($proveedor["nombre_comercial"]); ?>" required><br><br>

    <label>Razón social:</label><br>
    <input type="text" name="razon_social" value="<?php echo htmlspecialchars($proveedor["razon_social"]); ?>"><br><br>

    <label>RFC:</label><br>
    <input type="text" name="rfc" value="<?php echo htmlspecialchars($proveedor["rfc"]); ?>"><br><br>

    <label>Nombre contacto:</label><br>
    <input type="text" name="nombre_contacto" value="<?php echo htmlspecialchars($proveedor["nombre_contacto"]); ?>"><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono" value="<?php echo htmlspecialchars($proveedor["telefono"]); ?>"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($proveedor["email"]); ?>"><br><br>

    <label>Dirección:</label><br>
    <textarea name="direccion"><?php echo htmlspecialchars($proveedor["direccion"]); ?></textarea><br><br>

    <label>Ciudad:</label><br>
    <input type="text" name="ciudad" value="<?php echo htmlspecialchars($proveedor["ciudad"]); ?>"><br><br>

    <label>Estado:</label><br>
    <input type="text" name="estado_republica" value="<?php echo htmlspecialchars($proveedor["estado_republica"]); ?>"><br><br>

    <label>Código postal:</label><br>
    <input type="text" name="codigo_postal" value="<?php echo htmlspecialchars($proveedor["codigo_postal"]); ?>"><br><br>

    <label>Observaciones:</label><br>
    <textarea name="observaciones"><?php echo htmlspecialchars($proveedor["observaciones"]); ?></textarea><br><br>

    <button type="submit">Guardar cambios</button>
</form>
<?php require_once "includes/footer.php"; ?>