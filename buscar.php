<?php
include("includes/conexion.php");

// Obtiene la consulta de búsqueda
$query = isset($_GET['query']) ? trim($_GET['query']) : '';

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

// Consulta para buscar productos
$sqlProductos = "
    SELECT p.id, p.nombre, p.descripcion, p.precio, i.url_imagen
    FROM productos p
    LEFT JOIN imagenes_productos i ON p.id = i.id_producto
    WHERE p.nombre LIKE ? OR p.descripcion LIKE ? OR p.precio LIKE ?
";
$searchTerm = '%' . $query . '%';
$stmt = $enlace->prepare($sqlProductos);
$stmt->bind_param('sss', $searchTerm, $searchTerm, $searchTerm);
$stmt->execute();
$resultadoProductos = $stmt->get_result();
$productos = $resultadoProductos->fetch_all(MYSQLI_ASSOC);

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">

<?php include("includes/head.php"); ?>

<head>
    <meta charset="UTF-8">
    <title>Buscar Productos</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

<?php include("includes/header.php"); ?>
<?php include("includes/carrito_modal.php"); ?>

<main class="main-content">
    <section class="products container py-5">
        <br><br>
        <h2 class="text-center mb-4">Resultados de Búsqueda</h2>

        <?php if ($productos): ?>
            <div class="row">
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
            </div>
        <?php else: ?>
            <p>No se encontraron productos que coincidan con tu búsqueda.</p>
        <?php endif; ?>
    </section>
</main>

<?php include("includes/footer.php"); ?>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.2.2/js/bootstrap.bundle.min.js"></script>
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
