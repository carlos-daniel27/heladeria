<!DOCTYPE html>
<html lang="es">
<?php include("includes/head.php"); ?>
<body>
    <?php include("includes/header.php"); ?>

    <?php
    include("includes/conexion.php");

    if (!isset($_SESSION['id'])) {
        header("Location: login.php");
        exit();
    }

    $usuario_id = $_SESSION['id'];
    $mensajeError = '';
    $mensajeExito = '';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Actualización del perfil del usuario
        if (isset($_POST['actualizar'])) {
            $nuevo_nombre = $_POST['nombre'] ?? '';
            $nuevo_email = $_POST['email'] ?? '';
            $nueva_direccion = $_POST['direccion'] ?? '';
            $nueva_fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';
            $nuevo_telefono = $_POST['telefono'] ?? '';

            // Validar datos del formulario
            if (empty($nuevo_nombre) || empty($nuevo_email) || empty($nueva_direccion) || empty($nueva_fecha_nacimiento) || empty($nuevo_telefono)) {
                $mensajeError = 'Todos los campos son obligatorios.';
            } else {
                // Actualizar datos en la base de datos
                $sqlUpdate = "UPDATE usuarios SET nombre = ?, email = ?, direccion = ?, fecha_nacimiento = ?, telefono = ? WHERE id = ?";
                $stmt = mysqli_prepare($enlace, $sqlUpdate);
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, 'sssssi', $nuevo_nombre, $nuevo_email, $nueva_direccion, $nueva_fecha_nacimiento, $nuevo_telefono, $usuario_id);
                    if (mysqli_stmt_execute($stmt)) {
                        $mensajeExito = 'Perfil actualizado exitosamente.';
                    } else {
                        $mensajeError = 'Error al actualizar el perfil: ' . mysqli_error($enlace);
                    }
                    mysqli_stmt_close($stmt);
                } else {
                    $mensajeError = 'Error en la consulta SQL: ' . mysqli_error($enlace);
                }
            }
        }
    }

    // Consultar los datos del usuario
    $sql = "SELECT nombre, email, direccion, fecha_nacimiento, telefono FROM usuarios WHERE id = ?";
    $stmt = mysqli_prepare($enlace, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $usuario_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $nombre, $email, $direccion, $fecha_nacimiento, $telefono);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
    } else {
        $mensajeError = 'Error en la consulta SQL: ' . mysqli_error($enlace);
    }

    mysqli_close($enlace);
    ?>

    <main>
        <!-- Mensaje de error o éxito -->
        <section class="container my-5">
            <?php if ($mensajeError): ?>
                <br><br><br><br>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($mensajeError); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if ($mensajeExito): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($mensajeExito); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Formulario de actualización de perfil -->
            <div class="card p-4 shadow-sm rounded">
                <br><br><br><br>
                <h2 class="text-center mb-4">Actualizar Datos</h2>
                <form action="actualizar_perfil.php" method="post">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo Electrónico:</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección:</label>
                        <input type="text" id="direccion" name="direccion" value="<?php echo htmlspecialchars($direccion); ?>" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento:</label>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo htmlspecialchars($fecha_nacimiento); ?>" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono:</label>
                        <input type="text" id="telefono" name="telefono" value="<?php echo htmlspecialchars($telefono); ?>" class="form-control" required>
                    </div>

                    <button type="submit" name="actualizar" class="btn btn-primary w-100 mb-2">Actualizar</button>
                    <a href="perfil.php" class="btn btn-secondary w-100">Regresar</a>
                </form>
            </div>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.1/js/bootstrap.bundle.min.js"></script>
    <script src="path/to/your/custom.js"></script> <!-- Actualiza la ruta a tu archivo JS -->
</body>
</html>
