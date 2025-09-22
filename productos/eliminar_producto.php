<?php
session_start();
include("../includes/conexion.php");

// Verificar si el usuario es un administrador
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Obtener el ID del producto desde la URL
$idProducto = $_GET['id'] ?? '';
if (empty($idProducto) || !is_numeric($idProducto)) {
    die('ID de producto no válido.');
}

// Eliminar las imágenes asociadas al producto
$sqlEliminarImagenes = "
    DELETE FROM imagenes_productos
    WHERE id_producto = ?
";
$stmt = mysqli_prepare($enlace, $sqlEliminarImagenes);
mysqli_stmt_bind_param($stmt, 'i', $idProducto);
mysqli_stmt_execute($stmt);

// Eliminar el producto
$sqlEliminarProducto = "
    DELETE FROM productos
    WHERE id = ?
";
$stmt = mysqli_prepare($enlace, $sqlEliminarProducto);
mysqli_stmt_bind_param($stmt, 'i', $idProducto);
if (mysqli_stmt_execute($stmt)) {
    echo 'Producto eliminado exitosamente.';
} else {
    die('Error al eliminar el producto: ' . mysqli_error($enlace));
}

mysqli_close($enlace);

// Redirigir a la página de administración de productos
header('Location: ver_producto.php');
exit;
?>
