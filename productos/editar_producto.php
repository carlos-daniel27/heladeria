<?php
session_start();
include("../includes/conexion.php");

// Verificar si el usuario es un administrador
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Obtener el ID del producto desde la URL
$idProducto = $_GET['id'] ?? '';
if (empty($idProducto) || !is_numeric($idProducto)) {
    die('ID de producto no válido.');
}

// Obtener detalles del producto desde la base de datos
$sqlProducto = "
    SELECT p.id, p.nombre, p.descripcion, p.precio, p.stock, p.id_categoria, c.nombre AS categoria, i.url_imagen
    FROM productos p
    INNER JOIN categorias c ON p.id_categoria = c.id
    LEFT JOIN imagenes_productos i ON p.id = i.id_producto
    WHERE p.id = ?
";
$stmt = mysqli_prepare($enlace, $sqlProducto);
mysqli_stmt_bind_param($stmt, 'i', $idProducto);
mysqli_stmt_execute($stmt);
$resultadoProducto = mysqli_stmt_get_result($stmt);
$producto = mysqli_fetch_assoc($resultadoProducto);
if (!$producto) {
    die('Producto no encontrado.');
}

// Obtener categorías para el menú desplegable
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
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <!-- Estilos adicionales -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .container-custom {
            margin-top: 30px;
            margin-left: 350px;
            margin-right: 100px;
        }
        .form-container {
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .form-container h1 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }
        .form-container label {
            color: #666;
        }
        .form-control, .form-select {
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px;
            transition: border-color 0.3s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #007bff;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .btn-primary {
            background-color: #007bff;
            color: #fff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: #fff;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        .img-preview {
            max-height: 150px;
            object-fit: cover;
            display: block;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container-custom">
        <div class="form-container">
            <?php include("../includes/herader_admin.php"); ?>

            <h1>Editar Producto</h1>

            <form action="procesar_editar.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($producto['id']); ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nombre" class="form-label">Nombre del Producto:</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="precio" class="form-label">Precio:</label>
                        <input type="number" id="precio" name="precio" class="form-control" step="0.01" min="0" value="<?php echo htmlspecialchars($producto['precio']); ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="stock" class="form-label">Stock:</label>
                        <input type="number" id="stock" name="stock" class="form-control" min="0" value="<?php echo htmlspecialchars($producto['stock']); ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="categoria" class="form-label">Categoría:</label>
                        <select id="categoria" name="categoria" class="form-select" required>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?php echo htmlspecialchars($categoria['id']); ?>" <?php echo ($categoria['id'] == $producto['id_categoria']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($categoria['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="descripcion" class="form-label">Descripción:</label>
                        <textarea id="descripcion" name="descripcion" class="form-control" rows="4" required><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label for="imagen" class="form-label">Imagen del Producto (opcional):</label>
                        <input type="file" id="imagen" name="imagen" class="form-control" accept="image/*">
                    </div>

                    <?php if ($producto['url_imagen']): ?>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Imagen Actual:</label>
                            <img src="../imagenes/<?php echo htmlspecialchars($producto['url_imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" class="img-preview">
                            <p><?php echo htmlspecialchars($producto['url_imagen']); ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="col-md-12 text-center">
                        <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                        <a href="ver_producto.php" class="btn btn-secondary">Volver a la Lista</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
