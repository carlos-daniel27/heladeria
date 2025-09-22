<?php
session_start();

// Verifica si el carrito existe en la sesión
if (isset($_SESSION['carrito'])) {
    // Obtén el ID del producto a eliminar del carrito
    $idProducto = intval($_GET['id_producto']);

    // Verifica si el producto está en el carrito
    if (isset($_SESSION['carrito'][$idProducto])) {
        // Elimina el producto del carrito
        unset($_SESSION['carrito'][$idProducto]);

        // Si el carrito está vacío, también se puede eliminar el carrito de la sesión
        if (empty($_SESSION['carrito'])) {
            unset($_SESSION['carrito']);
        }
    }
}

// Redirige al usuario de vuelta a la misma página desde la que llegó
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit();
?>

