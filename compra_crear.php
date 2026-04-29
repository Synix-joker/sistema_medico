<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$proveedores = $conn->query("SELECT id, nombre_comercial FROM proveedores WHERE estado = 1 ORDER BY nombre_comercial");
$productos = $conn->query("SELECT id, nombre, precio_compra FROM productos WHERE estado = 1 ORDER BY nombre");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $proveedor_id = $_POST["proveedor_id"];
    $producto_id = $_POST["producto_id"];
    $cantidad = $_POST["cantidad"];
    $costo_unitario = $_POST["costo_unitario"];

    $subtotal = $cantidad * $costo_unitario;
    $descuento = 0;
    $total = $subtotal;

    $folio = "COMP-" . time();
    $usuario_id = $_SESSION["usuario_id"];
    $fecha = date("Y-m-d");

    $sql = "INSERT INTO compras (
        folio, proveedor_id, usuario_id, fecha_compra,
        subtotal, descuento, total, observaciones, estado
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'registrada')";

    $observaciones = "Compra registrada desde sistema";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "siisddds",
        $folio,
        $proveedor_id,
        $usuario_id,
        $fecha,
        $subtotal,
        $descuento,
        $total,
        $observaciones
    );
    $stmt->execute();

    $compra_id = $conn->insert_id;

    $sql = "INSERT INTO detalle_compras (
        compra_id, producto_id, cantidad, costo_unitario, subtotal
    ) VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "iiidd",
        $compra_id,
        $producto_id,
        $cantidad,
        $costo_unitario,
        $subtotal
    );
    $stmt->execute();

    header("Location: compras.php");
    exit;
}
?>

<h1>Nueva compra</h1>

<a href="compras.php">Volver a compras</a>
<br><br>

<form method="POST">
    <label>Proveedor:</label><br>
    <select name="proveedor_id" required>
        <option value="">Selecciona proveedor</option>
        <?php while ($proveedor = $proveedores->fetch_assoc()): ?>
            <option value="<?php echo $proveedor["id"]; ?>">
                <?php echo htmlspecialchars($proveedor["nombre_comercial"]); ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Producto:</label><br>
    <select name="producto_id" required>
        <option value="">Selecciona producto</option>
        <?php while ($producto = $productos->fetch_assoc()): ?>
            <option value="<?php echo $producto["id"]; ?>">
                <?php echo htmlspecialchars($producto["nombre"]); ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Cantidad:</label><br>
    <input type="number" name="cantidad" min="1" required><br><br>

    <label>Costo unitario:</label><br>
    <input type="number" step="0.01" name="costo_unitario" min="0.01" required><br><br>

    <button type="submit">Guardar compra</button>
</form>
<?php require_once "includes/footer.php"; ?>