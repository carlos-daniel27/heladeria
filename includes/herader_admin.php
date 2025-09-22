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
    <a href="../dashboard.php" style="text-decoration: none; text-align: center;"><h4 class="sidebar-title">Menú</h4></a>
    
        <ul class="sidebar-nav">
            <li class="sidebar-item">
                <a class="sidebar-link dropdown-toggle" href="#" id="usuariosDropdown">
                    <span class="sidebar-icon">👤</span> Gestión de Usuarios
                </a>
                <ul class="sidebar-dropdown-menu" aria-labelledby="usuariosDropdown">
                    <li><a class="sidebar-dropdown-item" href="../usuarios/crear_usuario.php">Crear Usuario</a></li>
                    <li><a class="sidebar-dropdown-item" href="../usuarios/ver_usuarios.php">Gestionar Usuario</a></li>
                   
                </ul>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link dropdown-toggle" href="#" id="analisisDropdown">
                    <span class="sidebar-icon">📊</span> Análisis y Estadísticas
                </a>
                <ul class="sidebar-dropdown-menu" aria-labelledby="analisisDropdown">
                    <li><a class="sidebar-dropdown-item" href="../analisis/analisis_estadisticas.php">Informes y Estadísticas</a></li>
                  
                </ul>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link dropdown-toggle" href="#" id="configuracionDropdown">
                    <span class="sidebar-icon">⚙️</span> Configuración del Sitio
                </a>
                <ul class="sidebar-dropdown-menu" aria-labelledby="configuracionDropdown">
                    <li><a class="sidebar-dropdown-item" href="../configuracion/opciones_generales.php">Opciones Generales</a></li>
                    
                </ul>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link dropdown-toggle" href="#" id="productosDropdown">
                    <span class="sidebar-icon">🛒</span> Gestión de Productos 
                </a>
                <ul class="sidebar-dropdown-menu" aria-labelledby="productosDropdown">
                    <li><a class="sidebar-dropdown-item" href="../productos/agregar_producto.php">Agregar Producto</a></li>
                    <li><a class="sidebar-dropdown-item" href="../productos/categorias.php">agregar categorias</a></li>
                    <li><a class="sidebar-dropdown-item" href="../productos/ver_categoria.php">Categorias</a></li>
                    <li><a class="sidebar-dropdown-item" href="../productos/ver_producto.php">Gestionar Productos</a></li>
                </ul>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link dropdown-toggle" href="#" id="pedidosDropdown">
                    <span class="sidebar-icon">📦</span> Gestión de Pedidos
                </a>
                <ul class="sidebar-dropdown-menu" aria-labelledby="pedidosDropdown">
                    <li><a class="sidebar-dropdown-item" href="../cupones/ver_pedido.php">Ver Pedidos</a></li>
                   
                </ul>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link dropdown-toggle" href="#" id="cuponesDropdown">
                    <span class="sidebar-icon">🎟️</span> Gestión de Cupones
                </a>
                <ul class="sidebar-dropdown-menu" aria-labelledby="cuponesDropdown">
                    <li><a class="sidebar-dropdown-item" href="../cupones/crear_cupones.php">Crear Cupón</a></li>
                    <li><a class="sidebar-dropdown-item" href="../cupones/ver_cupones.php">Ver Cupones</a></li>
                </ul>
            </li>
            <li class="sidebar-item">
    <a class="sidebar-link" href="../logout.php" id="logoutDropdown">
        <span class="sidebar-icon">
            <img src="https://img.icons8.com/ios-filled/50/000000/exit.png" width="20px" height="20px" alt="Cerrar sesión" class="sidebar-icon-img">
        </span>
        Cerrar Sesión
    </a>
</li>

                 
        </ul>
    </div>
</div>
