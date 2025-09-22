<?php
session_start();
include("../includes/conexion.php");

// Verificar si el usuario es un administrador
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Inicializar variables de mensaje
$mensaje = '';

// Procesar el formulario si se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = mysqli_real_escape_string($enlace, $_POST['nombre']);
    $descripcion = mysqli_real_escape_string($enlace, $_POST['descripcion']);

    // Validar que el nombre no esté vacío
    if (empty($nombre)) {
        $mensaje = 'Error: El nombre de la categoría es obligatorio.';
    } else {
        // Insertar la categoría en la base de datos
        $sql = "INSERT INTO categorias (nombre, descripcion) VALUES ('$nombre', '$descripcion')";
        if (mysqli_query($enlace, $sql)) {
            $mensaje = 'Categoría agregada con éxito.';
        } else {
            $mensaje = 'Error al agregar la categoría: ' . mysqli_error($enlace);
        }
    }
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Categoría</title>
    <!-- Incluir Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Estilos adicionales -->
    <style>
        .form-container {
            margin-left: 10%;
            margin-right: 10%;
        }
        .containerse {
            margin-top: 50px;
            margin-left: 200px;
        }
    </style>
</head>
<body>
    <main class="containerse">
        <section class="mb-5">
            <?php include("../includes/herader_admin.php"); ?>
            <div class="card shadow-sm form-container">
                <div class="card-body">
                    <h1 class="card-title text-center mb-4">Agregar Nueva Categoría</h1>

                    <!-- Mostrar mensaje de éxito o error -->
                    <?php if ($mensaje): ?>
                        <?php if (strpos($mensaje, 'Error') !== false): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $mensaje; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo $mensaje; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <form action="categorias.php" method="post">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre de la Categoría</label>
                            <input type="text" id="nombre" name="nombre" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea id="descripcion" name="descripcion" class="form-control" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Agregar Categoría</button>
                        <a href="ver_categoria.php" class="btn btn-secondary w-100 mt-2">Ver Categorías</a>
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
