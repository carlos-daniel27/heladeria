
<?php
session_start();

// Asegúrate de que $_SESSION['carrito'] esté definido
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

// Inicializa el total del carrito
$totalAmount = 0;
foreach ($_SESSION['carrito'] as $producto) {
    $totalAmount += $producto['precio'] * $producto['cantidad'];
}
?>

<header class="header bg-success text-white fixed-top">
    <div class="container d-flex justify-content-between align-items-center py-3">
        <a href="index.php" class="logo text-white h1 ">Heladería Bluezone</a>
        <input type="checkbox" id="menu" class="d-none">
        <label for="menu" class="d-md-none">
            <img src="img/icono_menu.jpg" class="menu-icono" alt="menú" width="30" height="30">
        </label>

        <nav class="navbar navbar-expand-md navbar-light">
            <div class="container-fluid">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <li class="nav-item"><a href="index.php" class="nav-link text-white">Inicio</a></li>
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle text-white" id="catalogoDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Catálogo</a>
                        <ul class="dropdown-menu" aria-labelledby="catalogoDropdown">
                            <li><a href="catalogo.php" class="dropdown-item">Catálogo</a></li>
                            <li><a href="destacados.php" class="dropdown-item">Destacados</a></li>
                            <li><a href="ofertas.php" class="dropdown-item">Ofertas</a></li>
                            <li><a href="categorias.php" class="dropdown-item">Categorías</a></li>
                            <li><a href="promociones.php" class="dropdown-item">Promociones</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a href="comentarios.php" class="nav-link text-white">Comentarios</a></li>
                    <li class="nav-item"><a href="contactos.php" class="nav-link text-white">Contactos</a></li>
                </ul>
                <form class="d-flex mx-auto my-2" role="search" action="buscar.php" method="get">
    <input class="form-control me-2 form-control-sm" type="search" placeholder="Buscar" aria-label="Buscar" name="query" style="max-width: 300px;">
    <button class="btn btn-light btn-sm" type="submit">Buscar</button>
</form>

                <ul class="navbar-nav ms-3">
                    <?php if (isset($_SESSION['email'])) : ?>
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle text-white" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?php echo htmlspecialchars($_SESSION['nombre']); ?></a>
                            <ul class="dropdown-menu" aria-labelledby="userDropdown">
                                <li><a href="perfil.php" class="dropdown-item">Perfil</a></li>
                                <li><a href="historial.php" class="dropdown-item">Historial</a></li>
                              
                                <li><a href="logout.php" class="dropdown-item">Cerrar sesión</a></li>
                            </ul>
                        </li>
                    <?php else : ?>
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle text-white" id="loginDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Iniciar sesión</a>
                            <ul class="dropdown-menu" aria-labelledby="loginDropdown">
                                <li><a href="login.php" class="dropdown-item">Usuario</a></li>
                                <li><a href="admin.php" class="dropdown-item">Administrador</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item position-relative">
                        <img src="img/carrito.jpg" id="img-carrito" alt="carrito" width="44" height="44" data-bs-toggle="modal" data-bs-target="#carritoModal">
                        <?php $itemCount = count($_SESSION['carrito']); ?>
                        <?php if ($itemCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?php echo $itemCount; ?>
                                <span class="visually-hidden">Items en el carrito</span>
                            </span>
                        <?php endif; ?>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>


<!-- Modal del carrito -->
<div class="modal fade" id="carritoModal" tabindex="-1" aria-labelledby="carritoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="carritoModalLabel">Carrito de Compras</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table id="lista-carrito" class="table table-striped">
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Nombre</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th>Eliminar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($_SESSION['carrito']) > 0): ?>
                            <?php foreach ($_SESSION['carrito'] as $idProducto => $producto): ?>
                                <?php
                                $subtotal = $producto['precio'] * $producto['cantidad'];
                                ?>
                                <tr>
                                    <td><img src="imagenes/<?php echo htmlspecialchars($producto['url_imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" class="cart-img rounded-circle" style="width: 50px; height: 50px;"></td>
                                    <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars(number_format($producto['precio'], 2, ',', '.')); ?> USD</td>
                                    <td><?php echo htmlspecialchars($producto['cantidad']); ?></td>
                                    <td><?php echo number_format($subtotal, 2, ',', '.'); ?> USD</td>
                                    <td><a href="eliminar_del_carrito.php?id_producto=<?php echo $idProducto; ?>" class="btn btn-danger btn-sm">Eliminar</a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Tu carrito está vacío</td>
                            </tr>
                        <?php endif; ?>
                        <tr>
                            <td colspan="4" class="text-end"><strong>Total:</strong></td>
                            <td colspan="2"><?php echo number_format($totalAmount, 2, ',', '.'); ?> USD</td>
                        </tr>
                    </tbody>
                </table>
                <div class="d-flex justify-content-between align-items-center mt-3">
             
                    <a href="vaciar_carrito.php" class="btn btn-warning">Vaciar Carrito</a>
                   
                    <a href="lista_carrito.php" class="btn btn-warning">ver lista carrito</a>

                    
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Asegúrate de incluir jQuery y Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.2.2/js/bootstrap.bundle.min.js"></script>



<?php
ob_end_flush(); 
?>
<style>
    .header {
        background-color: #28a745; /* Color verde de fondo */
        color: #fff; /* Color del texto */
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); /* Sombra */
        position: fixed; /* Fijo en la parte superior */
        width: 100%; /* Ancho completo */
        top: 0; /* Posición superior */
        z-index: 1030; /* Asegura que el header esté sobre otros elementos */
    }

    .logo {
        font-size: 2rem;
    }

    .nav-link {
        font-size: 1.1rem;
    }

    .nav-link:hover {
        color: #ffc107; /* Color amarillo en hover */
    }

    .dropdown-menu {
        border-radius: 0.5rem;
    }

    .dropdown-item:hover {
        background-color: #f0f0f0; /* Color de fondo claro en hover */
    }

    .cart-img {
        width: 50px; /* Ajusta según tu diseño */
        height: 50px; /* Ajusta según tu diseño */
    }

    .btn-outline-success {
        color: #28a745;
        border-color: #28a745;
    }

    .btn-outline-success:hover {
        background-color: #28a745;
        color: white;
    }

    .btn-warning {
        background-color: #ffc107;
        border-color: #ffc107;
    }

    .btn-warning:hover {
        background-color: #e0a800;
        border-color: #d39e00;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #004bb5;
    }
</style>


