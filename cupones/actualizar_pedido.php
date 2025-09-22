<?php
session_start();
include("../includes/conexion.php");

// Verificar si el usuario es un administrador
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Verificar si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['id_pedido']) || !is_numeric($_POST['id_pedido']) || !isset($_POST['estado'])) {
        header('Location: ver_pedidos.php?mensaje=Error: Datos inválidos.');
        exit;
    }

    $id_pedido = intval($_POST['id_pedido']);
    $estado = mysqli_real_escape_string($enlace, $_POST['estado']);

    // Actualizar el estado del pedido en la base de datos
    $sql = "UPDATE pedidos SET estado='$estado' WHERE id=$id_pedido";
    if (mysqli_query($enlace, $sql)) {
        header('Location: ver_pedidos.php?mensaje=Estado del pedido actualizado correctamente.');
    } else {
        header('Location: ver_pedidos.php?mensaje=Error al actualizar el estado del pedido: ' . mysqli_error($enlace));
    }
    mysqli_close($enlace);
    exit;
} else {
    // Si el método de solicitud no es POST, redirigir con mensaje de error
    header('Location: ver_pedidos.php?mensaje=Error: Solicitud inválida.');
    exit;
}
?>
