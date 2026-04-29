<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$proveedores = $conn->query("SELECT id, nombre_comercial FROM proveedores WHERE estado = 1 ORDER BY nombre_comercial");
$productos = $conn->query("SELECT id, codigo, nombre, precio_compra, stock_actual FROM productos WHERE estado = 1 ORDER BY nombre");
?>

<h1>Nueva compra múltiple</h1>

<a href="compras.php">Volver a compras</a>

<br><br>

<form method="POST" action="compra_guardar_multiple.php">
    <label>Proveedor:</label><br>
    <select name="proveedor_id" required>
        <option value="">Selecciona proveedor</option>
        <?php while ($proveedor = $proveedores->fetch_assoc()): ?>
            <option value="<?php echo $proveedor["id"]; ?>">
                <?php echo htmlspecialchars($proveedor["nombre_comercial"]); ?>
            </option>
        <?php endwhile; ?>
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
                        | Costo: <?php echo $producto["precio_compra"]; ?>
                        | Stock: <?php echo $producto["stock_actual"]; ?>
                    </option>
                <?php endwhile; ?>
            </select><br><br>

            <label>Cantidad:</label><br>
            <input type="number" name="productos[<?php echo $i; ?>][cantidad]" min="1"><br><br>

            <label>Costo unitario:</label><br>
            <input type="number" step="0.01" name="productos[<?php echo $i; ?>][costo_unitario]" min="0.01"><br>
        </div>
    <?php endfor; ?>

    <button type="submit">Guardar compra múltiple</button>
</form>

<?php require_once "includes/footer.php"; ?>