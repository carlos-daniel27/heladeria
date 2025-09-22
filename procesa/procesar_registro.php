<?php
include("includes/conexion.php");

$mensajeError = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registro'])) {
    // ReCAPTCHA
    $recaptchaSecret = '6LfwTPspAAAAALU5-hFZzUoj4XEkBNSeODFsSHam'; 
    $recaptchaResponse = $_POST['g-recaptcha-response'];

    $recaptchaUrl = 'https://www.google.com/recaptcha/api/siteverify';
    $recaptcha = file_get_contents($recaptchaUrl . '?secret=' . $recaptchaSecret . '&response=' . $recaptchaResponse);
    $recaptchaData = json_decode($recaptcha);

    if (!isset($recaptchaData->success) || !$recaptchaData->success) {
        $mensajeError = "<h3>Error: Por favor, completa el reCAPTCHA correctamente.</h3>";
    } else {
        // Datos del formulario
        $nombre = $_POST['nombre'];
        $apellido_paterno = $_POST['apellido_paterno'];
        $apellido_materno = $_POST['apellido_materno'];
        $email = $_POST['email'];
        $contraseña = $_POST['contraseña'];
        $direccion = $_POST['direccion'];
        $fecha_nacimiento = $_POST['fecha_nacimiento'];
        $telefono = $_POST['telefono'];

        // Forzar el tipo de usuario a "cliente"
        $usuario_tipo = 'cliente';

        // Validación de datos
        if (empty($nombre) || empty($apellido_paterno) || empty($email) || empty($contraseña) || empty($usuario_tipo)) {
            $mensajeError = "<h3>Todos los campos marcados con * son obligatorios.</h3>";
        } else {
            // Verificar si el correo electrónico ya está registrado
            $sql = "SELECT id FROM usuarios WHERE email = ?";
            $stmt = mysqli_prepare($enlace, $sql);
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {
                $mensajeError = "<h3>El correo electrónico ya está registrado.</h3>";
            } else {
                // Encriptar la contraseña
                $contraseña_encriptada = password_hash($contraseña, PASSWORD_DEFAULT);

                // Insertar nuevo usuario
                $insertarDatos = "INSERT INTO usuarios (nombre, apellido_paterno, apellido_materno, email, contraseña, direccion, fecha_nacimiento, telefono, usuario_tipo) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($enlace, $insertarDatos);
                mysqli_stmt_bind_param($stmt, "sssssssss", $nombre, $apellido_paterno, $apellido_materno, $email, $contraseña_encriptada, $direccion, $fecha_nacimiento, $telefono, $usuario_tipo);
                $ejecutarInsertar = mysqli_stmt_execute($stmt);

                if ($ejecutarInsertar) {
                    echo "<h3>¡Te has inscrito correctamente!</h3>";
                } else {
                    $mensajeError = "<h3>¡Ups ha ocurrido un error al registrar!</h3>";
                }

                mysqli_stmt_close($stmt);
            }
        }
    }
}

mysqli_close($enlace);
?>
