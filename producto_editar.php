<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: productos.php");
    exit;
}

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

    $sql = "UPDATE productos SET
        codigo = ?,
        codigo_barras = ?,
        nombre = ?,
        descripcion = ?,
        categoria = ?,
        unidad_medida = ?,
        lleva_iva = ?,
        precio_compra = ?,
        precio_venta = ?,
        stock_minimo = ?
        WHERE id = ?";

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
        $id
    );

    $stmt->execute();

    header("Location: productos.php");
    exit;
}

$sql = "SELECT * FROM productos WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    header("Location: productos.php");
    exit;
}

$producto = $resultado->fetch_assoc();
?>

<h1>Editar producto</h1>

<a href="productos.php">Volver a productos</a>
<br><br>

<form method="POST">
    <label>Código:</label><br>
    <input type="text" name="codigo" value="<?php echo htmlspecialchars($producto["codigo"]); ?>" required><br><br>

    <label>Código de barras:</label><br>
    <input type="text" name="codigo_barras" value="<?php echo htmlspecialchars($producto["codigo_barras"]); ?>"><br><br>

    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($producto["nombre"]); ?>" required><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion"><?php echo htmlspecialchars($producto["descripcion"]); ?></textarea><br><br>

    <label>Categoría:</label><br>
    <input type="text" name="categoria" value="<?php echo htmlspecialchars($producto["categoria"]); ?>"><br><br>

    <label>Unidad de medida:</label><br>
    <input type="text" name="unidad_medida" value="<?php echo htmlspecialchars($producto["unidad_medida"]); ?>"><br><br>

    <label>¿Lleva IVA?</label><br>
    <select name="lleva_iva">
        <option value="1" <?php echo $producto["lleva_iva"] == 1 ? "selected" : ""; ?>>Sí</option>
        <option value="0" <?php echo $producto["lleva_iva"] == 0 ? "selected" : ""; ?>>No</option>
    </select><br><br>

    <label>Precio compra:</label><br>
    <input type="number" step="0.01" name="precio_compra" value="<?php echo $producto["precio_compra"]; ?>" required><br><br>

    <label>Precio venta:</label><br>
    <input type="number" step="0.01" name="precio_venta" value="<?php echo $producto["precio_venta"]; ?>" required><br><br>

    <label>Stock mínimo:</label><br>
    <input type="number" name="stock_minimo" value="<?php echo $producto["stock_minimo"]; ?>" required><br><br>

    <p><strong>Stock actual:</strong> <?php echo $producto["stock_actual"]; ?></p>
    <p><small>El stock actual no se edita aquí. Se modifica por compras, ventas, devoluciones o ajustes.</small></p>

    <button type="submit">Guardar cambios</button>
</form>
<?php require_once "includes/footer.php"; ?>