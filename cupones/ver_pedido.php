<?php
session_start();
include("../includes/conexion.php");

// Verificar si el usuario es un administrador
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Definir el número de pedidos por página
$pedidosPorPagina = 10;

// Obtener el número de página actual de la URL, si no está definido se establece en 1
$pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
if ($pagina < 1) $pagina = 1;

// Obtener términos de búsqueda desde la URL
$busqueda = isset($_GET['busqueda']) ? mysqli_real_escape_string($enlace, $_GET['busqueda']) : '';

// Calcular el índice de inicio para la consulta SQL
$inicio = ($pagina - 1) * $pedidosPorPagina;

// Obtener los pedidos de la base de datos con paginación y búsqueda
$sql = "SELECT p.id, u.nombre, u.apellido_paterno, p.fecha_pedido, p.total, p.estado, p.direccion_envio
        FROM pedidos p
        JOIN usuarios u ON p.id_usuario = u.id
        WHERE u.nombre LIKE '%$busqueda%' OR p.direccion_envio LIKE '%$busqueda%'
        ORDER BY p.fecha_pedido DESC
        LIMIT $inicio, $pedidosPorPagina";
$resultado = mysqli_query($enlace, $sql);
if (!$resultado) {
    die('Error al recuperar los pedidos: ' . mysqli_error($enlace));
}

// Obtener el número total de pedidos para la paginación
$sqlTotal = "SELECT COUNT(*) AS total_pedidos FROM pedidos p
             JOIN usuarios u ON p.id_usuario = u.id
             WHERE u.nombre LIKE '%$busqueda%' OR p.direccion_envio LIKE '%$busqueda%'";
$resultadoTotal = mysqli_query($enlace, $sqlTotal);
if (!$resultadoTotal) {
    die('Error al contar los pedidos: ' . mysqli_error($enlace));
}
$totalPedidos = mysqli_fetch_assoc($resultadoTotal)['total_pedidos'];
$totalPaginas = ceil($totalPedidos / $pedidosPorPagina);

// Cerrar la conexión a la base de datos
mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Pedidos</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .container {
            margin-left: 10%;
            margin-right: 10%;
            margin-left: 300px;
        }
        .aa {
            width: 80%;
        }
    </style>
</head>
<body>
    <main class="container my-5 aa">
        <section class="mb-5">
            <?php include("../includes/herader_admin.php"); ?>
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="card-title text-center mb-4">Ver Pedidos</h1>

                    <!-- Formulario de búsqueda -->
                    <form class="mb-4" method="GET" action="">
                        <div class="row">
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="busqueda" placeholder="Buscar por nombre o dirección" value="<?php echo htmlspecialchars($busqueda); ?>">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">Buscar</button>
                            </div>
                        </div>
                    </form>

                    <!-- Mensaje de éxito o error -->
                    <?php if (isset($_GET['mensaje'])): ?>
                        <?php if (strpos($_GET['mensaje'], 'Error') !== false): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($_GET['mensaje']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($_GET['mensaje']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Cliente</th>
                                <th>Fecha del Pedido</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Dirección de Envío</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($pedido = mysqli_fetch_assoc($resultado)): ?>
                                <tr>
                                    <td><?php echo $pedido['id']; ?></td>
                                    <td><?php echo htmlspecialchars($pedido['nombre'] . ' ' . $pedido['apellido_paterno']); ?></td>
                                    <td><?php echo htmlspecialchars($pedido['fecha_pedido']); ?></td>
                                    <td>$<?php echo number_format($pedido['total'], 2); ?></td>
                                    <td><?php echo htmlspecialchars(ucfirst($pedido['estado'])); ?></td>
                                    <td><?php echo htmlspecialchars($pedido['direccion_envio']); ?></td>
                                    <td>
                                        <a href="gestionar_pedidos.php?id=<?php echo $pedido['id']; ?>" class="btn btn-primary">Gestionar</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>

                    <!-- Botones de paginación -->
                    <nav aria-label="Navegación de páginas">
                        <ul class="pagination justify-content-center">
                            <!-- Botón de página anterior -->
                            <?php if ($pagina > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?pagina=<?php echo $pagina - 1; ?>&busqueda=<?php echo htmlspecialchars($busqueda); ?>" aria-label="Anterior">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                            <?php else: ?>
                                <li class="page-item disabled">
                                    <span class="page-link" aria-label="Anterior">&laquo;</span>
                                </li>
                            <?php endif; ?>

                            <!-- Páginas numeradas -->
                            <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                                <li class="page-item <?php echo $i === $pagina ? 'active' : ''; ?>">
                                    <a class="page-link" href="?pagina=<?php echo $i; ?>&busqueda=<?php echo htmlspecialchars($busqueda); ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>

                            <!-- Botón de página siguiente -->
                            <?php if ($pagina < $totalPaginas): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?pagina=<?php echo $pagina + 1; ?>&busqueda=<?php echo htmlspecialchars($busqueda); ?>" aria-label="Siguiente">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            <?php else: ?>
                                <li class="page-item disabled">
                                    <span class="page-link" aria-label="Siguiente">&raquo;</span>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
            </div>
        </section>
    </main>

    <?php include("../includes/a_footer.php"); ?>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
