<?php
session_start();
include("../includes/conexion.php");

// Verificar si el usuario es un administrador
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Obtener el ID de la categoría desde la URL
$idCategoria = $_GET['id'] ?? '';
if (empty($idCategoria) || !is_numeric($idCategoria)) {
    die('ID de categoría no válido.');
}

// Obtener detalles de la categoría desde la base de datos
$sqlCategoria = "
    SELECT * FROM categorias
    WHERE id = ?
";
$stmt = mysqli_prepare($enlace, $sqlCategoria);
mysqli_stmt_bind_param($stmt, 'i', $idCategoria);
mysqli_stmt_execute($stmt);
$resultadoCategoria = mysqli_stmt_get_result($stmt);
$categoria = mysqli_fetch_assoc($resultadoCategoria);
if (!$categoria) {
    die('Categoría no encontrada.');
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Categoría</title>
    <!-- Incluir Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Estilos adicionales -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .container-custom {
            margin-top: 30px;
            margin-left: 350px;
            margin-right: 50px;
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
        .form-control, .form-textarea {
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 10px;
            transition: border-color 0.3s;
        }
        .form-control:focus, .form-textarea:focus {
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
    </style>
</head>
<body>
    <div class="container-custom">
        <div class="form-container">
            <?php include("../includes/herader_admin.php"); ?>

            <h1>Editar Categoría</h1>

            <form action="procesar_editar_categoria.php" method="post">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($categoria['id']); ?>">

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre de la Categoría:</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" value="<?php echo htmlspecialchars($categoria['nombre']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción:</label>
                    <textarea id="descripcion" name="descripcion" class="form-control form-textarea" rows="4" required><?php echo htmlspecialchars($categoria['descripcion']); ?></textarea>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Actualizar Categoría</button>
                    <a href="ver_categoria.php" class="btn btn-secondary">Volver a la Lista</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Incluir Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
