<!DOCTYPE html>
<html lang="es">
<?php include("includes/head.php"); ?>
<body>
    <?php include("includes/header.php"); ?>
    <?php

    include("includes/conexion.php");

    // Inicializar variables de mensaje
    $mensajeError = '';
    $mensajeExito = '';

    // Verificar si el usuario está autenticado
    if (!isset($_SESSION['id'])) {
        header("Location: login.php");
        exit();
    }

    // Procesar el formulario de comentario
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id_producto = $_POST['id_producto'] ?? 0;
        $comentario = $_POST['comentario'] ?? '';

        // Validar datos del formulario
        if ($id_producto <= 0) {
            $mensajeError = 'Selecciona un producto válido.';
        } elseif (empty($comentario)) {
            $mensajeError = 'El comentario no puede estar vacío.';
        } else {
            $usuario_id = $_SESSION['id'];
            $sqlInsert = "INSERT INTO opiniones_productos (id_producto, id_usuario, comentario) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($enlace, $sqlInsert);
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'iis', $id_producto, $usuario_id, $comentario);
                if (mysqli_stmt_execute($stmt)) {
                    $mensajeExito = 'Tu comentario ha sido enviado exitosamente.';
                } else {
                    $mensajeError = 'Error al enviar el comentario: ' . mysqli_error($enlace);
                }
                mysqli_stmt_close($stmt);
            } else {
                $mensajeError = 'Error en la consulta SQL: ' . mysqli_error($enlace);
            }
        }
    }

    // Consultar todos los productos para el formulario
    $sqlProductos = "SELECT id, nombre FROM productos ORDER BY nombre";
    $result = mysqli_query($enlace, $sqlProductos);
    $productos = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $productos[] = $row;
    }

    mysqli_close($enlace);
    ?>

    <main>
        <section class="container my-5">
            <h2 class="text-center mb-4">Añadir Comentario</h2>

            <!-- Mensaje de error o éxito -->
            <?php if ($mensajeError): ?>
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

            <!-- Formulario para añadir un nuevo comentario -->
            <div class="card p-4 shadow-sm rounded">
                <h3 class="text-center mb-4">Deja tu Comentario</h3>
                <form action="comentarios.php" method="post">
                    <div class="mb-3">
                        <label for="id_producto" class="form-label">Selecciona el Producto:</label>
                        <select id="id_producto" name="id_producto" class="form-select" required>
                            <option value="">Seleccionar producto</option>
                            <?php foreach ($productos as $producto): ?>
                                <option value="<?php echo htmlspecialchars($producto['id']); ?>"><?php echo htmlspecialchars($producto['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="comentario" class="form-label">Comentario:</label>
                        <textarea id="comentario" name="comentario" class="form-control" rows="4" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-2">Enviar Comentario</button>
                    <a href="ver_comentario.php" class="btn btn-secondary w-100">Ver Comentarios</a>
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
