<?php
session_start();
include("../includes/conexion.php");

// Verificar si el usuario es un administrador
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Inicializar variables de mensaje
$mensajeExito = '';
$mensajeError = '';

// Obtener categorías para el menú desplegable
$sqlCategorias = "SELECT id, nombre FROM categorias";
$resultadoCategorias = mysqli_query($enlace, $sqlCategorias);
if ($resultadoCategorias) {
    $categorias = mysqli_fetch_all($resultadoCategorias, MYSQLI_ASSOC);
} else {
    die('Error al recuperar las categorías: ' . mysqli_error($enlace));
}

mysqli_close($enlace);

// Verificar si hay mensajes de error o éxito desde el archivo procesar_producto.php
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'success') {
        $mensajeExito = isset($_GET['message']) ? urldecode($_GET['message']) : 'Producto agregado con éxito.';
    } elseif ($_GET['status'] === 'error') {
        $mensajeError = isset($_GET['message']) ? urldecode($_GET['message']) : 'Hubo un error al agregar el producto.';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto</title>
    <!-- Incluir Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Estilos adicionales -->
    <style>
        .form-container {
            margin-left: 10%;
            margin-right: 10%;
        }
        .containerres {
            margin-top: 27px;
            margin-left: 300px;
        }
    </style>
</head>
<body>
    <main class="containerres">
        <section class="mb-5">
            <?php include("../includes/herader_admin.php"); ?>

            <div class="card shadow-sm form-container">
                <div class="card-body">
                    <h1 class="card-title text-center mb-4">Agregar Nuevo Producto</h1>

                    <?php if ($mensajeExito): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo htmlspecialchars($mensajeExito); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($mensajeError): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo htmlspecialchars($mensajeError); ?>
                        </div>
                    <?php endif; ?>

                    <form action="procesar_producto.php" method="post" enctype="multipart/form-data">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label">Nombre del Producto</label>
                                <input type="text" id="nombre" name="nombre" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="precio" class="form-label">Precio</label>
                                <input type="number" id="precio" name="precio" class="form-control" step="0.01" min="0" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea id="descripcion" name="descripcion" class="form-control" rows="3" required></textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="stock" class="form-label">Stock</label>
                                <input type="number" id="stock" name="stock" class="form-control" min="0" required>
                            </div>
                            <div class="col-md-6">
                                <label for="categoria" class="form-label">Categoría</label>
                                <select id="categoria" name="categoria" class="form-select" required>
                                    <?php foreach ($categorias as $categoria): ?>
                                        <option value="<?php echo htmlspecialchars($categoria['id']); ?>">
                                            <?php echo htmlspecialchars($categoria['nombre']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="imagen" class="form-label">Imagen del Producto</label>
                            <input type="file" id="imagen" name="imagen" class="form-control" accept="image/*" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Agregar Producto</button>
                        <a href="ver_producto.php" class="btn btn-secondary w-100 mt-2">Ver Productos</a>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <?php include("../includes/a_footer.php"); ?>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
