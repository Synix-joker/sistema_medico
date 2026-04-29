<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: clientes.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo_cliente = $_POST["tipo_cliente"];
    $nombre = $_POST["nombre"];
    $apellido_paterno = $_POST["apellido_paterno"];
    $apellido_materno = $_POST["apellido_materno"];
    $nombre_completo = trim($nombre . " " . $apellido_paterno . " " . $apellido_materno);
    $razon_social = $_POST["razon_social"];
    $rfc = $_POST["rfc"];
    $telefono = $_POST["telefono"];
    $email = $_POST["email"];
    $direccion = $_POST["direccion"];
    $ciudad = $_POST["ciudad"];
    $estado_republica = $_POST["estado_republica"];
    $codigo_postal = $_POST["codigo_postal"];
    $observaciones = $_POST["observaciones"];

    $sql = "UPDATE clientes SET
        tipo_cliente = ?,
        nombre = ?,
        apellido_paterno = ?,
        apellido_materno = ?,
        nombre_completo = ?,
        razon_social = ?,
        rfc = ?,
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
        "ssssssssssssssi",
        $tipo_cliente,
        $nombre,
        $apellido_paterno,
        $apellido_materno,
        $nombre_completo,
        $razon_social,
        $rfc,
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

    header("Location: clientes.php");
    exit;
}

$sql = "SELECT * FROM clientes WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    header("Location: clientes.php");
    exit;
}

$cliente = $resultado->fetch_assoc();
?>

<h1>Editar cliente</h1>

<a href="clientes.php">Volver a clientes</a>
<br><br>

<form method="POST">
    <label>Tipo cliente:</label><br>
    <select name="tipo_cliente" required>
        <option value="persona" <?php echo $cliente["tipo_cliente"] == "persona" ? "selected" : ""; ?>>Persona</option>
        <option value="empresa" <?php echo $cliente["tipo_cliente"] == "empresa" ? "selected" : ""; ?>>Empresa</option>
        <option value="mostrador" <?php echo $cliente["tipo_cliente"] == "mostrador" ? "selected" : ""; ?>>Mostrador</option>
    </select><br><br>

    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($cliente["nombre"]); ?>"><br><br>

    <label>Apellido paterno:</label><br>
    <input type="text" name="apellido_paterno" value="<?php echo htmlspecialchars($cliente["apellido_paterno"]); ?>"><br><br>

    <label>Apellido materno:</label><br>
    <input type="text" name="apellido_materno" value="<?php echo htmlspecialchars($cliente["apellido_materno"]); ?>"><br><br>

    <label>Razón social:</label><br>
    <input type="text" name="razon_social" value="<?php echo htmlspecialchars($cliente["razon_social"]); ?>"><br><br>

    <label>RFC:</label><br>
    <input type="text" name="rfc" value="<?php echo htmlspecialchars($cliente["rfc"]); ?>"><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono" value="<?php echo htmlspecialchars($cliente["telefono"]); ?>"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($cliente["email"]); ?>"><br><br>

    <label>Dirección:</label><br>
    <textarea name="direccion"><?php echo htmlspecialchars($cliente["direccion"]); ?></textarea><br><br>

    <label>Ciudad:</label><br>
    <input type="text" name="ciudad" value="<?php echo htmlspecialchars($cliente["ciudad"]); ?>"><br><br>

    <label>Estado:</label><br>
    <input type="text" name="estado_republica" value="<?php echo htmlspecialchars($cliente["estado_republica"]); ?>"><br><br>

    <label>Código postal:</label><br>
    <input type="text" name="codigo_postal" value="<?php echo htmlspecialchars($cliente["codigo_postal"]); ?>"><br><br>

    <label>Observaciones:</label><br>
    <textarea name="observaciones"><?php echo htmlspecialchars($cliente["observaciones"]); ?></textarea><br><br>

    <button type="submit">Guardar cambios</button>
</form>
<?php require_once "includes/footer.php"; ?>