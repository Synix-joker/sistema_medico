<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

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

    $sql = "INSERT INTO clientes (
        tipo_cliente, nombre, apellido_paterno, apellido_materno, nombre_completo,
        razon_social, rfc, telefono, email, direccion, ciudad,
        estado_republica, codigo_postal, observaciones, estado
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssssssssss",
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
        $observaciones
    );

    $stmt->execute();

    header("Location: clientes.php");
    exit;
}
?>

<h1>Nuevo cliente</h1>

<a href="clientes.php">Volver a clientes</a>
<br><br>

<form method="POST">
    <label>Tipo cliente:</label><br>
    <select name="tipo_cliente" required>
        <option value="persona">Persona</option>
        <option value="empresa">Empresa</option>
        <option value="mostrador">Mostrador</option>
    </select><br><br>

    <label>Nombre:</label><br>
    <input type="text" name="nombre"><br><br>

    <label>Apellido paterno:</label><br>
    <input type="text" name="apellido_paterno"><br><br>

    <label>Apellido materno:</label><br>
    <input type="text" name="apellido_materno"><br><br>

    <label>Razón social:</label><br>
    <input type="text" name="razon_social"><br><br>

    <label>RFC:</label><br>
    <input type="text" name="rfc"><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono"><br><br>

    <label>Email:</label><br>
    <input type="email" name="email"><br><br>

    <label>Dirección:</label><br>
    <textarea name="direccion"></textarea><br><br>

    <label>Ciudad:</label><br>
    <input type="text" name="ciudad"><br><br>

    <label>Estado:</label><br>
    <input type="text" name="estado_republica"><br><br>

    <label>Código postal:</label><br>
    <input type="text" name="codigo_postal"><br><br>

    <label>Observaciones:</label><br>
    <textarea name="observaciones"></textarea><br><br>

    <button type="submit">Guardar cliente</button>
</form>
<?php require_once "includes/footer.php"; ?>