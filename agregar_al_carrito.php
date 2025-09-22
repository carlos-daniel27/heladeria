<?php
session_start();

// Conectar a la base de datos
include("includes/conexion.php");

// Obtener los datos del formulario
$idProducto = intval($_POST['id_producto']);
$nombreProducto = $_POST['nombre_producto'];
$precioProducto = floatval($_POST['precio_producto']);
$cantidad = intval($_POST['cantidad']);

// Obtener la URL de la imagen del producto
$sqlImagen = "
    SELECT url_imagen
    FROM imagenes_productos
    WHERE id_producto = ?
    LIMIT 1
";
$stmtImagen = mysqli_prepare($enlace, $sqlImagen);
mysqli_stmt_bind_param($stmtImagen, 'i', $idProducto);
mysqli_stmt_execute($stmtImagen);
mysqli_stmt_bind_result($stmtImagen, $url_imagen);
mysqli_stmt_fetch($stmtImagen);
mysqli_stmt_close($stmtImagen);

// Inicializa el carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

// Añadir el producto al carrito
if (isset($_SESSION['carrito'][$idProducto])) {
    $_SESSION['carrito'][$idProducto]['cantidad'] += $cantidad;
} else {
    $_SESSION['carrito'][$idProducto] = array(
        'nombre' => $nombreProducto,
        'precio' => $precioProducto,
        'cantidad' => $cantidad,
        'url_imagen' => $url_imagen,
    );
}

// Preparar datos para la respuesta
$totalItems = 0;
$cartContent = '';
$totalAmount = 0;

// Calcular el número total de artículos en el carrito y el contenido HTML del carrito
foreach ($_SESSION['carrito'] as $id => $producto) {
    $subtotal = $producto['precio'] * $producto['cantidad'];
    $totalItems += $producto['cantidad'];
    $totalAmount += $subtotal;
    $cartContent .= '<tr>';
    $cartContent .= '<td><img src="imagenes/' . htmlspecialchars($producto['url_imagen']) . '" alt="' . htmlspecialchars($producto['nombre']) . '" class="cart-img rounded-circle" style="width: 50px; height: 50px;"></td>';
    $cartContent .= '<td>' . htmlspecialchars($producto['nombre']) . '</td>';
    $cartContent .= '<td>' . htmlspecialchars(number_format($producto['precio'], 2, ',', '.')) . ' USD</td>';
    $cartContent .= '<td>' . htmlspecialchars($producto['cantidad']) . '</td>';
    $cartContent .= '<td>' . htmlspecialchars(number_format($subtotal, 2, ',', '.')) . ' USD</td>';
    
}



// Enviar una respuesta de éxito en formato JSON
echo json_encode([
    'success' => true,
    'totalItems' => $totalItems,
    'cartContent' => $cartContent
]);

mysqli_close($enlace);
?>
