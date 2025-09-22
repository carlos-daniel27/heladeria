<?php
include("includes/conexion.php");

// Verificar si el usuario está autenticado
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Inicializar variables de mensaje
$mensajeError = '';
$mensajeExito = '';

// Obtener ID del comentario desde la URL
$idComentario = $_GET['id'] ?? 0;

// Procesar el formulario de edición
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $comentario = $_POST['comentario'] ?? '';

    // Validar datos del formulario
    if (empty($comentario)) {
        $mensajeError = 'El comentario no puede estar vacío.';
    } else {
        $sqlUpdate = "UPDATE opiniones_productos SET comentario = ? WHERE id = ? AND id_usuario = ?";
        $stmt = mysqli_prepare($enlace, $sqlUpdate);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'sii', $comentario, $idComentario, $_SESSION['id']);
            if (mysqli_stmt_execute($stmt)) {
                $mensajeExito = 'Tu comentario ha sido actualizado exitosamente.';
            } else {
                $mensajeError = 'Error al actualizar el comentario: ' . mysqli_error($enlace);
            }
            mysqli_stmt_close($stmt);
        } else {
            $mensajeError = 'Error en la consulta SQL: ' . mysqli_error($enlace);
        }
    }
}

// Consultar el comentario para editar
$sqlComentario = "SELECT comentario FROM opiniones_productos WHERE id = ? AND id_usuario = ?";
$stmt = mysqli_prepare($enlace, $sqlComentario);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'ii', $idComentario, $_SESSION['id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $comentarioData = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$comentarioData) {
        $mensajeError = 'No se encontró el comentario o no tienes permiso para editarlo.';
    }
} else {
    $mensajeError = 'Error en la consulta SQL: ' . mysqli_error($enlace);
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">
<?php include("includes/head.php"); ?>
<body>
    <?php include("includes/header.php"); ?>

    <main>
        <section class="container my-5">
            <h2 class="text-center mb-4">Editar Comentario</h2>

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

            <?php if ($comentarioData): ?>
                <div class="card p-4 shadow-sm rounded">
                    <form action="editar_comentario.php?id=<?php echo $idComentario; ?>" method="post">
                        <div class="form-group mb-3">
                            <label for="comentario">Comentario:</label>
                            <textarea id="comentario" name="comentario" rows="4" class="form-control" required><?php echo htmlspecialchars($comentarioData['comentario']); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Actualizar Comentario</button>
                    </form>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.1/js/bootstrap.bundle.min.js"></script>
</body>
</html>
