<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codigo = $_POST["codigo"];
    $codigo_barras = $_POST["codigo_barras"];
    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $categoria = $_POST["categoria"];
    $unidad_medida = $_POST["unidad_medida"];
    $lleva_iva = $_POST["lleva_iva"];
    $precio_compra = $_POST["precio_compra"];
    $precio_venta = $_POST["precio_venta"];
    $stock_minimo = $_POST["stock_minimo"];
    $stock_actual = $_POST["stock_actual"];

    $sql = "INSERT INTO productos (
        codigo, codigo_barras, nombre, descripcion, categoria, unidad_medida,
        lleva_iva, precio_compra, precio_venta, stock_minimo, stock_actual, estado
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssiddii",
        $codigo,
        $codigo_barras,
        $nombre,
        $descripcion,
        $categoria,
        $unidad_medida,
        $lleva_iva,
        $precio_compra,
        $precio_venta,
        $stock_minimo,
        $stock_actual
    );

    if ($stmt->execute()) {
        header("Location: productos.php");
        exit;
    } else {
        echo "Error al guardar: " . $conn->error;
    }
}
?>

<h1>Nuevo producto</h1>

<a href="productos.php">Volver a productos</a>
<br><br>

<form method="POST">
    <label>Código:</label><br>
    <input type="text" name="codigo" required><br><br>

    <label>Código de barras:</label><br>
    <input type="text" name="codigo_barras"><br><br>

    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion"></textarea><br><br>

    <label>Categoría:</label><br>
    <input type="text" name="categoria"><br><br>

    <label>Unidad de medida:</label><br>
    <input type="text" name="unidad_medida"><br><br>

    <label>¿Lleva IVA?</label><br>
    <select name="lleva_iva">
        <option value="1">Sí</option>
        <option value="0">No</option>
    </select><br><br>

    <label>Precio compra:</label><br>
    <input type="number" step="0.01" name="precio_compra" required><br><br>

    <label>Precio venta:</label><br>
    <input type="number" step="0.01" name="precio_venta" required><br><br>

    <label>Stock mínimo:</label><br>
    <input type="number" name="stock_minimo" value="0" required><br><br>

    <label>Stock inicial:</label><br>
    <input type="number" name="stock_actual" value="0" required><br><br>

    <button type="submit">Guardar producto</button>
</form>
<?php require_once "includes/footer.php"; ?>