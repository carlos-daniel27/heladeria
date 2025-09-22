<!DOCTYPE html>
<html lang="es">
<?php include("includes/head.php"); ?>
<body>
    <?php include("includes/header.php"); ?>
    <?php

    include("includes/conexion.php");

    // Verificar si el usuario está autenticado
    if (!isset($_SESSION['id'])) {
        header("Location: login.php");
        exit();
    }

    // Inicializar variables de mensaje
    $mensajeError = $_GET['mensajeError'] ?? '';
    $mensajeExito = $_GET['mensajeExito'] ?? '';

    // Consultar los comentarios del usuario
    $usuario_id = $_SESSION['id'];
    $sqlComentarios = "
        SELECT c.id, c.comentario, p.nombre AS producto_nombre
        FROM opiniones_productos c
        JOIN productos p ON c.id_producto = p.id
        WHERE c.id_usuario = ?
        ORDER BY c.id DESC
    ";
    $stmt = mysqli_prepare($enlace, $sqlComentarios);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'i', $usuario_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $comentarios = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);
    } else {
        $mensajeError = 'Error en la consulta SQL: ' . mysqli_error($enlace);
    }

    mysqli_close($enlace);
    ?>

    <main>
        <section class="container my-5">
            <h2 class="text-center mb-4">Historial de Comentarios</h2>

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

            <!-- Tabla para mostrar los comentarios -->
            <div class="card p-4 shadow-sm rounded">
                <h3 class="text-center mb-4">Tus Comentarios</h3>
                <?php if (empty($comentarios)): ?>
                    <p class="text-center">No tienes comentarios aún.</p>
                <?php else: ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Comentario</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($comentarios as $comentario): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($comentario['producto_nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($comentario['comentario']); ?></td>
                                    <td>
                                        <a href="eliminar_comentario.php?id=<?php echo $comentario['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que quieres eliminar este comentario?')">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </section>
        <section>
        <h2 class="text-center mb-4">Historial de compras</h2>
        

        </section>
    </main>

    <?php include("includes/footer.php"); ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.1/js/bootstrap.bundle.min.js"></script>
    <script src="path/to/your/custom.js"></script> <!-- Actualiza la ruta a tu archivo JS -->
</body>
</html>
