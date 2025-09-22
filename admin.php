<?php
session_start();
include("includes/conexion.php");

$mensajeError = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $contraseña = $_POST['contraseña'];

    if (empty($email) || empty($contraseña)) {
        $mensajeError = 'Por favor, ingresa tu correo electrónico y contraseña.';
    } else {
        // Buscar el usuario en la base de datos
        $sql = "SELECT id, contraseña, usuario_tipo FROM usuarios WHERE email = ?";
        $stmt = mysqli_prepare($enlace, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        
        if (mysqli_stmt_num_rows($stmt) > 0) {
            mysqli_stmt_bind_result($stmt, $id, $contraseña_hash, $usuario_tipo);
            mysqli_stmt_fetch($stmt);
            
            // Verificar la contraseña
            if (password_verify($contraseña, $contraseña_hash)) {
                $_SESSION['id_usuario'] = $id;
                $_SESSION['usuario_tipo'] = $usuario_tipo;

                if ($usuario_tipo === 'admin') {
                    header('Location: dashboard.php');
                } else {
                    header('Location: index.php');
                }
                exit;
            } else {
                $mensajeError = 'Correo electrónico o contraseña incorrectos.';
            }
        } else {
            $mensajeError = 'Correo electrónico no registrado.';
        }
        
        mysqli_stmt_close($stmt);
    }

    mysqli_close($enlace);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio de Sesión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Estilos adicionales -->
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <main class="container d-flex justify-content-center align-items-center min-vh-100">
        <section class="row w-100">
            <div class="col-md-6 col-lg-4 mx-auto">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h1 class="card-title text-center mb-4">Iniciar Sesión</h1>
                        
                        <!-- Imagen dentro del formulario -->
                        <div class="text-center mb-4">
                            <img src="fpdf/admin.png" alt="Admin Logo" class="img-fluid rounded-circle" style="width: 120px; height: 120px;">
                        </div>

                        <?php if (!empty($mensajeError)): ?>
                            <div class="alert alert-danger">
                                <?php echo htmlspecialchars($mensajeError); ?>
                            </div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo Administrativo</label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="Ingrese su correo electrónico" required>
                            </div>

                            <div class="mb-3 position-relative">
                                <label for="contraseña" class="form-label top-50 ">Contraseña</label>
                                <input type="password" name="contraseña" id="contraseña" class="form-control top-50 " placeholder="Ingrese su contraseña" required>
                             <!-- Ícono para mostrar/ocultar contraseña -->
                                <i id="togglePassword" class="bi bi-eye position-absolute top-50 end-0 translate-middle-y pe-2 cursor-pointer"></i>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>
                        </form>
                        <ul class="nav justify-content-end mt-3">
                            <li class="nav-item">
                                <a class="nav-link fs-5 text-primary " aria-current="page" href="login.php">Regresar</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#contraseña');

            togglePassword.addEventListener('click', function (e) {
                // Alternar entre mostrar y ocultar la contraseña
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);

                // Alternar el ícono entre ojo y ojo tachado
                this.classList.toggle('bi-eye');
                this.classList.toggle('bi-eye-slash');
            });
        });
    </script>

</body>
</html>
