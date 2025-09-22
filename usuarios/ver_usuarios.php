<?php
session_start();
include("../includes/conexion.php");

$mensajeError = '';
$usuarios = [];
$searchTerm = '';

// Obtener el término de búsqueda desde la URL
if (isset($_GET['search'])) {
    $searchTerm = mysqli_real_escape_string($enlace, $_GET['search']);
}

// Definir el número de usuarios por página
$usuariosPorPagina = 5;

// Obtener el número de página actual desde la URL, por defecto es 1
$paginaActual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;

// Calcular el índice de inicio para la consulta SQL
$inicio = ($paginaActual - 1) * $usuariosPorPagina;

// Obtener usuarios desde la base de datos con búsqueda y paginación
$sql = "
    SELECT id, nombre, apellido_paterno, apellido_materno, email, direccion, fecha_nacimiento, telefono, usuario_tipo 
    FROM usuarios 
    WHERE nombre LIKE '%$searchTerm%' 
    OR apellido_paterno LIKE '%$searchTerm%' 
    OR apellido_materno LIKE '%$searchTerm%' 
    OR email LIKE '%$searchTerm%'
    LIMIT $inicio, $usuariosPorPagina
";

$resultado = mysqli_query($enlace, $sql);

if ($resultado) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $usuarios[] = $fila;
    }
} else {
    $mensajeError = 'Error al recuperar los usuarios: ' . mysqli_error($enlace);
}

// Obtener el total de usuarios para calcular el número total de páginas
$sqlTotalUsuarios = "
    SELECT COUNT(*) AS total
    FROM usuarios 
    WHERE nombre LIKE '%$searchTerm%' 
    OR apellido_paterno LIKE '%$searchTerm%' 
    OR apellido_materno LIKE '%$searchTerm%' 
    OR email LIKE '%$searchTerm%'
";

$resultadoTotalUsuarios = mysqli_query($enlace, $sqlTotalUsuarios);
$totalUsuarios = mysqli_fetch_assoc($resultadoTotalUsuarios)['total'];
$totalPaginas = ceil($totalUsuarios / $usuariosPorPagina);

mysqli_close($enlace);
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuarios</title>
    <style>
        .container-custom {
            max-width: 1200px;
            margin-left: 250px; /* Ajustado a 50px para reducir el espacio en ambos lados */
            margin-right: 50px; /* Ajustado a 50px para reducir el espacio en ambos lados */
        }
        .table-custom {
            margin-top: 20px;
        }
        .table-custom thead {
            background-color: #c7590a;
            color: #fff;
        }
        .table-custom th, .table-custom td {
            vertical-align: middle;
        }
        .table-custom a {
            margin: 0 5px;
        }
        .error-message {
            color: red;
            margin-top: 10px;
        }
        .create-user-link {
            margin-top: 20px;
            display: inline-block;
        }
        .search-bar {
            margin-top: 20px;
            margin-bottom: 20px;
        }
        .pagination {
            justify-content: center;
        }
        .pagination .page-item .page-link {
            border-radius: 0.375rem;
        }
    </style>
</head>
<body>
    <main>
        <?php include("../includes/herader_admin.php"); ?>
        <section>
            <div class="container container-custom">
                <h1 class="my-4 text-center">Lista de Usuarios</h1>
                <!-- Barra de búsqueda -->
                <form method="get" class="search-bar">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Buscar por nombre, apellido o email" value="<?php echo htmlspecialchars($searchTerm); ?>">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Buscar
                        </button>
                    </div>
                </form>

                <?php if (!empty($mensajeError)): ?>
                    <div class="alert alert-danger error-message">
                        <?php echo htmlspecialchars($mensajeError); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($usuarios)): ?>
                    <table class="table table-striped table-hover table-custom">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Apellido Paterno</th>
                                <th>Apellido Materno</th>
                                <th>Email</th>
                                <th>Dirección</th>
                                <th>Fecha de Nacimiento</th>
                                <th>Teléfono</th>
                                <th>Tipo de Usuario</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($usuario['id']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['apellido_paterno']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['apellido_materno']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['direccion']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['fecha_nacimiento']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['telefono']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['usuario_tipo']); ?></td>
                                    <td>
                                        <a href="editar_usuario.php?id=<?php echo $usuario['id']; ?>" class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil"></i> Editar
                                        </a>
                                        <a href="eliminar_usuario.php?id=<?php echo $usuario['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que deseas eliminar este usuario?');">
                                            <i class="bi bi-trash"></i> Eliminar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center">No se encontraron usuarios.</p>
                <?php endif; ?>

                <a href="crear_usuario.php" class="btn btn-primary create-user-link">
                    <i class="bi bi-person-plus"></i> Crear Nuevo Usuario
                </a>
                
                <!-- Paginación -->
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <li class="page-item <?php if ($paginaActual <= 1) echo 'disabled'; ?>">
                            <a class="page-link" href="?pagina=<?php echo $paginaActual - 1; ?>&search=<?php echo urlencode($searchTerm); ?>" aria-label="Anterior">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                            <li class="page-item <?php if ($i == $paginaActual) echo 'active'; ?>">
                                <a class="page-link" href="?pagina=<?php echo $i; ?>&search=<?php echo urlencode($searchTerm); ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?php if ($paginaActual >= $totalPaginas) echo 'disabled'; ?>">
                            <a class="page-link" href="?pagina=<?php echo $paginaActual + 1; ?>&search=<?php echo urlencode($searchTerm); ?>" aria-label="Siguiente">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </section>
    </main>

    
</body>
</html>
