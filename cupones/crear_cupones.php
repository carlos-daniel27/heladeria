<?php
// Configuración de la conexión a la base de datos
$host = 'localhost'; // Cambiar si es diferente
$usuario = 'root';    // Cambiar si es diferente
$contraseña = '';    // Cambiar si es diferente
$basededatos = 'uno'; // Asegúrate de que el nombre de la base de datos es correcto

// Crear una nueva conexión a la base de datos
$mysqli = new mysqli($host, $usuario, $contraseña, $basededatos);

// Verificar la conexión
if ($mysqli->connect_error) {
    die('Error de conexión (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}

$mensaje = '';

// Procesar el formulario al enviarlo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = $_POST['codigo'];
    $descripcion = $_POST['descripcion'];
    $descuento = $_POST['descuento'];
    $fecha_expiracion = $_POST['fecha_expiracion'];

    // Preparar la consulta para evitar inyecciones SQL
    $stmt = $mysqli->prepare("INSERT INTO cupones (codigo, descripcion, descuento, fecha_expiracion) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('ssis', $codigo, $descripcion, $descuento, $fecha_expiracion);

    if ($stmt->execute()) {
        $mensaje = '<div class="alert alert-success">Cupón creado exitosamente.</div>';
    } else {
        $mensaje = '<div class="alert alert-danger">Error al crear el cupón: ' . $stmt->error . '</div>';
    }

    $stmt->close();
}

// Cerrar la conexión a la base de datos
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cupón</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .container {
            margin-top: 20px;
        }
        .form-container {
            max-width: 600px;
            margin: auto;
        }
    </style>
</head>
<body>
    <?php include("../includes/herader_admin.php"); ?>

    <div class="container">
        <div class="form-container mt-4">
            <h1 class="mb-4">Crear Nuevo Cupón</h1>
            <?php echo $mensaje; ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="codigo" class="form-label">Código</label>
                    <input type="text" class="form-control" id="codigo" name="codigo" required>
                    <div class="form-text">El código del cupón debe ser único.</div>
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="descuento" class="form-label">Descuento (%)</label>
                    <input type="number" step="0.01" class="form-control" id="descuento" name="descuento" required>
                    <div class="form-text">El descuento se aplica en porcentaje.</div>
                </div>
                <div class="mb-3">
                    <label for="fecha_expiracion" class="form-label">Fecha de Expiración</label>
                    <input type="date" class="form-control" id="fecha_expiracion" name="fecha_expiracion" required>
                    <div class="form-text">Fecha en la que el cupón deja de ser válido.</div>
                </div>
                <button type="submit" class="btn btn-primary">Crear Cupón</button>
            </form><br>
            <a href="ver_cupones.php"><button  class="btn btn-primary">ver Cupónes</button></a>
        </div>
        
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
