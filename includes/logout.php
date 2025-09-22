<?php
session_start();

// Guardar la URL actual antes de destruir la sesión
$current_url = $_SERVER['REQUEST_URI'];

// Eliminar todas las variables de sesión
$_SESSION = array();

// Destruir la sesión
session_destroy();

// Redirigir al usuario a la página actual
header("Location: $current_url");
exit();
?>
