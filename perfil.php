<?php
// perfil.php

session_start();
include("includes/conexion.php");

// Verificar si el usuario está autenticado
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['id'];
$mensajeError = '';
$mensajeExito = '';

// Manejo de la eliminación de cuenta
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['eliminar'])) {
    $sqlDelete = "DELETE FROM usuarios WHERE id = ?";
    $stmt = mysqli_prepare($enlace, $sqlDelete);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $usuario_id);
        if (mysqli_stmt_execute($stmt)) {
            // Cerrar sesión y redirigir al login
            session_unset();
            session_destroy();
            header("Location: login.php");
            exit();
        } else {
            $mensajeError = 'Error al eliminar la cuenta: ' . mysqli_error($enlace);
        }
        mysqli_stmt_close($stmt);
    } else {
        $mensajeError = 'Error en la consulta SQL: ' . mysqli_error($enlace);
    }
}

// Consultar los datos del usuario
$sql = "SELECT nombre, email, direccion, fecha_nacimiento, telefono FROM usuarios WHERE id = ?";
$stmt = mysqli_prepare($enlace, $sql);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $usuario_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $nombre, $email, $direccion, $fecha_nacimiento, $telefono);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
} else {
    $mensajeError = 'Error en la consulta SQL: ' . mysqli_error($enlace);
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">
<?php include("includes/head.php"); ?>
<body>

<?php include("includes/header.php"); ?>

<main>
    <!-- Mensaje de error o éxito -->
    <section class="container my-5">
        <?php if ($mensajeError): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($mensajeError); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if ($mensajeExito): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($mensajeExito); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Datos del Usuario -->
        <div class="card p-4 shadow-sm rounded">
            <h2 class="text-center mb-4">Datos del Usuario</h2>
            <table class="table table-bordered">
                <tr>
                    <th>Nombre</th>
                    <td><?php echo htmlspecialchars($nombre); ?></td>
                </tr>
                <tr>
                    <th>Correo Electrónico</th>
                    <td><?php echo htmlspecialchars($email); ?></td>
                </tr>
                <tr>
                    <th>Dirección</th>
                    <td><?php echo htmlspecialchars($direccion); ?></td>
                </tr>
                <tr>
                    <th>Fecha de Nacimiento</th>
                    <td><?php echo htmlspecialchars($fecha_nacimiento); ?></td>
                </tr>
                <tr>
                    <th>Teléfono</th>
                    <td><?php echo htmlspecialchars($telefono); ?></td>
                </tr>
            </table>

            <div class="text-center mt-4">
                <a href="actualizar_perfil.php" class="btn btn-primary">Actualizar Datos</a>
            </div>

            <!-- Formulario para eliminar cuenta -->
            <form action="perfil.php" method="post" onsubmit="return confirm('¿Estás seguro de que quieres eliminar tu cuenta?');" class="mt-4">
                <h3 class="text-danger text-center">Eliminar Cuenta</h3>
                <button type="submit" name="eliminar" class="btn btn-danger w-100">Eliminar Cuenta</button>
            </form>
        </div>
    </section>
</main>

<?php include("includes/footer.php"); ?>

<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.1/js/bootstrap.bundle.min.js"></script>
</body>
</html>

