<?php

include("includes/conexion.php");


$mensajeError = '';

//
if (isset($_POST['iniciar_sesion'])) {
    $email = $_POST['email'];
    $contraseña = $_POST['contraseña'];

    // Validar campos vacíos
    if (empty($email) || empty($contraseña)) {
        $mensajeError = 'Por favor, completa todos los campos.';
    } else {
        $stmt = $pdo->prepare("SELECT id, nombre, usuario_tipo, contraseña FROM usuarios WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($contraseña, $usuario['contraseña'])) {
           
            session_start();
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_tipo'] = $usuario['usuario_tipo'];

            if ($usuario['usuario_tipo'] === 'admin') {
                header('Location: dashboard.php');
                exit();
            } else {
                header('Location: index.php');
                exit();
            }
        } else {
            $mensajeError = 'Correo electrónico o contraseña incorrectos.';
        }
    }
}



?>