<?php
session_start();
include("../includes/conexion.php");

// Verificar si el usuario es un administrador
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Definir el número de productos por página
$productosPorPagina = 10;

// Obtener el número de página actual desde la URL, por defecto es 1
$paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

// Obtener el término de búsqueda desde la URL
$busqueda = isset($_GET['busqueda']) ? mysqli_real_escape_string($enlace, $_GET['busqueda']) : '';

// Calcular el índice de inicio para la consulta SQL
$inicio = ($paginaActual - 1) * $productosPorPagina;

// Obtener productos desde la base de datos con paginación y búsqueda
$sqlProductos = "
    SELECT p.id, p.nombre, p.descripcion, p.precio, p.stock, c.nombre AS categoria, i.url_imagen
    FROM productos p
    INNER JOIN categorias c ON p.id_categoria = c.id
    LEFT JOIN imagenes_productos i ON p.id = i.id_producto
    WHERE p.nombre LIKE '%$busqueda%' OR p.descripcion LIKE '%$busqueda%' OR c.nombre LIKE '%$busqueda%'
    GROUP BY p.id
    LIMIT $inicio, $productosPorPagina
";
$resultadoProductos = mysqli_query($enlace, $sqlProductos);
if (!$resultadoProductos) {
    die('Error al recuperar los productos: ' . mysqli_error($enlace));
}

$productos = mysqli_fetch_all($resultadoProductos, MYSQLI_ASSOC);

// Obtener el total de productos para calcular el número total de páginas
$sqlTotalProductos = "
    SELECT COUNT(*) AS total
    FROM productos p
    INNER JOIN categorias c ON p.id_categoria = c.id
    WHERE p.nombre LIKE '%$busqueda%' OR p.descripcion LIKE '%$busqueda%' OR c.nombre LIKE '%$busqueda%'
";
$resultadoTotalProductos = mysqli_query($enlace, $sqlTotalProductos);
$totalProductos = mysqli_fetch_assoc($resultadoTotalProductos)['total'];
$totalPaginas = ceil($totalProductos / $productosPorPagina);

mysqli_close($enlace);

// Inicializar variables de mensaje
$mensajeExito = '';
$mensajeError = '';

// Verificar si hay mensajes de error o éxito desde otros archivos PHP
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'success') {
        $mensajeExito = htmlspecialchars($_GET['message']);
    } elseif ($_GET['status'] === 'error') {
        $mensajeError = htmlspecialchars($_GET['message']);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Productos</title>
    <!-- Incluir Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Estilos adicionales -->
    <link rel="stylesheet" href="styles.css">
    <style>
        .container {
            margin-top: 30px;
            margin-left: 260px; /* Reducido de 250px */
            margin-right: 50px; /* Reducido de 30px */
        }
        .table {
            width: 90%; /* Asegura que la tabla se ajuste al contenedor */
        }
        .table img {
            max-height: 70px;
            object-fit: cover;
        }
        .alert {
            margin-top: 20px;
        }
        .pagination {
            justify-content: center;
        }
        .pagination .page-item .page-link {
            border-radius: 0.375rem;
        }
        .search-bar {
            margin-bottom: 20px;
            max-width: 90%; /* Asegura que el formulario ocupe el 100% del ancho disponible */
        }
        .search-bar .form-control {
            width: calc(100% - 120px); /* Ajusta el ancho del campo de búsqueda */
        }
        .search-bar .btn {
            width: 100px; /* Ajusta el ancho del botón de búsqueda */
        }
    </style>
</head>
<body>
    <main class="container">
        <section>
            <?php include("../includes/herader_admin.php"); ?>

            <h1 class="text-center mb-4">Administrar Productos</h1>

            <!-- Barra de Búsqueda -->
            <form class="search-bar" method="get" action="">
                <div class="input-group">
                    <input type="text" class="form-control" name="busqueda" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por nombre, categoría o descripción">
                    <input type="hidden" name="pagina" value="<?php echo $paginaActual; ?>">
                    <button class="btn btn-primary" type="submit">Buscar</button>
                </div>
            </form>

            <?php if ($mensajeExito): ?>
                <div class="alert alert-success" role="alert">
                    <?php echo $mensajeExito; ?>
                </div>
            <?php endif; ?>

            <?php if ($mensajeError): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $mensajeError; ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Categoría</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $producto): ?>
                            <tr>
                                <td>
                                    <?php if ($producto['url_imagen']): ?>
                                        <img src="../imagenes/<?php echo htmlspecialchars($producto['url_imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" class="img-fluid">
                                    <?php else: ?>
                                        <span class="text-muted">No hay imagen</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($producto['descripcion']); ?></td>
                                <td><?php echo number_format($producto['precio'], 2, ',', '.'); ?> €</td>
                                <td><?php echo htmlspecialchars($producto['stock']); ?></td>
                                <td><?php echo htmlspecialchars($producto['categoria']); ?></td>
                                <td>
                                    <a href="editar_producto.php?id=<?php echo htmlspecialchars($producto['id']); ?>" class="btn btn-warning btn-sm">Editar</a>
                                    <a href="eliminar_producto.php?id=<?php echo htmlspecialchars($producto['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que quieres eliminar este producto?');">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <nav aria-label="Page navigation">
                <ul class="pagination">
                    <li class="page-item <?php if ($paginaActual <= 1) echo 'disabled'; ?>">
                        <a class="page-link" href="?pagina=<?php echo $paginaActual - 1; ?>&busqueda=<?php echo urlencode($busqueda); ?>" aria-label="Anterior">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                        <li class="page-item <?php if ($i == $paginaActual) echo 'active'; ?>">
                            <a class="page-link" href="?pagina=<?php echo $i; ?>&busqueda=<?php echo urlencode($busqueda); ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?php if ($paginaActual >= $totalPaginas) echo 'disabled'; ?>">
                        <a class="page-link" href="?pagina=<?php echo $paginaActual + 1; ?>&busqueda=<?php echo urlencode($busqueda); ?>" aria-label="Siguiente">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </section>
    </main>
   
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
