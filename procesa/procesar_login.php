<?php

include("includes/conexion.php");

$mensajeError = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = $_POST['email'];
    $contraseña = $_POST['contraseña'];

    $buscarUsuario = "SELECT id, nombre, contraseña FROM usuarios WHERE email = ?";
    $stmt = mysqli_prepare($enlace, $buscarUsuario);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $id, $nombre, $contraseña_encriptada);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_fetch($stmt);
        if (password_verify($contraseña, $contraseña_encriptada)) {
            session_start();
            $_SESSION['id'] = $id;
            $_SESSION['nombre'] = $nombre;
            $_SESSION['email'] = $email;
            header("Location: index.php");
            exit;
        } else {
            $mensajeError = "<h3>Contraseña incorrecta.</h3>";
        }
    } else {
        $mensajeError = "<h3>Correo electrónico no encontrado.</h3>";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($enlace);
?>

