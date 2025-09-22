

<?php
include("includes/conexion.php");

// Consulta para obtener productos con precios menores a 1.5 USD
$sqlProductos = "
    SELECT p.id, p.nombre, p.descripcion, p.precio, i.url_imagen
    FROM productos p
    LEFT JOIN imagenes_productos i ON p.id = i.id_producto
    WHERE p.precio < 1.5
";
$sqlProductos .= " LIMIT 12"; // Agregamos el límite de 12 productos
$resultadoProductos = mysqli_query($enlace, $sqlProductos);
if ($resultadoProductos) {
    $productos = mysqli_fetch_all($resultadoProductos, MYSQLI_ASSOC);
} else {
    die('Error al recuperar los productos en oferta: ' . mysqli_error($enlace));
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">

<?php include("includes/head.php"); ?>

<head>
    <meta charset="UTF-8">
    <title>Promociones - Productos en Oferta</title>
    <link rel="stylesheet" href="css/styles.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
</head>

<body>
    <?php include("includes/header.php"); ?>

    <main class="main-content">
        <section class="products container py-5">
            <br><br><br><br><br>
            <h2 class="text-center mb-4">Promociones - Productos en Oferta</h2>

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
                                        <button type="submit" class="btn btn-success">Agregar al Carrito</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No hay productos en oferta.</p>
                <?php endif; ?>
            </div>

            <?php if (count($productos) == 12): ?>
                <div class="text-center mt-3">
                    <a href="promociones.php" class="btn btn-primary">Ver más ofertas</a>
                </div>
            <?php endif; ?>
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
