<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$clientes = $conn->query("SELECT id, nombre_completo, razon_social, telefono FROM clientes WHERE estado = 1 ORDER BY id DESC");
$productos = $conn->query("SELECT id, codigo, nombre, precio_venta, stock_actual FROM productos WHERE estado = 1 ORDER BY nombre");
?>

<h1>Nueva cotización múltiple</h1>

<a href="cotizaciones.php">Volver a cotizaciones</a>

<br><br>

<form method="POST" action="cotizacion_guardar_multiple.php">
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
    </select>

    <hr>

    <h2>Productos</h2>

    <?php for ($i = 0; $i < 5; $i++): ?>
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <label>Producto <?php echo $i + 1; ?>:</label><br>
            <select name="productos[<?php echo $i; ?>][producto_id]">
                <option value="">Selecciona producto</option>
                <?php
                $productos->data_seek(0);
                while ($producto = $productos->fetch_assoc()):
                ?>
                    <option value="<?php echo $producto["id"]; ?>">
                        <?php echo htmlspecialchars($producto["codigo"] . " - " . $producto["nombre"]); ?>
                        | Precio: <?php echo $producto["precio_venta"]; ?>
                        | Stock: <?php echo $producto["stock_actual"]; ?>
                    </option>
                <?php endwhile; ?>
            </select><br><br>

            <label>Cantidad:</label><br>
            <input type="number" name="productos[<?php echo $i; ?>][cantidad]" min="1"><br><br>

            <label>Precio unitario:</label><br>
            <input type="number" step="0.01" name="productos[<?php echo $i; ?>][precio_unitario]" min="0.01"><br>
        </div>
    <?php endfor; ?>

    <button type="submit">Guardar cotización múltiple</button>
</form>

<?php require_once "includes/footer.php"; ?>