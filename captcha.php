<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registro'])) {
    // Verifica si se ha enviado el formulario y el reCAPTCHA ha sido completado
    $recaptcha_secret = '6LfwTPspAAAAAKzWqCGe5jKb0M_U7ikI7QADQJkJ'; // Aquí debes colocar tu clave secreta de reCAPTCHA
    $recaptcha_response = $_POST['g-recaptcha-response'];

    // Haces la verificación con la API de Google
    $url = 'https://www.google.com/recaptcha/api/siteverify';
    $data = array(
        'secret' => $recaptcha_secret,
        'response' => $recaptcha_response
    );

    $options = array(
        'http' => array (
            'method' => 'POST',
            'content' => http_build_query($data),
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n"
        )
    );

    $context = stream_context_create($options);
    $verify = file_get_contents($url, false, $context);
    $captcha_success = json_decode($verify);

    if ($captcha_success && $captcha_success->success) {
        // El reCAPTCHA ha sido completado correctamente, procedemos a insertar en la base de datos
        // Incluir el archivo de conexión a la base de datos
        include("includes/conexion.php");

        // Obtener los datos del formulario
        $nombre = $_POST['nombre'];
        $apellido_paterno = $_POST['apellido_paterno'];
        $apellido_materno = $_POST['apellido_materno'];
        $email = $_POST['email'];
        $contraseña = $_POST['contraseña'];
        $dirección = $_POST['dirección'];
        $fecha_nacimiento = $_POST['fecha_nacimiento'];
        $teléfono = $_POST['teléfono'];

        // Preparar la consulta SQL para insertar datos
        $insertarDatos = "INSERT INTO usuarios (nombre, apellido_paterno, apellido_materno, email, contraseña, dirección, fecha_nacimiento, teléfono) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        // Preparar la consulta
        $stmt = mysqli_prepare($enlace, $insertarDatos);

        // Vincular parámetros
        mysqli_stmt_bind_param($stmt, "ssssssss", $nombre, $apellido_paterno, $apellido_materno, $email, $contraseña, $dirección, $fecha_nacimiento, $teléfono);

        // Ejecutar la consulta
        $ejecutarInsertar = mysqli_stmt_execute($stmt);

        if ($ejecutarInsertar) {
            echo "<h3>¡Te has inscrito correctamente!</h3>";
        } else {
            echo "<h3>¡Ups ha ocurrido un error al registrarte!</h3>";
        }

        // Cerrar la consulta preparada
        mysqli_stmt_close($stmt);

        // Cerrar la conexión a la base de datos
        mysqli_close($enlace);

    } else {
        echo "Por favor completa el reCAPTCHA.";
    }
}
?>
