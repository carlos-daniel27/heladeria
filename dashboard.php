

<?php
// Configuración de la conexión a la base de datos
$host = 'localhost'; // Cambia esto si tu host es diferente
$user = 'root';      // Cambia esto si tu usuario es diferente
$password = '';      // Cambia esto si tu contraseña es diferente
$database = 'uno';   // Nombre de la base de datos

// Crear una conexión a la base de datos
$mysqli = new mysqli($host, $user, $password, $database);

// Verificar la conexión
if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

// Consultas para obtener los datos
$sqlUsuarios = "SELECT COUNT(*) AS total_usuarios FROM usuarios";
$sqlProductos = "SELECT COUNT(*) AS total_productos FROM productos";
$sqlAdministradores = "SELECT COUNT(*) AS total_administradores FROM usuarios WHERE usuario_tipo = 'admin'";
$sqlComentarios = "SELECT COUNT(*) AS total_comentarios FROM opiniones_productos";

// Ejecutar las consultas
$resultUsuarios = $mysqli->query($sqlUsuarios);
$resultProductos = $mysqli->query($sqlProductos);
$resultAdministradores = $mysqli->query($sqlAdministradores);
$resultComentarios = $mysqli->query($sqlComentarios);

// Obtener los resultados
$usuarios = $resultUsuarios->fetch_assoc()['total_usuarios'];
$productos = $resultProductos->fetch_assoc()['total_productos'];
$administradores = $resultAdministradores->fetch_assoc()['total_administradores'];
$comentarios = $resultComentarios->fetch_assoc()['total_comentarios'];

// Cerrar la conexión
$mysqli->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Agregar los enlaces de Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
         
        }
        .main-content {
            margin-left: 500px;
            padding: 20px;
        }
        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .card h2 {
            margin: 0 0 10px;
        }
        .card p {
            font-size: 24px;
            margin: 0;
        }
        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px; 
            margin-left: 20px;
            margin-left: 100px;/* Espacio entre los cuadros */
        }
        .card {
            flex: 1 1 calc(50% - 20px); /* Dos tarjetas por fila */
        }
        @media (min-width: 576px) {
            .card {
                flex: 1 1 calc(50% - 20px); /* Dos tarjetas por fila */
            }
        }
        @media (min-width: 768px) {
            .card {
                flex: 1 1 calc(50% - 20px); /* Dos tarjetas por fila */
            }
        }
        .admin-image-container {
            text-align: center;
            margin: 50px 0; /* Margen superior e inferior */
        }
        .admin-image-container img {
            width: 150px;
            height: 150px;
        }
        .card img {
            display: block;
            margin: 0 auto 10px;
            width: 70px; /* Ajustar tamaño de la imagen */
            height: 70px; /* Ajustar tamaño de la imagen */
        }
    </style>
</head>
<body>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Selecciona todos los enlaces de los menús desplegables
        var dropdownToggles = document.querySelectorAll('.sidebar-link.dropdown-toggle');

        // Añade un listener de clic a cada uno
        dropdownToggles.forEach(function (toggle) {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();  // Evita el comportamiento por defecto del enlace

                // Cierra cualquier otro menú abierto
                document.querySelectorAll('.sidebar-dropdown-menu').forEach(function (menu) {
                    if (menu !== this.nextElementSibling) {
                        menu.style.display = 'none';
                    }
                }.bind(this));

                // Alterna la visibilidad del menú desplegable del elemento clicado
                var dropdownMenu = this.nextElementSibling;
                if (dropdownMenu.style.display === 'block') {
                    dropdownMenu.style.display = 'none';
                } else {
                    dropdownMenu.style.display = 'block';
                }
            });
        });
    });
</script>

<style>
    .admin-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100%;
        width: 250px;
        background-color: #c7590a;
        border-right: 2px solid #fff; /* Línea de separación */
        padding: 15px;
        box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2);
    }

    .sidebar-wrapper .sidebar-title {
        margin-bottom: 20px;
        color: #fff;
        font-size: 1.25rem;
    }

    .sidebar-nav {
        list-style-type: none;
        padding: 0;
        margin: 0;
    }

    .sidebar-item {
        margin-bottom: 10px;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        color: #fff;
        text-decoration: none;
        padding: 10px;
        border-radius: 5px;
        transition: background-color 0.3s;
    }

    .sidebar-link:hover {
        background-color: #e07b39;
    }

    .sidebar-link .sidebar-icon {
        margin-right: 10px;
    }

    .sidebar-dropdown-menu {
        display: none; /* Ocultar los menús desplegables por defecto */
        list-style-type: none;
        padding-left: 20px;
        margin: 10px 0;
    }

    .sidebar-dropdown-item {
        color: black;
        text-decoration: none;
        display: block;
        padding: 5px 0;
    }

    .sidebar-dropdown-item:hover {
        background-color: #e07b39;
    }

    .admin-sidebar .sidebar-link.dropdown-toggle::after {
        
        margin-left: auto;
    }

   

    .main-content {
        margin-left: 260px;
        padding: 15px;
    }
