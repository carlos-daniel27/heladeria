<?php
session_start();
include("../includes/conexion.php");

$mensajeError = '';
$mensajeExito = '';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM usuarios WHERE id = ?";
    $stmt = mysqli_prepare($enlace, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        $ejecutarEliminar = mysqli_stmt_execute($stmt);

        if ($ejecutarEliminar) {
            $mensajeExito = 'Administrador eliminado correctamente.';
        } else {
            $mensajeError = 'Error al eliminar el administrador: ' . mysqli_error($enlace);
        }

        mysqli_stmt_close($stmt);
    } else {
        $mensajeError = 'Error al preparar la consulta de eliminación: ' . mysqli_error($enlace);
    }
} else {
    $mensajeError = 'ID de administrador no proporcionado.';
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">
<body>
    <main>
        <section>
            <div class="containers logins-forms">
                <h1 class="forms-titles">Eliminar Administrador</h1>

                <?php if (!empty($mensajeError)): ?>
                    <div class="errors">
                        <?php echo htmlspecialchars($mensajeError); ?>
                    </div>
                <?php elseif (!empty($mensajeExito)): ?>
                    <div class="success">
                        <?php echo htmlspecialchars($mensajeExito); ?>
                    </div>
                <?php endif; ?>
                
                <a href="ver_administrador.php" class="forms-links">Ver Administradores</a>
            </div>
        </section>
    </main>
</body>
</html>
