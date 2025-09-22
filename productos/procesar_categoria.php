<?php
session_start();
include("../includes/conexion.php");

// Verificar si el usuario es un administrador
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = mysqli_real_escape_string($enlace, $_POST['nombre']);
    $descripcion = mysqli_real_escape_string($enlace, $_POST['descripcion']);

    // Insertar la categoría en la base de datos
    $sql = "INSERT INTO categorias (nombre, descripcion) VALUES ('$nombre', '$descripcion')";
    if (mysqli_query($enlace, $sql)) {
        // Redirigir con mensaje de éxito
        header('Location: agregar_categoria.php?mensaje=Categoría agregada con éxito.');
    } else {
        // Redirigir con mensaje de error
        header('Location: agregar_categoria.php?mensaje=Error al agregar la categoría: ' . mysqli_error($enlace));
    }

    mysqli_close($enlace);
} else {
    header('Location: agregar_categoria.php?mensaje=Método de solicitud inválido. Debe ser POST.');
}