</style>
<div class="admin-sidebar">
    <div class="sidebar-wrapper">
        <a href="dashboard.php" style="text-decoration: none; text-align: center;"><h4 class="sidebar-title">Menú</h4></a>
        
        <ul class="sidebar-nav">
            <li class="sidebar-item">
                <a class="sidebar-link dropdown-toggle" href="#" id="usuariosDropdown">
                    <span class="sidebar-icon">👤</span> Gestión de Usuarios
                </a>
                <ul class="sidebar-dropdown-menu" aria-labelledby="usuariosDropdown">
                    <li><a class="sidebar-dropdown-item" href="usuarios/crear_usuario.php">Crear Usuario</a></li>
                    <li><a class="sidebar-dropdown-item" href="usuarios/ver_usuarios.php">Gestionar Usuario</a></li>
                   
                </ul>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link dropdown-toggle" href="#" id="analisisDropdown">
                    <span class="sidebar-icon">📊</span> Análisis y Estadísticas
                </a>
                <ul class="sidebar-dropdown-menu" aria-labelledby="analisisDropdown">
                    <li><a class="sidebar-dropdown-item" href="analisis/analisis_estadisticas.php">Informes y Estadísticas</a></li>
                  
                </ul>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link dropdown-toggle" href="#" id="configuracionDropdown">
                    <span class="sidebar-icon">⚙️</span> Configuración del Sitio
                </a>
                <ul class="sidebar-dropdown-menu" aria-labelledby="configuracionDropdown">
                    <li><a class="sidebar-dropdown-item" href="configuracion/opciones_generales.php">Opciones Generales</a></li>
                    
                </ul>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link dropdown-toggle" href="#" id="productosDropdown">
                    <span class="sidebar-icon">🛒</span> Gestión de Productos
                </a>
                <ul class="sidebar-dropdown-menu" aria-labelledby="productosDropdown">
                    <li><a class="sidebar-dropdown-item" href="productos/agregar_producto.php">Agregar Producto</a></li>
                    <li><a class="sidebar-dropdown-item" href="productos/categorias.php">agregar categorias</a></li>
                    <li><a class="sidebar-dropdown-item" href="productos/ver_categoria.php">Categorias</a></li>
                    <li><a class="sidebar-dropdown-item" href="productos/ver_producto.php">Gestionar Productos</a></li>
                </ul>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link dropdown-toggle" href="#" id="pedidosDropdown">
                    <span class="sidebar-icon">📦</span> Gestión de Pedidos
                </a>
                <ul class="sidebar-dropdown-menu" aria-labelledby="pedidosDropdown">
                    <li><a class="sidebar-dropdown-item" href="cupones/ver_pedido.php">Ver Pedidos</a></li>
                    
                </ul>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link dropdown-toggle" href="#" id="cuponesDropdown">
                    <span class="sidebar-icon">🎟️</span> Gestión de Cupones
                </a>
                <ul class="sidebar-dropdown-menu" aria-labelledby="cuponesDropdown">
                    <li><a class="sidebar-dropdown-item" href="cupones/crear_cupones.php">Crear Cupón</a></li>
                    <li><a class="sidebar-dropdown-item" href="cupones/ver_cupones.php">Ver Cupones</a></li>
                </ul>
            </li>
            <li class="sidebar-item">
    <a class="sidebar-link" href="logout.php" id="logoutDropdown">
        <span class="sidebar-icon">
            <img src="https://img.icons8.com/ios-filled/50/000000/exit.png" width="20px" height="20px" alt="Cerrar sesión" class="sidebar-icon-img">
        </span>
        Cerrar Sesión
    </a>
</li>

                 
        </ul>
    </div>
</div>

<div class="main-content">
    <!-- Sección de imagen de Administrador centrada en la pantalla -->
    <div class="admin-image-container">
        <img style="margin-top:  auto;" src="fpdf/princi.jpg" alt="Administrador">
        <p><h1>heladeria blue zone</h1></p>
    </div>

    <!-- Sección de tarjetas de estadísticas -->
    <div class="row">
        <div class="card">
            <div class="card-body text-center">
                <img src="fpdf/usuario.png" alt="Usuarios">
                <h2>Total de Usuarios</h2>
                <p><?php echo $usuarios; ?></p>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <img src="fpdf/producto.png" alt="Productos">
                <h2>Total de Productos</h2>
                <p><?php echo $productos; ?></p>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <img src="fpdf/ami.png" alt="Administradores">
                <h2>Total de Administradores</h2>
                <p><?php echo $administradores; ?></p>
            </div>
        </div>
        <div class="card">
            <div class="card-body text-center">
                <img src="fpdf/comentario.png" alt="Comentarios">
                <h2> Total de Comentarios</h2>
                <p><?php echo $comentarios; ?></p>
            </div>
        </div>
    </div>
</div>

<?php include("includes/a_footer.php"); ?>

<!-- Agregar los scripts de Bootstrap 5 -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.1/js/bootstrap.bundle.min.js"></script>
</body>
</html>
