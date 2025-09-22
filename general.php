<!DOCTYPE html>
<html lang="es">

<?php
include("includes/head.php");
?>

<body>

<?php
include("includes/header.php");
?>


<?php
include("includes/aside.php");
?>


<section id="accesorios" class="section">
        <div class="container">
            <h2>Accesorios</h2>
            <div class="products">
                <div class="product">
                    <a href="detalle_producto.php?id=1">
                        <img src="img/gorra.jpg" alt="Accesorio 1">
                        <h3>Nombre Accesorio 1</h3>
                    </a>
                </div>
                <div class="product">
                    <a href="detalle_producto.php?id=2">
                        <img src="img/gorra.webp" alt="Accesorio 2">
                        <h3>Nombre Accesorio 2</h3>
                    </a>
                </div>
                <!-- Agregar más productos según sea necesario -->
            </div>
        </div>
    </section>

    <section id="ropa" class="section">
        <div class="container">
            <h2>Ropa</h2>
            <div class="products">
                <div class="product">
                    <a href="detalle_producto.php?id=3">
                        <img src="img/ropa1.jpg" alt="Ropa 1">
                        <h3>Nombre Ropa 1</h3>
                    </a>
                </div>
                <div class="product">
                    <a href="detalle_producto.php?id=4">
                        <img src="img/ropa2.jpg" alt="Ropa 2">
                        <h3>Nombre Ropa 2</h3>
                    </a>
                </div>
                <!-- Agregar más productos según sea necesario -->
            </div>
        </div>
    </section>

    <section id="electronica" class="section">
        <div class="container">
            <h2>Electrónica</h2>
            <div class="products">
                <div class="product">
                    <a href="detalle_producto.php?id=5">
                        <img src="img/electronica1.jpg" alt="Electrónica 1">
                        <h3>Nombre Electrónica 1</h3>
                    </a>
                </div>
                <div class="product">
                    <a href="detalle_producto.php?id=6">
                        <img src="img/electronica2.jpg" alt="Electrónica 2">
                        <h3>Nombre Electrónica 2</h3>
                    </a>
                </div>
                <!-- Agregar más productos según sea necesario -->
            </div>
        </div>
    </section>

    <section id="juguetes" class="section">
        <div class="container">
            <h2>Juguetes</h2>
            <div class="products">
                <div class="product">
                    <a href="detalle_producto.php?id=7">
                        <img src="img/juguete1.jpg" alt="Juguete 1">
                        <h3>Nombre Juguete 1</h3>
                    </a>
                </div>
                <div class="product">
                    <a href="detalle_producto.php?id=8">
                        <img src="img/juguete2.jpg" alt="Juguete 2">
                        <h3>Nombre Juguete 2</h3>
                    </a>
                </div>
                <!-- Agregar más productos según sea necesario -->
            </div>
        </div>
    </section>



    <div class="container">
        <h1>Contenedor con Secciones</h1>

        <section class="section">
            <h2>Sección 1</h2>
            <p>Contenido de la sección 1.</p>
        </section>

        <section class="section">
            <h2>Sección 2</h2>
            <p>Contenido de la sección 2.</p>
        </section>
    </div>

    <div class="container">
        <h1>Contenedor con Cuadrícula de Productos</h1>

        <div class="product-grid">
            <div class="product">
                <img src="img/producto1.jpg" alt="Producto 1">
                <h3>Producto 1</h3>
                <p>Descripción del producto 1.</p>
            </div>
            <div class="product">
                <img src="img/producto2.jpg" alt="Producto 2">
                <h3>Producto 2</h3>
                <p>Descripción del producto 2.</p>
            </div>
            <!-- Agregar más productos según sea necesario -->
        </div>
    </div>



    <<div class="container">
    <h1>Selector de Colores</h1>

    <div class="color-picker">
    <div class="color-option" style="background-color: #ff8080" onclick="selectColor('#ff8080')"></div>
    <div class="color-option" style="background-color: #80ff80" onclick="selectColor('#80ff80')"></div>
    <div class="color-option" style="background-color: #8080ff" onclick="selectColor('#8080ff')"></div>
    <div class="color-option" style="background-color: #ffff80" onclick="selectColor('#ffff80')"></div>
    <div class="color-option" style="background-color: #ff80ff" onclick="selectColor('#ff80ff')"></div>
    <div class="color-option" style="background-color: #80ffff" onclick="selectColor('#80ffff')"></div>
</div>

  
    <div class="selected-color" id="selectedColor">Selecciona un color</div>
</div>

<script>
    // Array de colores disponibles
    const colores = ['#ff0000', '#00ff00', '#0000ff', '#ffff00', '#ff00ff', '#00ffff'];
    let index = 0;

    // Función para cambiar el color automáticamente cada 2 segundos
    function cambiarColorAutomatico() {
        document.getElementById('selectedColor').innerText = 'Color seleccionado: ' + colores[index];
        document.body.style.backgroundColor = colores[index];
        index = (index + 1) % colores.length; // Avanza al siguiente color circularmente
    }

    // Iniciar el cambio automático de color cada 2 segundos
    setInterval(cambiarColorAutomatico, 1000);
    
    // Función para seleccionar un color haciendo clic
    function selectColor(color) {
        document.getElementById('selectedColor').innerText = 'Color seleccionado: ' + color;
        document.body.style.backgroundColor = color;
    }
</script>




<?php
include("includes/footer.php");
?>

</body>

</html>
