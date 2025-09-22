<?php
session_start();
include("../includes/conexion.php");

$mensajeError = '';
$mensajeExito = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['crear'])) {
    $nombre = $_POST['nombre'];
    $apellido_paterno = $_POST['apellido_paterno'];
    $apellido_materno = $_POST['apellido_materno'];
    $email = $_POST['email'];
    $contraseña = $_POST['contraseña'];
    $direccion = $_POST['direccion'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $telefono = $_POST['telefono'];
    $usuario_tipo = $_POST['usuario_tipo'];

    // Validación básica
    if (empty($nombre) || empty($apellido_paterno) || empty($email) || empty($contraseña) || empty($usuario_tipo)) {
        $mensajeError = 'Todos los campos marcados con * son obligatorios.';
    } elseif (!in_array($usuario_tipo, ['admin', 'cliente'])) {
        $mensajeError = 'Tipo de usuario no válido.';
    } else {
        // Verificar si el correo electrónico ya está registrado
        $sql = "SELECT id FROM usuarios WHERE email = ?";
        $stmtVerificar = mysqli_prepare($enlace, $sql);

        if ($stmtVerificar === false) {
            $mensajeError = 'Error al preparar la consulta de verificación: ' . mysqli_error($enlace);
        } else {
            mysqli_stmt_bind_param($stmtVerificar, "s", $email);
            mysqli_stmt_execute($stmtVerificar);
            mysqli_stmt_store_result($stmtVerificar);

            if (mysqli_stmt_num_rows($stmtVerificar) > 0) {
                $mensajeError = 'El correo electrónico ya está registrado.';
            } else {
                $contraseña_encriptada = password_hash($contraseña, PASSWORD_DEFAULT);
                $insertarDatos = "INSERT INTO usuarios (nombre, apellido_paterno, apellido_materno, email, contraseña, direccion, fecha_nacimiento, telefono, usuario_tipo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmtInsertar = mysqli_prepare($enlace, $insertarDatos);

                if ($stmtInsertar === false) {
                    $mensajeError = 'Error al preparar la consulta de inserción: ' . mysqli_error($enlace);
                } else {
                    mysqli_stmt_bind_param($stmtInsertar, "sssssssss", $nombre, $apellido_paterno, $apellido_materno, $email, $contraseña_encriptada, $direccion, $fecha_nacimiento, $telefono, $usuario_tipo);
                    $ejecutarInsertar = mysqli_stmt_execute($stmtInsertar);

                    if ($ejecutarInsertar) {
                        $mensajeExito = 'Usuario creado correctamente.';
                    } else {
                        $mensajeError = 'Error al crear el usuario: ' . mysqli_error($enlace);
                    }

                    mysqli_stmt_close($stmtInsertar);
                }
            }

            mysqli_stmt_close($stmtVerificar);
        }
    }
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Nuevo Usuario</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
</head>
<body>

    <main class="container my-5">
        <?php include("../includes/herader_admin.php"); ?>

        <section class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card shadow-lg border-light">
                    <div class="card-body p-4">
                        <h1 class="card-title text-center mb-4">Crear Nuevo Usuario</h1>

                        <?php if (!empty($mensajeError)): ?>
                            <div class="alert alert-danger">
                                <?php echo htmlspecialchars($mensajeError); ?>
                            </div>
                        <?php elseif (!empty($mensajeExito)): ?>
                            <div class="alert alert-success">
                                <?php echo htmlspecialchars($mensajeExito); ?>
                            </div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="nombre" class="form-label">Nombre: *</label>
                                    <input type="text" name="nombre" id="nombre" value="<?php if (isset($_POST['nombre'])) echo htmlspecialchars($_POST['nombre']); ?>" class="form-control" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="apellido_paterno" class="form-label">Apellido Paterno: *</label>
                                    <input type="text" name="apellido_paterno" id="apellido_paterno" value="<?php if (isset($_POST['apellido_paterno'])) echo htmlspecialchars($_POST['apellido_paterno']); ?>" class="form-control" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="apellido_materno" class="form-label">Apellido Materno:</label>
                                    <input type="text" name="apellido_materno" id="apellido_materno" value="<?php if (isset($_POST['apellido_materno'])) echo htmlspecialchars($_POST['apellido_materno']); ?>" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label">Correo Electrónico: *</label>
                                    <input type="email" name="email" id="email" value="<?php if (isset($_POST['email'])) echo htmlspecialchars($_POST['email']); ?>" class="form-control" required>
                                </div>
                            </div>

                            <div class="row mb-3 position-relative">
                                <div class="col-md-6">
                                    <label for="contraseña" class="form-label">Contraseña: *</label>
                                    <input type="password" name="contraseña" id="contraseña" class="form-control" required>
                                    <i id="togglePassword" class="bi bi-eye position-absolute top-50 end-0 translate-middle-y pe-3 cursor-pointer"></i>
                                </div>

                                <div class="col-md-6">
                                    <label for="telefono" class="form-label">Teléfono:</label>
                                    <input type="text" name="telefono" id="telefono" value="<?php if (isset($_POST['telefono'])) echo htmlspecialchars($_POST['telefono']); ?>" class="form-control">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="direccion" class="form-label">Dirección:</label>
                                    <input type="text" name="direccion" id="direccion" value="<?php if (isset($_POST['direccion'])) echo htmlspecialchars($_POST['direccion']); ?>" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento:</label>
                                    <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php if (isset($_POST['fecha_nacimiento'])) echo htmlspecialchars($_POST['fecha_nacimiento']); ?>" class="form-control">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <label for="usuario_tipo" class="form-label">Tipo de Usuario: *</label>
                                    <select name="usuario_tipo" id="usuario_tipo" class="form-select" required>
                                        <option value="">Seleccionar Tipo de Usuario</option>
                                        <option value="admin" <?php if (isset($_POST['usuario_tipo']) && $_POST['usuario_tipo'] == 'admin') echo 'selected'; ?>>Administrador</option>
                                        <option value="cliente" <?php if (isset($_POST['usuario_tipo']) && $_POST['usuario_tipo'] == 'cliente') echo 'selected'; ?>>Cliente</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit" name="crear" class="btn btn-primary w-100">Crear Usuario</button>
                            <a href="ver_usuarios.php" class="d-block text-center mt-3 text-decoration-none text-primary">Ver Usuarios</a>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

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
