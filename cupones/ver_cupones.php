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

// Eliminar un cupón si se ha enviado un ID de cupón para eliminar
if (isset($_GET['eliminar'])) {
    $id_cupon = $_GET['eliminar'];

    $stmt = $mysqli->prepare("DELETE FROM cupones WHERE id = ?");
    $stmt->bind_param('i', $id_cupon);

    if ($stmt->execute()) {
        $mensaje = '<div class="alert alert-success">Cupón eliminado exitosamente.</div>';
    } else {
        $mensaje = '<div class="alert alert-danger">Error al eliminar el cupón: ' . $stmt->error . '</div>';
    }

    $stmt->close();
}

// Consultar todos los cupones
$resultado = $mysqli->query("SELECT * FROM cupones ORDER BY fecha_expiracion DESC");

// Cerrar la conexión a la base de datos
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Cupones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .containere {
            margin-top: 40px;
            width: 70%;
            margin-left:290px;
          
        }
    </style>
</head>
<body>
    <?php include("../includes/herader_admin.php"); ?>

    <div class="containere">
        <h1 class="mb-4">Ver Cupones</h1>
        <?php echo $mensaje; ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Código</th>
                    <th>Descripción</th>
                    <th>Descuento (%)</th>
                    <th>Fecha de Expiración</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($resultado->num_rows > 0): ?>
                    <?php while ($cupon = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($cupon['id']); ?></td>
                            <td><?php echo htmlspecialchars($cupon['codigo']); ?></td>
                            <td><?php echo htmlspecialchars($cupon['descripcion']); ?></td>
                            <td><?php echo htmlspecialchars($cupon['descuento']); ?>%</td>
                            <td><?php echo htmlspecialchars($cupon['fecha_expiracion']); ?></td>
                            <td><?php echo $cupon['activo'] ? 'Activo' : 'Inactivo'; ?></td>
                            <td>
                                <a href="editar_cupon.php?id=<?php echo $cupon['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="?eliminar=<?php echo $cupon['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que quieres eliminar este cupón?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">No hay cupones disponibles.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <a href="crear_cupones.php" class="btn btn-primary">Crear Nuevo Cupón</a>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
