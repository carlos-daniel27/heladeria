<!DOCTYPE html>
<html lang="es">
<?php include("includes/head.php"); ?>
<body>
    <?php include("includes/header.php"); ?>



    
    <?php
    include("includes/conexion.php");

    // Consultar todos los comentarios desde la base de datos
    $sqlComentarios = "
        SELECT p.id AS id_producto, p.nombre AS nombre_producto, u.nombre AS nombre_usuario, o.comentario, o.fecha_opinion
        FROM opiniones_productos o
        JOIN productos p ON o.id_producto = p.id
        JOIN usuarios u ON o.id_usuario = u.id
        ORDER BY o.fecha_opinion DESC
    ";
    $stmt = mysqli_prepare($enlace, $sqlComentarios);
    if ($stmt) {
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $id_producto, $nombre_producto, $nombre_usuario, $comentario, $fecha_opinion);

        $comentarios = [];
        while (mysqli_stmt_fetch($stmt)) {
            $comentarios[] = [
                'id_producto' => $id_producto,
                'nombre_producto' => $nombre_producto,
                'nombre' => $nombre_usuario,
                'comentario' => $comentario,
                'fecha' => $fecha_opinion,
            ];
        }
        mysqli_stmt_close($stmt);
    } else {
        die('Error en la consulta SQL: ' . mysqli_error($enlace));
    }

    mysqli_close($enlace);
    ?>

    <main>
        <section class="container my-5">
            <br><br><b><br></b>
            <h2 class="mb-4">Todos los comentarios</h2>

            <!-- Mostrar los comentarios -->
            <?php if (!empty($comentarios)): ?>
                <div class="list-group">
                    <?php foreach ($comentarios as $comentario): ?>
                        <div class="list-group-item mb-3 p-3 border rounded shadow-sm">
                            <h5 class="mb-1"><?php echo htmlspecialchars($comentario['nombre_producto']); ?></h5>
                            <h6 class="mb-2 text-muted"><?php echo htmlspecialchars($comentario['nombre']); ?> - <?php echo htmlspecialchars($comentario['fecha']); ?></h6>
                            <p class="mb-0"><?php echo nl2br(htmlspecialchars($comentario['comentario'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-center mt-4">No hay comentarios en este momento.</p>
            <?php endif; ?>

            <!-- Enlace para ir a añadir un nuevo comentario -->
            <?php if (isset($_SESSION['id'])): ?>
                <div class="text-center mt-4">
                    <a href="comentarios.php" class="btn btn-primary">Deja tu Comentario</a>
                </div>
            <?php else: ?>
                <p class="text-center mt-4"><a href="login.php">Inicia sesión</a> para añadir un comentario.</p>
            <?php endif; ?>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
<style>
    .comentarios {
    margin-top: 20px;
}

.comentario-caja {
    padding: 15px;
    border: 1px solid #ddd;
    border-radius: 0.375rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.comentario-info {
    margin-bottom: 10px;
}

.comentario-producto {
    font-weight: bold;
}

.comentario-nombre {
    color: #6c757d;
}

.comentario-fecha {
    font-size: 0.875rem;
    color: #6c757d;
}

.comentario-texto {
    white-space: pre-wrap;
}

</style>