<?php
include("includes/conexion.php");

// Inicializa la sesión
session_start();

// Asegúrate de que $_SESSION['carrito'] esté definido
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

// Inicializa el total del carrito
$totalAmount = 0;
foreach ($_SESSION['carrito'] as $producto) {
    $totalAmount += $producto['precio'] * $producto['cantidad'];
}

// Consulta para obtener categorías
$sqlCategorias = "SELECT id, nombre FROM categorias";
$resultadoCategorias = mysqli_query($enlace, $sqlCategorias);
if ($resultadoCategorias) {
    $categorias = mysqli_fetch_all($resultadoCategorias, MYSQLI_ASSOC);
} else {
    die('Error al recuperar las categorías: ' . mysqli_error($enlace));
}

// Consulta para obtener productos en promoción (precio < 1.5)
$sqlProductos = "
    SELECT p.id, p.nombre, p.descripcion, p.precio, i.url_imagen
    FROM productos p
    LEFT JOIN imagenes_productos i ON p.id = i.id_producto
    WHERE p.precio < 1.5
";
$resultadoProductos = mysqli_query($enlace, $sqlProductos);
if ($resultadoProductos) {
    $productos = mysqli_fetch_all($resultadoProductos, MYSQLI_ASSOC);
} else {
    die('Error al recuperar los productos en promoción: ' . mysqli_error($enlace));
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">

<?php include("includes/head.php"); ?>

<head>
    <meta charset="UTF-8">
    <title>Promociones</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</head>

<body>
<?php include("includes/header.php"); ?>

<main class="main-content">
    <section class="promotions container py-5">
        <h2 class="text-center mb-4">Productos en Promoción</h2>

        <div class="row">
            <?php if ($productos): ?>
                <?php foreach ($productos as $producto): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card product-card">
                            <a href="detalle_producto.php?id=<?php echo htmlspecialchars($producto['id']); ?>">
                                <img src="imagenes/<?php echo htmlspecialchars($producto['url_imagen']); ?>" class="card-img-top product-img" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                            </a>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                                <p class="card-text"><strong><?php echo htmlspecialchars($producto['precio']); ?> USD</strong></p>
                                <form class="agregar-al-carrito-form" data-producto-id="<?php echo htmlspecialchars($producto['id']); ?>">
                                    <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($producto['id']); ?>">
                                    <input type="hidden" name="nombre_producto" value="<?php echo htmlspecialchars($producto['nombre']); ?>">
                                    <input type="hidden" name="precio_producto" value="<?php echo htmlspecialchars($producto['precio']); ?>">
                                    <div class="input-group mb-3">
                                        <label for="cantidad-<?php echo htmlspecialchars($producto['id']); ?>" class="form-label me-2">Cantidad:</label>
                                        <input type="number" id="cantidad-<?php echo htmlspecialchars($producto['id']); ?>" name="cantidad" class="form-control" value="1" min="1">
                                    </div>
                                    <button type="submit" class="btn btn-success btn-add-to-cart">
                                        <svg class="cart-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 12 12" fill="currentColor"><path d="M10 21c0 1.104 0.896 2 2 2s2-0.896 2-2-0.896-2-2-2-2 0.896-2 2zm5 0c0 1.104 0.896 2 2 2s2-0.896 2-2-0.896-2-2-2-2 0.896-2 2zm-2.204-4h-7.602c-0.181 0-0.35-0.065-0.483-0.179-0.132-0.113-0.206-0.266-0.213-0.438l-0.796-10.25h-0.001c-0.057-0.711 0.328-1.286 0.99-1.286h12.136c0.662 0 1.047 0.575 0.99 1.286l-0.774 9.906c0.045 0.365-0.084 0.731-0.303 1.034-0.219 0.303-0.539 0.473-0.906 0.473zm-2.073-2h-5.791l0.665-8.333h4.796l-0.67 8.333zm2.842-10h-11.08l0.647 8.083h10.897l-0.637-8.083zm2.203 4c-0.017 0.175-0.081 0.342-0.189 0.475s-0.268 0.2-0.437 0.2h-10.151c-0.233 0-0.458-0.09-0.635-0.243-0.166-0.141-0.254-0.323-0.257-0.51 0-0.176 0.085-0.351 0.227-0.486s0.308-0.199 0.482-0.199h10.158c0.185 0 0.365 0.058 0.514 0.166s0.223 0.248 0.247 0.411zm-11.665-2h0.932l-0.656-8.167h-0.852l-0.707 8.167zm0.987 2c-0.045 0.365 0.084 0.731 0.303 1.034 0.219 0.303 0.539 0.473 0.906 0.473h7.6c0.16 0 0.315-0.066 0.43-0.174 0.115-0.11 0.175-0.258 0.174-0.413 0-0.151-0.058-0.306-0.16-0.437-0.103-0.13-0.267-0.213-0.438-0.213h-7.591c-0.191 0-0.381 0.073-0.522 0.202-0.141 0.129-0.225 0.304-0.212 0.485z"/></svg>
                                        Agregar al Carrito
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay productos en promoción en este momento.</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include("includes/footer.php"); ?>

<script>
$(document).ready(function() {
    // Maneja el formulario de agregar al carrito
    $('.agregar-al-carrito-form').on('submit', function(event) {
        event.preventDefault(); // Evita que el formulario se envíe de forma tradicional

        var $form = $(this);
        var formData = $form.serialize(); // Serializa los datos del formulario

        $.ajax({
            type: 'POST',
            url: 'agregar_al_carrito.php', // URL a la que se enviará la solicitud
            data: formData, // Los datos del formulario
            success: function(response) {
                // Actualiza el carrito en el modal
                $.get('carrito_modal.php', function(data) {
                    $('#carritoModal .modal-body').html(data);
                    // Actualiza el badge del carrito en el header
                    $.get('actualizar_carrito.php', function(data) {
                        $('#img-carrito').html(data);
                    });
                });
            },
            error: function() {
                console.log('Error al agregar el producto al carrito. Inténtalo de nuevo.');
            }
        });
    });
});
</script>
</body>
</html>

<style>
    .cart-icon {
    width: 1.4rem; /* Tamaño del icono */
    height: auto; /* Mantener la proporción de la imagen */
}

    .product-img {
    width: 100%;
    height: 200px; /* Fija la altura deseada */
    object-fit: cover; /* Ajusta la imagen dentro del contenedor manteniendo las proporciones */
    transition: all 0.3s ease; /* Transición suave para el efecto de contraste */
}

.product-img:hover {
    filter: contrast(1.2); /* Aumenta el contraste al pasar el mouse */
}

.card-body {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.product-card {
    border: 1px solid #ddd; /* Borde gris claro */
    border-radius: 0.5rem; /* Bordes redondeados */
    overflow: hidden; /* Asegura que las esquinas redondeadas se apliquen a las imágenes */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Sombra sutil */
    transition: transform 0.3s ease; /* Transición suave para el efecto hover */
}

.product-card:hover {
    transform: translateY(-5px); /* Eleva la tarjeta ligeramente al pasar el mouse */
}

.card-title {
    font-size: 1.2rem;
    color: #6a1b9a; /* Color morado para el título */
}

.card-text {
    color: #333; /* Texto oscuro */
}

.btn-success {
    background-color: #28a745; /* Verde de éxito */
    border-color: #28a745; /* Borde verde de éxito */
}

.btn-success:hover {
    background-color: #218838; /* Verde oscuro en hover */
    border-color: #1e7e34; /* Verde más oscuro en hover */
}

.btn-primary {
    background-color: #007bff; /* Azul de botón primario */
    border-color: #007bff; /* Borde azul de botón primario */
}

.btn-primary:hover {
    background-color: #0056b3; /* Azul oscuro en hover */
    border-color: #00409a; /* Azul más oscuro en hover */
}

</style>
