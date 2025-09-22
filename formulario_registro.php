<?php
include("includes/conexion.php");

$mensajeError = '';
$mensajeExito = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registro'])) {
    // ReCAPTCHA
    $recaptchaSecret = '6LfwTPspAAAAALU5-hFZzUoj4XEkBNSeODFsSHam'; 
    $recaptchaResponse = $_POST['g-recaptcha-response'];

    $recaptchaUrl = 'https://www.google.com/recaptcha/api/siteverify';
    $recaptcha = file_get_contents($recaptchaUrl . '?secret=' . $recaptchaSecret . '&response=' . $recaptchaResponse);
    $recaptchaData = json_decode($recaptcha);

    if (!isset($recaptchaData->success) || !$recaptchaData->success) {
        $mensajeError = "<div class='alert alert-danger'>Error: Por favor, completa el reCAPTCHA correctamente.</div>";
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
            $mensajeError = "<div class='alert alert-danger'>Todos los campos marcados con <span class='text-danger'>*</span> son obligatorios.</div>";
        } else {
            // Verificar si el correo electrónico ya está registrado
            $sql = "SELECT id FROM usuarios WHERE email = ?";
            $stmt = mysqli_prepare($enlace, $sql);
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {
                $mensajeError = "<div class='alert alert-danger'>El correo electrónico ya está registrado.</div>";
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
                    $mensajeExito = "<div class='alert alert-success'>¡Te has inscrito correctamente!</div>";
                } else {
                    $mensajeError = "<div class='alert alert-danger'>¡Ups, ha ocurrido un error al registrar!</div>";
                }

                mysqli_stmt_close($stmt);
            }
        }
    }
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">

<?php include("includes/head.php"); ?>

<body>
    <?php include("includes/header.php"); ?>

    <main>
    <br><br>
        <section class="container my-5">
            
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card shadow-sm p-4 rounded">
                        <br><br><br>
                        <h1 class="text-center mb-4 text-primary">Formulario de Registro</h1>
                        <?php
                        // Mostrar mensajes de error y éxito
                        if (!empty($mensajeError)) {
                            echo $mensajeError;
                        }
                        if (!empty($mensajeExito)) {
                            echo $mensajeExito;
                        }
                        ?>
                        <form method="post">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                                <input type="text" name="nombre" id="nombre" placeholder="Nombre" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="apellido_paterno" class="form-label">Apellido Paterno <span class="text-danger">*</span></label>
                                <input type="text" name="apellido_paterno" id="apellido_paterno" placeholder="Apellido Paterno" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="apellido_materno" class="form-label">Apellido Materno</label>
                                <input type="text" name="apellido_materno" id="apellido_materno" placeholder="Apellido Materno" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo Electrónico <span class="text-danger">*</span></label>
                                <input type="email" name="email" id="email" placeholder="Correo electrónico" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="contraseña" class="form-label">Contraseña <span class="text-danger">*</span></label>
                                <input type="password" name="contraseña" id="contraseña" placeholder="Contraseña" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="direccion" class="form-label">Dirección</label>
                                <input type="text" name="direccion" id="direccion" placeholder="Dirección" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="text" name="telefono" id="telefono" placeholder="Teléfono" class="form-control">
                            </div>

                            <input type="hidden" name="usuario_tipo" value="cliente">

                            <div class="mb-4">
                                <div class="g-recaptcha" data-sitekey="6LfwTPspAAAAAKzWqCGe5jKb0M_U7ikI7QADQJkJ"></div>
                            </div>

                            <button type="submit" name="registro" class="btn btn-primary w-100 mb-2">Registrar</button>
                            <button type="reset" class="btn btn-secondary w-100 mb-3">Reset</button>
                            <a href="login.php" class="btn btn-link w-100 text-center">Iniciar sesión</a>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.1/js/bootstrap.bundle.min.js"></script>
    <!-- Google reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</body>
</html>
