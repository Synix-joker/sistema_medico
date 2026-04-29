<?php
require_once "includes/auth.php";
require_once "config/database.php";
require_once "includes/header.php";
?>

<h1>Conteo de inventario</h1>

<a href="inventario_conteos_historial.php">Ver historial de conteos</a>
<br><br>

<input type="text" id="codigo_barras" placeholder="Escanea o escribe código">
<button type="button" onclick="buscarProducto()">Buscar</button>
<button type="button" onclick="iniciarCamara()">Escanear con cámara</button>

<div id="reader" style="width:300px; margin-top:15px;"></div>

<br>

<div id="producto_info"></div>

<br>

<label>Cantidad física:</label>
<input type="number" id="cantidad_fisica">

<button type="button" onclick="guardarConteo()">Guardar conteo</button>

<p id="mensaje"></p>

<script src="https://unpkg.com/html5-qrcode"></script>

<script>
let productoActual = null;
let lectorCamara = null;

async function buscarProducto() {
    const codigo = document.getElementById("codigo_barras").value.trim();

    if (!codigo) {
        document.getElementById("mensaje").innerText = "Escanea o escribe un código.";
        return;
    }

    const res = await fetch(`buscar_producto_barras.php?codigo_barras=${encodeURIComponent(codigo)}`);
    const data = await res.json();

    if (!data.success) {
        document.getElementById("mensaje").innerText = "Producto no encontrado";
        return;
    }

    if (productoActual && productoActual.id == data.producto.id) {
        const inputCantidad = document.getElementById("cantidad_fisica");
        let cantidadActual = parseInt(inputCantidad.value || 0);
        inputCantidad.value = cantidadActual + 1;

        document.getElementById("mensaje").innerText = "Producto repetido, conteo aumentado";
        document.getElementById("codigo_barras").value = "";
        document.getElementById("codigo_barras").focus();
        return;
    }

    productoActual = data.producto;

    document.getElementById("producto_info").innerHTML = `
        <strong>${productoActual.nombre}</strong><br>
        Código barras: ${productoActual.codigo_barras}<br>
        Stock sistema: ${productoActual.stock_actual}
    `;

    document.getElementById("cantidad_fisica").value = 1;
    document.getElementById("codigo_barras").value = "";
    document.getElementById("codigo_barras").focus();
    document.getElementById("mensaje").innerText = "Producto agregado al conteo";
}

async function guardarConteo() {
    if (!productoActual) {
        alert("Primero busca un producto");
        return;
    }

    const cantidad = document.getElementById("cantidad_fisica").value;

    if (cantidad === "" || cantidad < 0) {
        alert("Captura una cantidad física válida");
        return;
    }

    const res = await fetch("guardar_conteo.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            producto_id: productoActual.id,
            codigo_barras: productoActual.codigo_barras,
            nombre: productoActual.nombre,
            cantidad_sistema: productoActual.stock_actual,
            cantidad_fisica: cantidad
        })
    });

    const data = await res.json();

    document.getElementById("mensaje").innerHTML = data.message;

    if (data.success && data.conteo_id) {
        document.getElementById("mensaje").innerHTML += `
            <br><br>
            <button type="button" onclick="aplicarAjuste(${data.conteo_id})">
                Aplicar ajuste al inventario
            </button>
        `;
    }
}

async function aplicarAjuste(conteoId) {
    if (!confirm("¿Seguro que deseas ajustar el inventario con este conteo?")) {
        return;
    }

    const res = await fetch("aplicar_ajuste_conteo.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            conteo_id: conteoId
        })
    });

    const data = await res.json();

    document.getElementById("mensaje").innerText = data.message;

    if (data.success) {
        productoActual = null;
        document.getElementById("codigo_barras").value = "";
        document.getElementById("cantidad_fisica").value = "";
        document.getElementById("producto_info").innerHTML = "";
        document.getElementById("codigo_barras").focus();
    }
}

function iniciarCamara() {
    const readerDiv = document.getElementById("reader");

    if (lectorCamara) {
        lectorCamara.stop().then(() => {
            lectorCamara.clear();
            lectorCamara = null;
            readerDiv.innerHTML = "";
        });
        return;
    }

    lectorCamara = new Html5Qrcode("reader");

    lectorCamara.start(
        { facingMode: "environment" },
        {
            fps: 10,
            qrbox: 250
        },
        (codigo) => {
            document.getElementById("codigo_barras").value = codigo;
            buscarProducto();

            lectorCamara.stop().then(() => {
                lectorCamara.clear();
                lectorCamara = null;
                readerDiv.innerHTML = "";
            });
        },
        () => {}
    ).catch(() => {
        document.getElementById("mensaje").innerText = "No se pudo abrir la cámara. Revisa permisos o usa Chrome.";
    });
}

document.getElementById("codigo_barras").addEventListener("keydown", function(e) {
    if (e.key === "Enter") {
        e.preventDefault();
        buscarProducto();
    }
});
</script>

<?php require_once "includes/footer.php"; ?>