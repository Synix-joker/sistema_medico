<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$clientes = $conn->query("SELECT id, nombre_completo, razon_social, telefono FROM clientes WHERE estado = 1 ORDER BY id DESC");
$productos = $conn->query("SELECT id, nombre, precio_venta, stock_actual FROM productos WHERE estado = 1 ORDER BY nombre");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente_id = $_POST["cliente_id"];
    $producto_id = $_POST["producto_id"];
    $cantidad = $_POST["cantidad"];
    $precio_unitario = $_POST["precio_unitario"];
    $forma_pago = $_POST["forma_pago"];
    $vigencia_hasta = $_POST["vigencia_hasta"];

    $subtotal = $cantidad * $precio_unitario;
    $descuento = 0;
    $total = $subtotal;

    $folio = "COT-" . time();
    $usuario_id = $_SESSION["usuario_id"];
    $fecha = date("Y-m-d");

    $sql_cliente = "SELECT nombre_completo, razon_social, telefono FROM clientes WHERE id = ?";
    $stmt_cliente = $conn->prepare($sql_cliente);
    $stmt_cliente->bind_param("i", $cliente_id);
    $stmt_cliente->execute();
    $cliente_data = $stmt_cliente->get_result()->fetch_assoc();

    $cliente_nombre = $cliente_data["razon_social"] ?: $cliente_data["nombre_completo"];
    $cliente_telefono = $cliente_data["telefono"];

    $sql = "INSERT INTO cotizaciones (
        folio, cliente_id, usuario_id, fecha_cotizacion, vigencia_hasta,
        forma_pago, cliente_nombre_snapshot, cliente_telefono_snapshot,
        subtotal, descuento, total, observaciones, estado, venta_id
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pendiente', NULL)";

    $observaciones = "Cotización registrada desde sistema";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "siisssssddds",
        $folio,
        $cliente_id,
        $usuario_id,
        $fecha,
        $vigencia_hasta,
        $forma_pago,
        $cliente_nombre,
        $cliente_telefono,
        $subtotal,
        $descuento,
        $total,
        $observaciones
    );
    $stmt->execute();

    $cotizacion_id = $conn->insert_id;

    $sql = "INSERT INTO detalle_cotizaciones (
        cotizacion_id, producto_id, cantidad, precio_unitario, subtotal
    ) VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "iiidd",
        $cotizacion_id,
        $producto_id,
        $cantidad,
        $precio_unitario,
        $subtotal
    );
    $stmt->execute();

    header("Location: cotizaciones.php");
    exit;
}
?>

<h1>Nueva cotización</h1>

<a href="cotizaciones.php">Volver a cotizaciones</a>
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

    <label>Vigencia hasta:</label><br>
    <input type="date" name="vigencia_hasta"><br><br>

    <label>Forma de pago:</label><br>
    <select name="forma_pago" required>
        <option value="contado">Contado</option>
        <option value="credito">Crédito</option>
    </select><br><br>

    <label>Producto:</label><br>
    <select name="producto_id" required>
        <option value="">Selecciona producto</option>
        <?php while ($producto = $productos->fetch_assoc()): ?>
            <option value="<?php echo $producto["id"]; ?>">
                <?php echo htmlspecialchars($producto["nombre"]); ?>
                - Precio: <?php echo $producto["precio_venta"]; ?>
                - Stock: <?php echo $producto["stock_actual"]; ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Cantidad:</label><br>
    <input type="number" name="cantidad" min="1" required><br><br>

    <label>Precio unitario:</label><br>
    <input type="number" step="0.01" name="precio_unitario" min="0.01" required><br><br>

    <button type="submit">Guardar cotización</button>
</form>
<?php require_once "includes/footer.php"; ?>