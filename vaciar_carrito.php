<?php
session_start();

// Vacía el carrito
if (isset($_SESSION['carrito'])) {
    unset($_SESSION['carrito']);
}

// Redirige al usuario de vuelta a la misma página desde la que llegó
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit();
?>
