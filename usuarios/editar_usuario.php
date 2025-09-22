
<?php
session_start();
include("../includes/conexion.php");

$mensajeError = '';
$mensajeExito = '';
$mensajeContrasenaExito = '';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT nombre, apellido_paterno, apellido_materno, email, direccion, fecha_nacimiento, telefono, usuario_tipo FROM usuarios WHERE id = ?";
    $stmt = mysqli_prepare($enlace, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $usuario = mysqli_fetch_assoc($resultado);

        mysqli_stmt_close($stmt);
    } else {
        $mensajeError = 'Error al preparar la consulta de selección: ' . mysqli_error($enlace);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actualizar'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $apellido_paterno = $_POST['apellido_paterno'];
    $apellido_materno = $_POST['apellido_materno'];
    $email = $_POST['email'];
    $direccion = $_POST['direccion'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $telefono = $_POST['telefono'];
    $usuario_tipo = $_POST['usuario_tipo'];

    if (empty($nombre) || empty($apellido_paterno) || empty($email) || empty($usuario_tipo)) {
        $mensajeError = 'Todos los campos marcados con * son obligatorios.';
    } elseif (!in_array($usuario_tipo, ['admin', 'cliente'])) {
        $mensajeError = 'Tipo de usuario no válido.';
    } else {
        $sql = "UPDATE usuarios SET nombre = ?, apellido_paterno = ?, apellido_materno = ?, email = ?, direccion = ?, fecha_nacimiento = ?, telefono = ?, usuario_tipo = ? WHERE id = ?";
        $stmt = mysqli_prepare($enlace, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssssssssi", $nombre, $apellido_paterno, $apellido_materno, $email, $direccion, $fecha_nacimiento, $telefono, $usuario_tipo, $id);
            $ejecutarActualizar = mysqli_stmt_execute($stmt);

            if ($ejecutarActualizar) {
                $mensajeExito = 'Usuario actualizado correctamente.';
            } else {
                $mensajeError = 'Error al actualizar el usuario: ' . mysqli_error($enlace);
            }

            mysqli_stmt_close($stmt);
        } else {
            $mensajeError = 'Error al preparar la consulta de actualización: ' . mysqli_error($enlace);
        }
    }
}

// Cambiar contraseña
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cambiar_contrasena'])) {
    $contrasena_actual = $_POST['contrasena_actual'];
    $contrasena_nueva = $_POST['contrasena_nueva'];
    $contrasena_nueva_confirmar = $_POST['contrasena_nueva_confirmar'];

    if (empty($contrasena_actual) || empty($contrasena_nueva) || empty($contrasena_nueva_confirmar)) {
        $mensajeError = 'Todos los campos para el cambio de contraseña son obligatorios.';
    } elseif ($contrasena_nueva !== $contrasena_nueva_confirmar) {
        $mensajeError = 'La nueva contraseña y su confirmación no coinciden.';
    } else {
        $sql = "SELECT contrasena FROM usuarios WHERE id = ?";
        $stmt = mysqli_prepare($enlace, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $resultado = mysqli_stmt_get_result($stmt);
            $usuario_db = mysqli_fetch_assoc($resultado);

            if (password_verify($contrasena_actual, $usuario_db['contrasena'])) {
                $contrasena_hash = password_hash($contrasena_nueva, PASSWORD_DEFAULT);
                $sql = "UPDATE usuarios SET contrasena = ? WHERE id = ?";
                $stmt = mysqli_prepare($enlace, $sql);

                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "si", $contrasena_hash, $id);
                    $ejecutarActualizarContrasena = mysqli_stmt_execute($stmt);

                    if ($ejecutarActualizarContrasena) {
                        $mensajeContrasenaExito = 'Contraseña cambiada correctamente.';
                    } else {
                        $mensajeError = 'Error al cambiar la contraseña: ' . mysqli_error($enlace);
                    }

                    mysqli_stmt_close($stmt);
                } else {
                    $mensajeError = 'Error al preparar la consulta de actualización de contraseña: ' . mysqli_error($enlace);
                }
            } else {
                $mensajeError = 'La contraseña actual es incorrecta.';
            }

            mysqli_stmt_close($stmt);
        } else {
            $mensajeError = 'Error al preparar la consulta de selección de contraseña: ' . mysqli_error($enlace);
        }
    }
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <style>
        .container-custom {
            max-width: 900px;
            margin: 30px auto;
        }
        .form-label {
            font-weight: bold;
        }
        .error-message, .success-message {
            margin-top: 10px;
        }
        .error-message {
            color: red;
        }
        .success-message {
            color: green;
        }
        .btn-primary-custom {
            background-color: #c7590a;
            border: none;
        }
        .btn-primary-custom:hover {
            background-color: #a74605;
        }
    </style>
