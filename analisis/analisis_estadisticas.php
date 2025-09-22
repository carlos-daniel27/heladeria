<?php
session_start();
include("../includes/conexion.php");

// Iniciar variables para almacenar estadísticas
$usuariosRegistrados = [];
$productosComprados = [];
$comentariosPorFecha = [];
$usuariosDatos = [];
$totalVentas = 0; // Nueva variable para almacenar el total de ventas
$totalComentarios = 0; // Nueva variable para almacenar el total de comentarios

// Inicializar mensaje de error
$mensajeError = '';

// Obtener cantidad de usuarios registrados por fecha
$sqlUsuarios = "SELECT DATE(fecha_registro) AS fecha, COUNT(*) AS cantidad FROM usuarios GROUP BY DATE(fecha_registro)";
$resultadoUsuarios = mysqli_query($enlace, $sqlUsuarios);
if ($resultadoUsuarios) {
    while ($fila = mysqli_fetch_assoc($resultadoUsuarios)) {
        $usuariosRegistrados[] = $fila;
    }
} else {
    $mensajeError = 'Error al recuperar la cantidad de usuarios registrados: ' . mysqli_error($enlace);
}

// Obtener cantidad de productos comprados por fecha, total de ventas y nombre del usuario
$sqlProductos = "
    SELECT 
        DATE(p.fecha_pedido) AS fecha, 
        SUM(dp.cantidad) AS cantidad,
        SUM(dp.subtotal) AS total_ventas,
        COUNT(DISTINCT p.id_usuario) AS usuarios_que_compraron,
        GROUP_CONCAT(DISTINCT u.nombre SEPARATOR ', ') AS nombres_usuarios
    FROM pedidos p 
    INNER JOIN detalle_pedidos dp ON p.id = dp.id_pedido 
    INNER JOIN usuarios u ON p.id_usuario = u.id
    GROUP BY DATE(p.fecha_pedido)";
$resultadoProductos = mysqli_query($enlace, $sqlProductos);
if ($resultadoProductos) {
    while ($fila = mysqli_fetch_assoc($resultadoProductos)) {
        $productosComprados[] = $fila;
        $totalVentas += $fila['total_ventas'];
    }
} else {
    $mensajeError = 'Error al recuperar la cantidad de productos comprados: ' . mysqli_error($enlace);
}

// Obtener cantidad de comentarios por fecha
$sqlComentarios = "SELECT DATE(fecha_opinion) AS fecha, COUNT(*) AS cantidad FROM opiniones_productos GROUP BY DATE(fecha_opinion)";
$resultadoComentarios = mysqli_query($enlace, $sqlComentarios);
if ($resultadoComentarios) {
    while ($fila = mysqli_fetch_assoc($resultadoComentarios)) {
        $comentariosPorFecha[] = $fila;
        $totalComentarios += $fila['cantidad'];
    }
} else {
    $mensajeError = 'Error al recuperar la cantidad de comentarios: ' . mysqli_error($enlace);
}

// Obtener datos de usuarios (nombre, correo)
$sqlUsuariosDatos = "SELECT nombre, email FROM usuarios";
$resultadoUsuariosDatos = mysqli_query($enlace, $sqlUsuariosDatos);
if ($resultadoUsuariosDatos) {
    while ($fila = mysqli_fetch_assoc($resultadoUsuariosDatos)) {
        $usuariosDatos[] = $fila;
    }
} else {
    $mensajeError = 'Error al recuperar los datos de usuarios: ' . mysqli_error($enlace);
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análisis Estadístico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <style>
        .container-custom {
            max-width: 900px;
            margin: 30px auto;
        }
        .aaa{
            margin-left: 350px;
            max-width: 1000px;
            margin-bottom: 100px;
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
        .forms-table th, .forms-table td {
            text-align: center;
        }
    </style>
</head>
<body>
    <main>
        <?php include("../includes/herader_admin.php"); ?>
        <section class="aaa">
            <div class="container container-custom">
                <h1 class="text-center my-4">Análisis Estadístico</h1>
                <div class="text-center mt-4">
                    <a href="../fpdf/generar_informe_personalizado.php" class="btn btn-primary btn-primary-custom" target="_blank">
                        <i class="bi bi-house-door"></i> generar reporte
                    </a>
                </div>
            </div>

                <?php if (!empty($mensajeError)): ?>
                    <div class="alert alert-danger error-message">
                        <?php echo htmlspecialchars($mensajeError); ?>
                    </div>
                <?php endif; ?>

                <h2 class="mt-4 mb-3">Cantidad de Usuarios Registrados por Fecha</h2>
                <?php if (!empty($usuariosRegistrados)): ?>
                    <table class="table table-striped table-bordered forms-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Cantidad de Usuarios</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuariosRegistrados as $registro): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($registro['fecha']); ?></td>
                                    <td><?php echo htmlspecialchars($registro['cantidad']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No se encontraron registros de usuarios.</p>
                <?php endif; ?>

                <h2 class="mt-4 mb-3">Datos de Usuarios</h2>
                <?php if (!empty($usuariosDatos)): ?>
                    <table class="table table-striped table-bordered forms-table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuariosDatos as $usuario): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No se encontraron datos de usuarios.</p>
                <?php endif; ?>

                <h2 class="mt-4 mb-3">Cantidad de Productos Comprados por Fecha</h2>
                <?php if (!empty($productosComprados)): ?>
                    <table class="table table-striped table-bordered forms-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Cantidad de Productos Comprados</th>
                                <th>Total Ventas</th>
                                <th>Usuarios que Compraron</th>
                                <th>Nombres de Usuarios</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productosComprados as $compra): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($compra['fecha']); ?></td>
                                    <td><?php echo htmlspecialchars($compra['cantidad']); ?></td>
                                    <td><?php echo htmlspecialchars(number_format($compra['total_ventas'], 2, ',', '.')); ?> €</td>
                                    <td><?php echo htmlspecialchars($compra['usuarios_que_compraron']); ?></td>
                                    <td><?php echo htmlspecialchars($compra['nombres_usuarios']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2">Total Ventas</th>
                                <td><?php echo htmlspecialchars(number_format($totalVentas, 2, ',', '.')); ?> €</td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                <?php else: ?>
                    <p>No se encontraron compras de productos.</p>
                <?php endif; ?>

                <h2 class="mt-4 mb-3">Cantidad de Comentarios por Fecha</h2>
                <?php if (!empty($comentariosPorFecha)): ?>
                    <table class="table table-striped table-bordered forms-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Cantidad de Comentarios</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($comentariosPorFecha as $comentario): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($comentario['fecha']); ?></td>
                                    <td><?php echo htmlspecialchars($comentario['cantidad']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Total Comentarios</th>
                                <td><?php echo htmlspecialchars($totalComentarios); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                <?php else: ?>
                    <p>No se encontraron comentarios.</p>
                <?php endif; ?>

            
        </section>
        <?php include("../includes/a_footer.php"); ?>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-1wI1L26Yx9DAFiqSihBzKTC7p7Z44iGsMZZtLHKSa2CZ2Arp9TTaH4mXgZy9K29c" crossorigin="anonymous"></script>
</body>
</html>
