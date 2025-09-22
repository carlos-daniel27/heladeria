<?php
include("includes/conexion.php");

// Verificar si el usuario está autenticado
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Inicializar variables de mensaje
$mensajeError = '';
$mensajeExito = '';

// Obtener ID del comentario a eliminar
$id_comentario = $_GET['id'] ?? 0;

// Verificar que el ID del comentario sea válido
if ($id_comentario > 0) {
    $usuario_id = $_SESSION['id'];

    // Verificar que el comentario pertenece al usuario
    $sqlVerificarComentario = "
        SELECT 1 FROM opiniones_productos WHERE id = ? AND id_usuario = ?
    ";
    $stmtVerificar = mysqli_prepare($enlace, $sqlVerificarComentario);
    if ($stmtVerificar) {
        mysqli_stmt_bind_param($stmtVerificar, 'ii', $id_comentario, $usuario_id);
        mysqli_stmt_execute($stmtVerificar);
        $result = mysqli_stmt_get_result($stmtVerificar);
        if (mysqli_num_rows($result) == 1) {
            // El comentario existe y pertenece al usuario, proceder a eliminar
            $sqlEliminarComentario = "
                DELETE FROM opiniones_productos WHERE id = ?
            ";
            $stmtEliminar = mysqli_prepare($enlace, $sqlEliminarComentario);
            if ($stmtEliminar) {
                mysqli_stmt_bind_param($stmtEliminar, 'i', $id_comentario);
                if (mysqli_stmt_execute($stmtEliminar)) {
                    $mensajeExito = 'Comentario eliminado con éxito.';
                } else {
                    $mensajeError = 'Error al eliminar el comentario: ' . mysqli_error($enlace);
                }
                mysqli_stmt_close($stmtEliminar);  // Solo cierras el stmt de eliminación aquí
            } else {
                $mensajeError = 'Error en la consulta SQL de eliminación: ' . mysqli_error($enlace);
            }
        } else {
            $mensajeError = 'No tienes permiso para eliminar este comentario.';
        }
        mysqli_stmt_close($stmtVerificar);  // Solo cierras el stmt de verificación aquí
    } else {
        $mensajeError = 'Error en la consulta SQL de verificación: ' . mysqli_error($enlace);
    }
} else {
    $mensajeError = 'ID de comentario inválido.';
}

mysqli_close($enlace);

// Redirigir a historial con mensaje de éxito o error
header('Location: historial.php?mensajeError=' . urlencode($mensajeError) . '&mensajeExito=' . urlencode($mensajeExito));
exit();
