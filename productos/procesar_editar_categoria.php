<?php
session_start();
include("../includes/conexion.php");

// Verificar si el usuario es un administrador
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Verificar que el formulario fue enviado usando POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Variables del formulario
    $idCategoria = $_POST['id'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';

    // Validar datos del formulario
    if (empty($idCategoria) || !is_numeric($idCategoria) || empty($nombre)) {
        die('El nombre de la categoría es obligatorio.');
    }

    // Actualizar los detalles de la categoría
    $sqlActualizarCategoria = "
        UPDATE categorias
        SET nombre = ?, descripcion = ?
        WHERE id = ?
    ";
    $stmt = mysqli_prepare($enlace, $sqlActualizarCategoria);
    mysqli_stmt_bind_param($stmt, 'ssi', $nombre, $descripcion, $idCategoria);
    if (mysqli_stmt_execute($stmt)) {
        header('Location: ver_categoria.php');
        exit;
    } else {
        die('Error al actualizar la categoría: ' . mysqli_error($enlace));
    }
} else {
    die('Método de solicitud inválido. Debe ser POST.');
}


?>
