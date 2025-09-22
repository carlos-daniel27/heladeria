<?php
session_start();
include("../includes/conexion.php");

// Verificar si el usuario es un administrador
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Obtener todas las categorías desde la base de datos
$sqlCategorias = "SELECT * FROM categorias";
$resultadoCategorias = mysqli_query($enlace, $sqlCategorias);
if ($resultadoCategorias) {
    $categorias = mysqli_fetch_all($resultadoCategorias, MYSQLI_ASSOC);
} else {
    die('Error al recuperar las categorías: ' . mysqli_error($enlace));
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <meta charset="UTF-8">
    <title>Gestión de Categorías</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .container-custom {
            margin-top: 30px;
            margin-left: 350px;
            margin-right: 50px;
        }
        .table-container {
            background-color: #fff;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .table-container h1 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }
        .table-container a.button {
            display: inline-block;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            margin-bottom: 20px;
            text-align: center;
        }
        .table-container a.button:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background-color: #007bff;
            color: #fff;
        }
        table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        table a {
            color: #007bff;
            text-decoration: none;
        }
        table a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container-custom">
        <div class="table-container">
            <?php include("../includes/herader_admin.php"); ?>

            <h1>Gestión de Categorías</h1>
            <a href="categorias.php" class="button">Agregar Nueva Categoría</a>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Fecha de Creación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categorias as $categoria): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($categoria['id']); ?></td>
                            <td><?php echo htmlspecialchars($categoria['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($categoria['descripcion']); ?></td>
                            <td><?php echo htmlspecialchars($categoria['fecha_creacion']); ?></td>
                            <td>
                                <a href="editar_categoria.php?id=<?php echo htmlspecialchars($categoria['id']); ?>">Editar</a>
                                <a href="eliminar_categoria.php?id=<?php echo htmlspecialchars($categoria['id']); ?>" onclick="return confirm('¿Estás seguro de que quieres eliminar esta categoría?');">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
