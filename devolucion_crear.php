<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$clientes = $conn->query("SELECT id, nombre_completo, razon_social FROM clientes WHERE estado = 1 ORDER BY id DESC");
$productos = $conn->query("SELECT id, nombre, precio_venta, stock_actual FROM productos WHERE estado = 1 ORDER BY nombre");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente_id = $_POST["cliente_id"];
    $producto_id = $_POST["producto_id"];
    $cantidad = $_POST["cantidad"];
    $precio_unitario = $_POST["precio_unitario"];
    $motivo = $_POST["motivo"];

    $subtotal = $cantidad * $precio_unitario;
    $folio = "DEV-" . time();
    $usuario_id = $_SESSION["usuario_id"];
    $fecha = date("Y-m-d");

    $sql = "INSERT INTO devoluciones (
        folio, tipo_devolucion, cliente_id, proveedor_id, usuario_id,
        venta_id, compra_id, fecha_devolucion, subtotal,
        observaciones, motivo_general, estado
    ) VALUES (?, 'devolucion_cliente', ?, NULL, ?, NULL, NULL, ?, ?, ?, ?, 'registrada')";

    $observaciones = "Devolución de cliente registrada desde sistema";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "siisdss",
        $folio,
        $cliente_id,
        $usuario_id,
        $fecha,
        $subtotal,
        $observaciones,
        $motivo
    );
    $stmt->execute();

    $devolucion_id = $conn->insert_id;

    $sql = "INSERT INTO detalle_devoluciones (
        devolucion_id, producto_id, cantidad, precio_unitario, subtotal, motivo_detalle
    ) VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "iiidds",
        $devolucion_id,
        $producto_id,
        $cantidad,
        $precio_unitario,
        $subtotal,
        $motivo
    );
    $stmt->execute();

    // Actualizar stock manualmente por ahora: devolución de cliente sube inventario
    $sql = "SELECT stock_actual FROM productos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $producto_id);
    $stmt->execute();
    $producto = $stmt->get_result()->fetch_assoc();

    $stock_antes = $producto["stock_actual"];
    $stock_despues = $stock_antes + $cantidad;

    $sql = "UPDATE productos SET stock_actual = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $stock_despues, $producto_id);
    $stmt->execute();

    $sql = "INSERT INTO movimientos_inventario (
        producto_id, tipo_movimiento, referencia_id, referencia_tabla,
        cantidad, stock_antes, stock_despues, motivo, usuario_id, fecha_movimiento
    ) VALUES (?, 'entrada_devolucion_cliente', ?, 'devoluciones', ?, ?, ?, ?, ?, NOW())";

    $motivo_mov = "Devolución de cliente folio " . $folio;

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "iiiiisi",
        $producto_id,
        $devolucion_id,
        $cantidad,
        $stock_antes,
        $stock_despues,
        $motivo_mov,
        $usuario_id
    );
    $stmt->execute();

    header("Location: devoluciones.php");
    exit;
}
?>

<h1>Nueva devolución de cliente</h1>

<a href="devoluciones.php">Volver a devoluciones</a>
<br><br>

<form method="POST">
    <label>Cliente:</label><br>
    <select name="cliente_id" required>
        <option value="">Selecciona cliente</option>
        <?php while ($cliente = $clientes->fetch_assoc()): ?>
            <?php $nombre_cliente = $cliente["razon_social"] ?: $cliente["nombre_completo"]; ?>
            <option value="<?php echo $cliente["id"]; ?>">
                <?php echo htmlspecialchars($nombre_cliente); ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Producto:</label><br>
    <select name="producto_id" required>
        <option value="">Selecciona producto</option>
        <?php while ($producto = $productos->fetch_assoc()): ?>
            <option value="<?php echo $producto["id"]; ?>">
                <?php echo htmlspecialchars($producto["nombre"]); ?>
                - Stock: <?php echo $producto["stock_actual"]; ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Cantidad:</label><br>
    <input type="number" name="cantidad" min="1" required><br><br>

    <label>Precio unitario:</label><br>
    <input type="number" step="0.01" name="precio_unitario" min="0.01" required><br><br>

    <label>Motivo:</label><br>
    <input type="text" name="motivo" placeholder="defectuoso, garantía, cancelación..." required><br><br>

    <button type="submit">Guardar devolución</button>
</form>
<?php require_once "includes/footer.php"; ?>