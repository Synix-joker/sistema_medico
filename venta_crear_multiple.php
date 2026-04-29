<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";

$clientes = $conn->query("SELECT id, nombre_completo, razon_social, telefono FROM clientes WHERE estado = 1 ORDER BY id DESC");
$productos = $conn->query("SELECT id, codigo, nombre, precio_venta, stock_actual, lleva_iva FROM productos WHERE estado = 1 ORDER BY nombre");
?>

<h1>Nueva venta múltiple</h1>

<a href="ventas.php">Volver a ventas</a>

<br><br>

<h2>Escanear código de barras</h2>

<input type="text" id="codigo_barras_input" placeholder="Escanea o escribe código de barras">
<button type="button" id="buscar_barras_btn">Buscar producto</button>

<p id="mensaje_barras"></p>

<hr>

<?php if (isset($_SESSION["error"])): ?>
    <div style="background:red; color:white; padding:10px; margin-bottom:10px;">
        <?php 
            echo $_SESSION["error"]; 
            unset($_SESSION["error"]);
        ?>
    </div>
<?php endif; ?>

<form method="POST" action="venta_guardar_multiple.php">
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

    <label>Forma de pago:</label><br>
    <select name="forma_pago" required>
        <option value="contado">Contado</option>
        <option value="credito">Crédito</option>
    </select>

    <hr>

    <h2>Productos</h2>

    <?php for ($i = 0; $i < 5; $i++): ?>
        <div class="producto-bloque" style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <label>Producto <?php echo $i + 1; ?>:</label><br>
            <select class="producto-select" name="productos[<?php echo $i; ?>][producto_id]">
                <option value="">Selecciona producto</option>
                <?php
                $productos->data_seek(0);
                while ($producto = $productos->fetch_assoc()):
                    $iva_texto = $producto["lleva_iva"] == 1 ? "IVA" : "Sin IVA";
                ?>
                    <option value="<?php echo $producto["id"]; ?>">
                        <?php echo htmlspecialchars($producto["codigo"] . " - " . $producto["nombre"]); ?>
                        | Precio sin IVA: <?php echo $producto["precio_venta"]; ?>
                        | Stock: <?php echo $producto["stock_actual"]; ?>
                        | <?php echo $iva_texto; ?>
                    </option>
                <?php endwhile; ?>
            </select><br><br>

            <label>Cantidad:</label><br>
            <input class="cantidad-input" type="number" name="productos[<?php echo $i; ?>][cantidad]" min="1"><br><br>

            <label>Precio unitario sin IVA:</label><br>
            <input class="precio-input" type="number" step="0.01" name="productos[<?php echo $i; ?>][precio_unitario]" min="0.01"><br>
	    <small class="precio-mensaje"></small>
        </div>
    <?php endfor; ?>

    <button type="submit">Guardar venta múltiple</button>
</form>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const bloques = document.querySelectorAll(".producto-bloque");

    bloques.forEach(function (bloque) {
        const selectProducto = bloque.querySelector(".producto-select");
        const inputCantidad = bloque.querySelector(".cantidad-input");
        const inputPrecio = bloque.querySelector(".precio-input");
        const mensajePrecio = bloque.querySelector(".precio-mensaje");

        async function actualizarPrecio() {
            const productoId = selectProducto.value;
            const cantidad = inputCantidad.value;

            if (!productoId || !cantidad || cantidad <= 0) {
                return;
            }

            try {
                const response = await fetch(`obtener_precio_volumen.php?producto_id=${productoId}&cantidad=${cantidad}`);
                const data = await response.json();

                if (data.success) {
                    inputPrecio.value = parseFloat(data.precio).toFixed(2);

                    if (data.origen === "volumen") {
                        mensajePrecio.innerHTML = "Precio por volumen aplicado";
                        mensajePrecio.style.color = "green";
                    } else {
                        mensajePrecio.innerHTML = "Precio normal aplicado";
                        mensajePrecio.style.color = "gray";
                    }
                }
            } catch (error) {
                console.error("Error obteniendo precio:", error);
            }
        }

        selectProducto.addEventListener("change", actualizarPrecio);
        inputCantidad.addEventListener("input", actualizarPrecio);
    });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const inputCodigo = document.getElementById("codigo_barras_input");
    const btnBuscar = document.getElementById("buscar_barras_btn");
    const mensaje = document.getElementById("mensaje_barras");

    async function buscarPorCodigo() {
        const codigo = inputCodigo.value.trim();

        if (!codigo) {
            mensaje.innerHTML = "Escribe o escanea un código.";
            mensaje.style.color = "red";
            return;
        }

        try {
            const response = await fetch(`buscar_producto_barras.php?codigo_barras=${encodeURIComponent(codigo)}`);
            const data = await response.json();

            if (!data.success) {
                mensaje.innerHTML = data.message;
                mensaje.style.color = "red";
                return;
            }

            const producto = data.producto;
            const bloques = document.querySelectorAll(".producto-bloque");

            let agregado = false;

            bloques.forEach(function (bloque) {
                if (agregado) return;

                const selectProducto = bloque.querySelector(".producto-select");
                const inputCantidad = bloque.querySelector(".cantidad-input");
                const inputPrecio = bloque.querySelector(".precio-input");
                const mensajePrecio = bloque.querySelector(".precio-mensaje");

                if (selectProducto.value == producto.id) {
    let cantidadActual = parseInt(inputCantidad.value || 0);
    inputCantidad.value = cantidadActual + 1;

    selectProducto.dispatchEvent(new Event("change"));
    inputCantidad.dispatchEvent(new Event("input"));

    mensajePrecio.innerHTML = "Producto repetido, cantidad aumentada";
    mensajePrecio.style.color = "green";
    agregado = true;
    return;
}

if (!selectProducto.value) {
    selectProducto.value = producto.id;
    inputCantidad.value = 1;

    selectProducto.dispatchEvent(new Event("change"));
    inputCantidad.dispatchEvent(new Event("input"));

    mensajePrecio.innerHTML = "Producto agregado por código de barras";
    mensajePrecio.style.color = "green";
    agregado = true;
}
            });

            if (agregado) {
                mensaje.innerHTML = "Producto encontrado: " + producto.nombre;
                mensaje.style.color = "green";
                inputCodigo.value = "";
                inputCodigo.focus();
            } else {
                mensaje.innerHTML = "No hay espacios disponibles para agregar producto.";
                mensaje.style.color = "red";
            }

        } catch (error) {
            mensaje.innerHTML = "Error buscando producto.";
            mensaje.style.color = "red";
            console.error(error);
        }
    }

    btnBuscar.addEventListener("click", buscarPorCodigo);

    inputCodigo.addEventListener("keydown", function (e) {
        if (e.key === "Enter") {
            e.preventDefault();
            buscarPorCodigo();
        }
    });

    inputCodigo.focus();
});
</script>

<?php require_once "includes/footer.php"; ?>