<?php
// Iniciar la sesión y configurar el buffer de salida
ob_start();
session_start();

// Verificar si el carrito existe en la sesión
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

// Función para calcular el subtotal por producto
function calcularSubtotal($precio, $cantidad) {
    return $precio * $cantidad;
}

include("includes/conexion.php");

$mensajeError = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = $_POST['email'];
    $contraseña = $_POST['contraseña'];

    if (!$enlace) {
        die("Conexión fallida: " . mysqli_connect_error());
    }

    $buscarUsuario = "SELECT id, nombre, contraseña FROM usuarios WHERE email = ?";
    $stmt = mysqli_prepare($enlace, $buscarUsuario);
    if ($stmt === false) {
        die("Error en la preparación de la consulta: " . mysqli_error($enlace));
    }
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $id, $nombre, $contraseña_encriptada);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        mysqli_stmt_fetch($stmt);
        if (password_verify($contraseña, $contraseña_encriptada)) {
            $_SESSION['id'] = $id;
            $_SESSION['nombre'] = $nombre;
            $_SESSION['email'] = $email;
            header("Location: index.php");
            exit; // Asegúrate de salir después de la redirección
        } else {
            $mensajeError = "<div class='alert alert-danger' role='alert'>Contraseña incorrecta.</div>";
        }
    } else {
        $mensajeError = "<div class='alert alert-danger' role='alert'>Correo electrónico no encontrado.</div>";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($enlace);

ob_end_flush(); // Asegúrate de que esta llamada esté al final del script
?>

<!DOCTYPE html>
<html lang="es">

<?php include("includes/head.php"); ?>

<body>
    <?php include("includes/header.php"); ?>

    <main>
        <section class="container my-5">
            <br>
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm p-4 rounded">
                        <h1 class="text-center mb-4">Iniciar Sesión</h1>
                        <?php if (!empty($mensajeError)) : ?>
                            <?php echo $mensajeError; ?>
                        <?php endif; ?>
                        <form method="post" action="login.php">
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo Electrónico:</label>
                                <input type="email" name="email" id="email" required placeholder="Correo electrónico" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label for="contraseña" class="form-label">Contraseña:</label>
                                <input type="password" name="contraseña" id="contraseña" required placeholder="Contraseña" class="form-control">
                            </div>
                            <button type="submit" name="login" class="btn btn-primary w-100 mb-2">Iniciar Sesión</button>
                            <button type="reset" class="btn btn-secondary w-100 mb-3">Reset</button>
                            <a href="formulario_registro.php" class="btn btn-link w-100 text-center">Registrarse</a>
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
</body>

</html>
