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

$categoriaSeleccionada = isset($_GET['categoria']) ? $_GET['categoria'] : '';

// Consulta para obtener productos filtrados por categoría
$sqlProductos = "
    SELECT p.id, p.nombre, p.descripcion, p.precio, i.url_imagen
    FROM productos p
    LEFT JOIN imagenes_productos i ON p.id = i.id_producto
";
if ($categoriaSeleccionada) {
    $sqlProductos .= " WHERE p.id_categoria = " . intval($categoriaSeleccionada);
}
$resultadoProductos = mysqli_query($enlace, $sqlProductos);
if ($resultadoProductos) {
    $productos = mysqli_fetch_all($resultadoProductos, MYSQLI_ASSOC);
} else {
    die('Error al recuperar los productos: ' . mysqli_error($enlace));
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">

<?php include("includes/head.php"); ?>

<head>
    <meta charset="UTF-8">
    <title>Filtrar Productos por Categorías</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</head>

<body>
<?php include("includes/header.php"); ?>

<main class="main-content">
    <section class="products container py-5">
        <h2 class="text-center mb-4">Filtrar Productos por Categorías</h2>

        <form action="index.php" method="get" class="mb-4">
            <div class="input-group">
                <label for="categoria" class="form-label me-2">Filtrar por Categoría:</label>
                <select id="categoria" name="categoria" class="form-select" onchange="this.form.submit()">
                    <option value="">Todas las Categorías</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?php echo htmlspecialchars($categoria['id']); ?>" <?php echo $categoriaSeleccionada == $categoria['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($categoria['nombre']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>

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
                                        <svg class="cart-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M10 21c0 1.104 0.896 2 2 2s2-0.896 2-2-0.896-2-2-2-2 0.896-2 2zm5 0c0 1.104 0.896 2 2 2s2-0.896 2-2-0.896-2-2-2-2 0.896-2 2zm-2.204-4h-7.602c-0.181 0-0.35-0.065-0.483-0.179-0.132-0.113-0.206-0.266-0.213-0.438l-0.796-10.25h-0.001c-0.057-0.711 0.328-1.286 0.99-1.286h12.136c0.662 0 1.047 0.575 0.99 1.286l-0.774 9.906c0.045 0.365-0.084 0.731-0.303 1.034-0.219 0.303-0.539 0.473-0.906 0.473zm-2.073-2h-5.791l0.665-8.333h4.796l-0.67 8.333zm2.842-10h-11.08l0.647 8.083h10.897l-0.637-8.083zm2.203 4c-0.017 0.175-0.081 0.342-0.189 0.475s-0.268 0.2-0.437 0.2h-10.151c-0.233 0-0.458-0.09-0.635-0.243-0.166-0.141-0.254-0.323-0.257-0.51 0-0.176 0.085-0.351 0.227-0.486s0.308-0.199 0.482-0.199h10.158c0.185 0 0.365 0.058 0.514 0.166s0.223 0.248 0.247 0.411zm-11.665-2h0.932l-0.656-8.167h-0.852l-0.707 8.167zm0.987 2c-0.045 0.365 0.084 0.731 0.303 1.034 0.219 0.303 0.539 0.473 0.906 0.473h7.6c0.16 0 0.315-0.066 0.43-0.174 0.115-0.11 0.175-0.258 0.174-0.413 0-0.151-0.058-0.306-0.16-0.437-0.103-0.13-0.267-0.213-0.438-0.213h-7.591c-0.191 0-0.381 0.073-0.522 0.202-0.141 0.129-0.225 0.304-0.212 0.485z"/></svg>
                                        Agregar al Carrito
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No hay productos disponibles en esta categoría.</p>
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
    /* Estilos para el botón de agregar al carrito */
/* Estilos para el botón de agregar al carrito */
.btn-add-to-cart {
    background-color: #28a745; /* Color verde del botón */
    border: none; /* Sin borde */
    color: #fff; /* Texto blanco */
    font-weight: bold; /* Texto en negrita */
    display: flex; /* Usar flexbox para alinear el icono y el texto */
    align-items: center; /* Alinear verticalmente el icono y el texto */
    gap: 0.5rem; /* Espacio entre el icono y el texto */
    padding: 0.5rem 1rem; /* Relleno del botón */
    border-radius: 0.3rem; /* Bordes ligeramente redondeados */
    transition: background-color 0.3s ease, box-shadow 0.3s ease; /* Transiciones suaves */
}

.cart-icon {
    width: 1.4rem; /* Tamaño del icono */
    height: auto; /* Mantener la proporción de la imagen */
}

.btn-add-to-cart:hover {
    background-color: #218838; /* Color verde oscuro al pasar el ratón */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Sombra ligera en hover */
}

.btn-add-to-cart:focus {
    box-shadow: 0 0 0 0.2rem rgba(56, 142, 60, 0.5); /* Sombra verde al enfocar */
}

    /* Estilos para la sección de productos */
.products {
    background-color: #f8f9fa; /* Fondo gris claro */
    padding: 20px;
}

.product-card {
    border: 1px solid #ddd; /* Borde gris claro */
    border-radius: 0.5rem; /* Bordes redondeados */
    transition: box-shadow 0.3s ease, transform 0.3s ease; /* Efecto de transición */
}

.product-card:hover {
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); /* Sombra más prominente */
    transform: scale(1.03); /* Aumenta ligeramente el tamaño */
}

.product-img {
    border-radius: 0.5rem 0.5rem 0 0; /* Bordes redondeados superiores */
    object-fit: cover; /* Ajusta la imagen para que cubra el área del contenedor */
    height: 200px; /* Altura fija para las imágenes */
    transition: filter 0.3s ease; /* Transición para el filtro */
}

.product-img:hover {
    filter: contrast(1.2); /* Aumenta el contraste en hover */
}

.btn-add-to-cart {
    background-color: #28a745; /* Color verde del botón */
    border: none; /* Sin borde */
    color: #fff; /* Texto blanco */
    font-weight: bold; /* Texto en negrita */
}

.btn-add-to-cart:hover {
    background-color: #218838; /* Color verde oscuro al pasar el ratón */
}

.btn-add-to-cart:focus {
    box-shadow: 0 0 0 0.2rem rgba(56, 142, 60, 0.5); /* Sombra verde al enfocar */
}

/* Estilos adicionales para mejorar la apariencia del carrito */
#img-carrito {
    cursor: pointer; /* Cambia el cursor para indicar que es clickeable */
    border-radius: 0.5rem; /* Bordes redondeados */
}

#img-carrito .badge {
    font-size: 0.9rem; /* Tamaño de fuente del badge */
    padding: 0.4em 0.7em; /* Tamaño del badge */
}

</style>