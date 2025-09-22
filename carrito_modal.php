<?php
session_start();

// Verifica si el carrito existe y tiene productos
if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
    $cartContent = '';
    $total = 0;

    foreach ($_SESSION['carrito'] as $idProducto => $producto) {
        $total += $producto['precio'] * $producto['cantidad'];
        $cartContent .= '<div class="cart-item d-flex justify-content-between align-items-center mb-3">';
        $cartContent .= '<img src="imagenes/' . htmlspecialchars($producto['url_imagen']) . '" alt="' . htmlspecialchars($producto['nombre']) . '" class="img-thumbnail me-2" style="width: 80px; height: 80px; object-fit: cover;">';
        $cartContent .= '<div>';
        $cartContent .= '<p class="mb-1">' . htmlspecialchars($producto['nombre']) . '</p>';
        $cartContent .= '<p class="mb-1">Precio: ' . htmlspecialchars(number_format($producto['precio'], 2, ',', '.')) . ' USD</p>';
        $cartContent .= '<p class="mb-1">Cantidad: ' . htmlspecialchars($producto['cantidad']) . '</p>';
        $cartContent .= '</div>';
        $cartContent .= '<a href="eliminar_del_carrito.php?id=' . $idProducto . '" class="btn btn-danger btn-sm ms-2">Eliminar</a>';
        $cartContent .= '</div>';
    }

    $cartContent .= '<div class="text-center mt-3">';
    $cartContent .= '<h5>Total: ' . htmlspecialchars(number_format($total, 2, ',', '.')) . ' USD</h5>';
    $cartContent .= '<a href="lista_carrito.php" class="btn btn-primary">ver carrito</a>';
    $cartContent .= '</div>';

    echo $cartContent;
} else {
    echo '<p>El carrito está vacío.</p>';
}
