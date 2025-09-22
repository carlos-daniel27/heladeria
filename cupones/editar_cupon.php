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

// Mensaje de éxito o error
$mensaje = '';

// Obtener el ID del cupón desde la URL
$id_cupon = $_GET['id'] ?? null;

if ($id_cupon) {
    // Consultar el cupón específico para editar
    $stmt = $mysqli->prepare("SELECT * FROM cupones WHERE id = ?");
    $stmt->bind_param('i', $id_cupon);
    $stmt->execute();
    $cupon = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$cupon) {
        die('Cupón no encontrado.');
    }
} else {
    die('ID de cupón no proporcionado.');
}

// Procesar el formulario al enviarlo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = $_POST['codigo'];
    $descripcion = $_POST['descripcion'];
    $descuento = $_POST['descuento'];
    $fecha_expiracion = $_POST['fecha_expiracion'];
    $activo = $_POST['activo'];

    // Preparar la consulta para evitar inyecciones SQL
    $stmt = $mysqli->prepare("UPDATE cupones SET codigo = ?, descripcion = ?, descuento = ?, fecha_expiracion = ?, activo = ? WHERE id = ?");
    $stmt->bind_param('ssisii', $codigo, $descripcion, $descuento, $fecha_expiracion, $activo, $id_cupon);

    if ($stmt->execute()) {
        $mensaje = '<div class="alert alert-success">Cupón actualizado exitosamente.</div>';
    } else {
        $mensaje = '<div class="alert alert-danger">Error al actualizar el cupón: ' . $stmt->error . '</div>';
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
    <title>Editar Cupón</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .containere {
            width: 50%;
            margin: 20px auto;
        }
    </style>
</head>
<body>
    <?php include("../includes/herader_admin.php"); ?>

    <div class="containere">
        <h1 class="mb-4">Editar Cupón </h1>
        
        <?php echo $mensaje; ?>
        <form method="POST" action="editar_cupon.php?id=<?php echo $id_cupon; ?>">
            <div class="mb-3">
                <label for="codigo" class="form-label">Código</label>
                <input type="text" class="form-control" id="codigo" name="codigo" value="<?php echo htmlspecialchars($cupon['codigo']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required><?php echo htmlspecialchars($cupon['descripcion']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="descuento" class="form-label">Descuento (%)</label>
                <input type="number" step="0.01" class="form-control" id="descuento" name="descuento" value="<?php echo htmlspecialchars($cupon['descuento']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="fecha_expiracion" class="form-label">Fecha de Expiración</label>
                <input type="date" class="form-control" id="fecha_expiracion" name="fecha_expiracion" value="<?php echo htmlspecialchars($cupon['fecha_expiracion']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="activo" class="form-label">Estado</label>
                <select class="form-select" id="activo" name="activo">
                    <option value="1" <?php if ($cupon['activo']) echo 'selected'; ?>>Activo</option>
                    <option value="0" <?php if (!$cupon['activo']) echo 'selected'; ?>>Inactivo</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar Cupón</button>
           
        </form><br>
        <a href="ver_cupones.php"><button class="btn btn-primary">volver</button></a>
    </div>

    <a href="ver_cupones.php"><button class="btn btn-primary">volver</button></a>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
