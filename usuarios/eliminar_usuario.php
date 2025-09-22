<?php
session_start();
include("../includes/conexion.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM usuarios WHERE id = ?";
    $stmt = mysqli_prepare($enlace, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        $ejecutarEliminar = mysqli_stmt_execute($stmt);

        if ($ejecutarEliminar) {
            $mensajeExito = 'Usuario eliminado correctamente.';
        } else {
            $mensajeError = 'Error al eliminar el usuario: ' . mysqli_error($enlace);
        }

        mysqli_stmt_close($stmt);
    } else {
        $mensajeError = 'Error al preparar la consulta de eliminación: ' . mysqli_error($enlace);
    }
} else {
    $mensajeError = 'ID de usuario no proporcionado.';
}

mysqli_close($enlace);
header("Location: ver_usuarios.php?mensajeExito=" . urlencode($mensajeExito) . "&mensajeError=" . urlencode($mensajeError));
exit;
?>