</head>
<body>
    <main>
        <?php include("../includes/herader_admin.php"); ?>
        <section>
            <div class="container container-custom">
                <h1 class="text-center my-4">Editar Usuario</h1>

                <?php if (!empty($mensajeError)): ?>
                    <div class="alert alert-danger error-message">
                        <?php echo htmlspecialchars($mensajeError); ?>
                    </div>
                <?php elseif (!empty($mensajeExito)): ?>
                    <div class="alert alert-success success-message">
                        <?php echo htmlspecialchars($mensajeExito); ?>
                    </div>
                <?php elseif (!empty($mensajeContrasenaExito)): ?>
                    <div class="alert alert-success success-message">
                        <?php echo htmlspecialchars($mensajeContrasenaExito); ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($usuario)): ?>
                    <form method="post">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label">Nombre: *</label>
                                <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="apellido_paterno" class="form-label">Apellido Paterno: *</label>
                                <input type="text" name="apellido_paterno" id="apellido_paterno" value="<?php echo htmlspecialchars($usuario['apellido_paterno']); ?>" class="form-control" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="apellido_materno" class="form-label">Apellido Materno:</label>
                                <input type="text" name="apellido_materno" id="apellido_materno" value="<?php echo htmlspecialchars($usuario['apellido_materno']); ?>" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Correo Electrónico: *</label>
                                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" class="form-control" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="direccion" class="form-label">Dirección:</label>
                                <input type="text" name="direccion" id="direccion" value="<?php echo htmlspecialchars($usuario['direccion']); ?>" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento:</label>
                                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo htmlspecialchars($usuario['fecha_nacimiento']); ?>" class="form-control">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="telefono" class="form-label">Teléfono:</label>
                                <input type="text" name="telefono" id="telefono" value="<?php echo htmlspecialchars($usuario['telefono']); ?>" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="usuario_tipo" class="form-label">Tipo de Usuario: *</label>
                                <select name="usuario_tipo" id="usuario_tipo" class="form-select" required>
                                    <option value="admin" <?php if ($usuario['usuario_tipo'] == 'admin') echo 'selected'; ?>>Administrador</option>
                                    <option value="cliente" <?php if ($usuario['usuario_tipo'] == 'cliente') echo 'selected'; ?>>Cliente</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" name="actualizar" class="btn btn-primary btn-primary-custom">
                            <i class="bi bi-save"></i> Actualizar Usuario
                        </button>
                        <a href="ver_usuarios.php" class="btn btn-secondary ms-2">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    </form>

                    <!-- Formulario para cambiar la contraseña -->
                    <hr class="my-4">
                    <h2 class="text-center mb-4">Cambiar Contraseña</h2>

                    <form method="post">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="contrasena_actual" class="form-label">Contraseña Actual: *</label>
                                <input type="password" name="contrasena_actual" id="contrasena_actual" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="contrasena_nueva" class="form-label">Nueva Contraseña: *</label>
                                <input type="password" name="contrasena_nueva" id="contrasena_nueva" class="form-control" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="contrasena_nueva_confirmar" class="form-label">Confirmar Nueva Contraseña: *</label>
                                <input type="password" name="contrasena_nueva_confirmar" id="contrasena_nueva_confirmar" class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" name="cambiar_contrasena" class="btn btn-primary btn-primary-custom">
                            <i class="bi bi-lock"></i> Cambiar Contraseña
                        </button>
                    </form>
                <?php else: ?>
                    <p>Usuario no encontrado.</p>
                <?php endif; ?>
            </div>
        </section>
   
      
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-1wI1L26Yx9DAFiqSihBzKTC7p7Z44iGsMZZtLHKSa2CZ2Arp9TTaH4mXgZy9K29c" crossorigin="anonymous"></script>
</body>
</html>
