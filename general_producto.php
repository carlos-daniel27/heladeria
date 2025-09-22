<?php
include("includes/conexion.php");

// Obtener el ID del producto desde la URL
$idProducto = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Obtener los detalles del producto
$sqlProducto = "
    SELECT p.id, p.nombre, p.descripcion, p.precio, p.id_categoria, i.url_imagen, c.nombre AS categoria_nombre
    FROM productos p
    LEFT JOIN imagenes_productos i ON p.id = i.id_producto
    LEFT JOIN categorias c ON p.id_categoria = c.id
    WHERE p.id = $idProducto
";
$resultadoProducto = mysqli_query($enlace, $sqlProducto);
if ($resultadoProducto && mysqli_num_rows($resultadoProducto) > 0) {
    $producto = mysqli_fetch_assoc($resultadoProducto);
} else {
    die('Error al recuperar los detalles del producto o producto no encontrado: ' . mysqli_error($enlace));
}

// Obtener todas las categorías para el formulario de selección de categoría
$sqlCategorias = "SELECT id, nombre FROM categorias";
$resultadoCategorias = mysqli_query($enlace, $sqlCategorias);
if ($resultadoCategorias) {
    $categorias = mysqli_fetch_all($resultadoCategorias, MYSQLI_ASSOC);
} else {
    die('Error al recuperar las categorías: ' . mysqli_error($enlace));
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">

<?php include("includes/head.php"); ?>

<body>
    <?php include("includes/header.php"); ?>

    <main class="main-content">
        <div class="container my-5">
            <div class="row">
                <div class="col-md-6">
                    <div class="product-img-container">
                        <img src="imagenes/<?php echo htmlspecialchars($producto['url_imagen']); ?>" class="img-fluid product-img" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" id="productImage">
                    </div>
                </div>
                <div class="col-md-6">
                    <h1><?php echo htmlspecialchars($producto['nombre']); ?></h1>
                    <p class="text-muted"><?php echo htmlspecialchars($producto['categoria_nombre']); ?></p>
                    <p><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                    <p class="text-success"><strong><?php echo htmlspecialchars($producto['precio']); ?> USD</strong></p>

                    <form action="agregar_al_carrito.php" method="post" id="addToCartForm">
                        <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($producto['id']); ?>">
                        <input type="hidden" name="nombre_producto" value="<?php echo htmlspecialchars($producto['nombre']); ?>">
                        <input type="hidden" name="precio_producto" value="<?php echo htmlspecialchars($producto['precio']); ?>">
                        <div class="input-group mb-3">
                            <label for="cantidad" class="form-label me-2">Cantidad:</label>
                            <input type="number" name="cantidad" class="form-control" value="1" min="1" id="cantidad">
                        </div>
                        <button type="submit" class="btn btn-success">Agregar al Carrito</button>
                    </form>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-12">
                    <a href="categoria.php?categoria=<?php echo htmlspecialchars($producto['id_categoria']); ?>" class="btn btn-primary">Volver a Categoría</a>
                </div>
            </div>
        </div>
    </main>

    <?php include("includes/footer.php"); ?>
</body>

</html>

<style>
    .product-img-container {
        position: relative;
        overflow: hidden;
    }

    .product-img {
        width: 100%;
        height: 400px; /* Tamaño de imagen más grande */
        object-fit: cover; /* Ajusta la imagen dentro del contenedor manteniendo las proporciones */
        transition: transform 0.3s ease;
    }

    .product-img-container:hover .product-img {
        transform: scale(1.1); /* Efecto de zoom al pasar el ratón */
    }

    .main-content {
        background-color: #f5f5f5;
    }

    .btn-success {
        background-color: #28a745;
        border-color: #28a745;
    }

    .btn-success:hover {
        background-color: #218838;
        border-color: #1e7e34;
    }
</style>

<script>
    // JavaScript para mejorar la experiencia de usuario
    document.addEventListener('DOMContentLoaded', function() {
        const addToCartForm = document.getElementById('addToCartForm');
        addToCartForm.addEventListener('submit', function(event) {
            const cantidad = document.getElementById('cantidad').value;
            if (cantidad < 1) {
                event.preventDefault();
                alert('La cantidad debe ser al menos 1.');
            }
        });
    });
</script>
