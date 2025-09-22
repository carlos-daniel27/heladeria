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

// Eliminar la categoría
$sqlEliminarCategoria = "
    DELETE FROM categorias
    WHERE id = ?
";
$stmt = mysqli_prepare($enlace, $sqlEliminarCategoria);
mysqli_stmt_bind_param($stmt, 'i', $idCategoria);
if (mysqli_stmt_execute($stmt)) {
    header('Location: ver_categoria.php');
    exit;
} else {
    die('Error al eliminar la categoría: ' . mysqli_error($enlace));
}


?>
