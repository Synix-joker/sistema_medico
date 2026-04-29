<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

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

    $sql = "INSERT INTO proveedores (
        tipo_proveedor, nombre_comercial, razon_social, rfc, nombre_contacto,
        telefono, email, direccion, ciudad, estado_republica,
        codigo_postal, observaciones, estado
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssssssss",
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
        $observaciones
    );

    $stmt->execute();

    header("Location: proveedores.php");
    exit;
}
?>

<h1>Nuevo proveedor</h1>

<a href="proveedores.php">Volver a proveedores</a>
<br><br>

<form method="POST">
    <label>Tipo proveedor:</label><br>
    <input type="text" name="tipo_proveedor" placeholder="distribuidor, fabricante, mayorista"><br><br>

    <label>Nombre comercial:</label><br>
    <input type="text" name="nombre_comercial" required><br><br>

    <label>Razón social:</label><br>
    <input type="text" name="razon_social"><br><br>

    <label>RFC:</label><br>
    <input type="text" name="rfc"><br><br>

    <label>Nombre contacto:</label><br>
    <input type="text" name="nombre_contacto"><br><br>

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

    <button type="submit">Guardar proveedor</button>
</form>
<?php require_once "includes/footer.php"; ?>