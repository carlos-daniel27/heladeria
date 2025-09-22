<?php
include("includes/conexion.php");

// Inicializa la sesión
session_start();

// Asegúrate de que $_SESSION['carrito'] esté definido
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

// Obtiene el ID del producto de la URL
$idProducto = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Consulta para obtener los detalles del producto
$sqlProducto = "
    SELECT p.id, p.nombre, p.descripcion, p.precio, i.url_imagen
    FROM productos p
    LEFT JOIN imagenes_productos i ON p.id = i.id_producto
    WHERE p.id = $idProducto
";
$resultadoProducto = mysqli_query($enlace, $sqlProducto);

if ($resultadoProducto) {
    $producto = mysqli_fetch_assoc($resultadoProducto);
    if (!$producto) {
        die('Producto no encontrado.');
    }
} else {
    die('Error al recuperar el producto: ' . mysqli_error($enlace));
}

// Cierra la conexión a la base de datos
mysqli_close($enlace);
?>
<!DOCTYPE html>
<html lang="es">
<?php include("includes/head.php"); ?>
<head>
    <meta charset="UTF-8">
    <title>Detalle del Producto</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <style>
        .product-detail {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 0.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .product-img-detail {
            max-width: 100%;
            height: 300px; /* Tamaño fijo para todas las imágenes */
            object-fit: cover; /* Mantiene la proporción de la imagen */
            border-radius: 0.5rem;
            margin-bottom: 15px;
        }
        .btn-add-to-cart-detail {
            background-color: #28a745;
            color: #fff;
            font-weight: bold;
            border: none;
            padding: 10px 20px;
            border-radius: 0.3rem;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }
        .btn-add-to-cart-detail:hover {
            background-color: #218838;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .btn-add-to-cart-detail:focus {
            box-shadow: 0 0 0 0.2rem rgba(56, 142, 60, 0.5);
        }
        .product-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
        }
        .product-description {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .description-text {
            text-align: left;
        }
    </style>
</head>
<body>
    <?php include("includes/header.php"); ?>
    <div class="container mt-4">
        <br><br><br><br>
        <div class="row justify-content-center">
            <div class="col-md-8 mb-4">
                <div class="product-detail d-flex">
                    <img src="imagenes/<?php echo htmlspecialchars($producto['url_imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" class="product-img-detail">
                    <div class="product-description ms-4">
                        <h1><?php echo htmlspecialchars($producto['nombre']); ?></h1>
                        <p class="description-text"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                        <p class="product-price"><?php echo htmlspecialchars($producto['precio']); ?> USD</p>
                        <form class="agregar-al-carrito-form" data-producto-id="<?php echo htmlspecialchars($producto['id']); ?>">
                            <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($producto['id']); ?>">
                            <input type="hidden" name="nombre_producto" value="<?php echo htmlspecialchars($producto['nombre']); ?>">
                            <input type="hidden" name="precio_producto" value="<?php echo htmlspecialchars($producto['precio']); ?>">
                            <div class="input-group mb-3">
                                <label for="cantidad-<?php echo htmlspecialchars($producto['id']); ?>" class="form-label me-2">Cantidad:</label>
                                <input type="number" id="cantidad-<?php echo htmlspecialchars($producto['id']); ?>" name="cantidad" class="form-control" value="1" min="1">
                            </div>
                            <button type="submit" class="btn btn-success btn-add-to-cart-detail">
                                <svg class="cart-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M10 21c0 1.104 0.896 2 2 2s2-0.896 2-2-0.896-2-2-2-2 0.896-2 2zm5 0c0 1.104 0.896 2 2 2s2-0.896 2-2-0.896-2-2-2-2 0.896-2 2zm-2.204-4h-7.602c-0.181 0-0.35-0.065-0.483-0.179-0.132-0.113-0.206-0.266-0.213-0.438l-0.796-10.25h-0.001c-0.057-0.711 0.328-1.286 0.99-1.286h12.136c0.662 0 1.047 0.575 0.99 1.286l-0.774 9.906c0.045 0.365-0.084 0.731-0.303 1.034-0.219 0.303-0.539 0.473-0.906 0.473zm-2.073-2h-5.791l0.665-8.333h4.796l-0.67 8.333zm2.842-10h-11.08l0.647 8.083h10.897l-0.637-8.083zm2.203 4c-0.017 0.175-0.081 0.342-0.189 0.475s-0.268 0.2-0.437 0.2h-10.151c-0.233 0-0.458-0.09-0.635-0.243-0.166-0.141-0.254-0.323-0.257-0.51 0-0.176 0.085-0.351 0.227-0.486s0.308-0.199 0.482-0.199h10.158c0.185 0 0.365 0.058 0.514 0.166s0.223 0.248 0.247 0.411zm-11.665-2h0.932l-0.656-8.167h-0.852l-0.707 8.167zm0.987 2c-0.045 0.365 0.084 0.731 0.303 1.034 0.219 0.303 0.539 0.473 0.906 0.473h7.6c0.16 0 0.315-0.066 0.43-0.174 0.115-0.11 0.175-0.258 0.174-0.413 0-0.151-0.058-0.306-0.16-0.437-0.103-0.13-0.267-0.213-0.438-0.213h-7.591c-0.191 0-0.381 0.073-0.522 0.202-0.141 0.129-0.225 0.304-0.212 0.485z"/></svg>
                                Agregar al Carrito
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
