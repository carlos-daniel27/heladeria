<?php
include("includes/conexion.php");

// Obtener todas las categorías
$sqlCategorias = "SELECT id, nombre FROM categorias";
$resultadoCategorias = mysqli_query($enlace, $sqlCategorias);
if ($resultadoCategorias) {
    $categorias = mysqli_fetch_all($resultadoCategorias, MYSQLI_ASSOC);
} else {
    die('Error al recuperar las categorías: ' . mysqli_error($enlace));
}

// Obtener la categoría seleccionada, si existe
$categoriaSeleccionada = isset($_GET['categoria']) ? $_GET['categoria'] : '';

// Obtener productos de la categoría seleccionada
$sqlProductos = "
    SELECT p.id, p.nombre, p.descripcion, p.precio, p.id_categoria, i.url_imagen, c.nombre AS categoria_nombre
    FROM productos p
    LEFT JOIN imagenes_productos i ON p.id = i.id_producto
    LEFT JOIN categorias c ON p.id_categoria = c.id
";
if ($categoriaSeleccionada) {
    $sqlProductos .= " WHERE p.id_categoria = " . intval($categoriaSeleccionada);
}
$sqlProductos .= " ORDER BY c.nombre, p.nombre";  // Ordenar por categoría y luego por nombre del producto

$resultadoProductos = mysqli_query($enlace, $sqlProductos);
if ($resultadoProductos) {
    $productos = mysqli_fetch_all($resultadoProductos, MYSQLI_ASSOC);
} else {
    die('Error al recuperar los productos: ' . mysqli_error($enlace));
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">

<?php include("includes/head.php"); ?>

<body>
    <?php include("includes/header.php"); ?>


    <section class="contenido-referencial">
        <div class="container">
            <br><br><br><br><br>
            <h1 class="text-center mb-5">Descubre Nuestra Heladería</h1>
            <div class="row">
                <!-- Primer Bloque -->
                <div class="col-lg-6">
                    <div class="bloque">
                        <img src="fpdf/descrubre.png" alt="Helados de Frutas">
                        <div class="contenido">
                            <h2>Helados de Frutas Frescas</h2>
                            <p>En nuestra heladería, nos especializamos en crear helados a partir de las frutas más frescas y deliciosas. Usamos ingredientes naturales para ofrecerte sabores auténticos y refrescantes en cada bocado. ¡Ven y prueba nuestra variedad de helados de frutas!</p>
                        </div>
                    </div>
                </div>
                <!-- Segundo Bloque -->
                <div class="col-lg-6">
                    <div class="bloque">
                        <img src="fpdf/descubre.png" alt="Helados Artesanales">
                        <div class="contenido">
                            <h2>Helados Artesanales</h2>
                            <p>Nuestros helados artesanales son elaborados con técnicas tradicionales para garantizar la mejor calidad. Cada sabor es creado con amor y dedicación, utilizando solo los mejores ingredientes para ofrecerte una experiencia helada única.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="video-container ab">
    <iframe width="560" height="315" src="https://www.youtube.com/embed/5u1wa85SfUc?si=QU_GY9MfTqI7JxQE" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
    <div class="video-description">
        <h2 class="video-title">Título del Video</h2>
        <p class="video-text">
            Este es un breve resumen del video. Aquí puedes describir el contenido del video, su propósito, y lo que los espectadores pueden esperar aprender o disfrutar al verlo. Asegúrate de hacer la descripción interesante y relevante para captar la atención del público.
        </p>
        <a href="https://www.youtube.com/watch?v=5u1wa85SfUc" class="video-link" target="_blank">Ver en YouTube</a>
    </div>
</div>
    </section>

    <main class="main-content">

        <h2 class="text-center mb-4" style="margin-top: 150px;">Los Mejores Productos en un Solo Lugar</h2>

        <?php
        // Agrupar productos por categoría
        $productosPorCategoria = [];
        foreach ($productos as $producto) {
            $productosPorCategoria[$producto['categoria_nombre']][] = $producto;
        }

        // Definir colores de fondo para cada categoría
        $coloresDeFondo = [
            'Categoría 1' => '#ffcc80',  // Naranja claro
            'Categoría 2' => '#a5d6a7',  // Verde claro
            'Categoría 3' => '#81d4fa',  // Celeste claro
            'Categoría 4' => '#c5e1a5',  // Verde menta
            'Categoría 5' => '#ce93d8',  // Lila claro
            'Categoría 6' => '#ffab91',  // Coral claro
            'Categoría 7' => '#cfd8dc',  // Gris claro
            // Añadir más categorías si es necesario
        ];
        ?>

        <?php foreach ($productosPorCategoria as $categoriaNombre => $productos): ?>
            <section class="categoria-seccion mb-5" style="background-color: <?php echo $coloresDeFondo[$categoriaNombre] ?? '#f8f9fa'; ?>;">
                <h3 class="text-center mb-4 text-morado"><?php echo htmlspecialchars($categoriaNombre); ?></h3>
                <div class="row">
                    <?php foreach ($productos as $producto): ?>
                        <div class="col-md-2 mb-6">
                            <div class="card product-card">
                                <a href="detalle_producto.php?id=<?php echo htmlspecialchars($producto['id']); ?>">
                                    <img src="imagenes/<?php echo htmlspecialchars($producto['url_imagen']); ?>" class="card-img-top product-img" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                                </a>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                                    <p class="card-text"><strong><?php echo htmlspecialchars($producto['precio']); ?> USD</strong></p>
                                    <form action="agregar_al_carrito.php" method="post">
                                        <input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($producto['id']); ?>">
                                        <input type="hidden" name="nombre_producto" value="<?php echo htmlspecialchars($producto['nombre']); ?>">
                                        <input type="hidden" name="precio_producto" value="<?php echo htmlspecialchars($producto['precio']); ?>">
                                        <div class="input-group mb-3">
                                            <label for="cantidad" class="form-label me-2">Cantidad:</label>
                                            <input type="number" name="cantidad" class="form-control" value="1" min="1">
                                        </div>
                                        <button type="submit" class="btn btn-success">Agregar al Carrito</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

               
            </section>
            

        <?php endforeach; ?>
       

    </main>

    <?php include("includes/footer.php"); ?>
</body>

</html>
<style>
    .ab{
        margin-top: 40px;
        margin-left: 300px;
    }
    .video-container {
       
    display: flex;
    gap: 20px; /* Espacio entre el video y la descripción */
   
}

.video-description {
    max-width: 500px; /* Ancho máximo para la descripción */
}

.video-title {
    font-size: 1.5rem;
    color: #333; /* Color oscuro para el título */
    margin-bottom: 10px; /* Espacio debajo del título */
}

.video-text {
    font-size: 1rem;
    color: #666; /* Color gris oscuro para el texto */
    line-height: 1.6; /* Espacio entre líneas del texto */
    margin-bottom: 15px; /* Espacio debajo del texto */
}

.video-link {
    font-size: 1rem;
    color: #1e90ff; /* Color azul para el enlace */
    text-decoration: none; /* Quitar el subrayado del enlace */
    font-weight: bold; /* Negrita para el enlace */
}

.video-link:hover {
    text-decoration: underline; /* Subrayar el enlace al pasar el mouse */
}

    .product-img {
    width: 100%;
    height: 150px; /* Fija la altura deseada */
    object-fit: cover; /* Ajusta la imagen dentro del contenedor manteniendo las proporciones */
    border: 4px solid #fff; /* Añade un borde blanco a la imagen */
    transition: all 0.3s ease; /* Añade una transición suave para los efectos */
}

.product-img:hover {
    filter: brightness(70%); /* Reduce el brillo de la imagen al pasar el mouse por encima */
    transform: scale(1.05); /* Aumenta el tamaño de la imagen ligeramente al pasar el mouse */
}

.card-body {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.categoria-seccion {
    padding: 2rem 0;
    border-radius: 0.5rem;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.categoria-seccion h3.text-morado {
    color: #6a1b9a; /* Color morado para el título de cada sección */
    font-size: 1.5rem;
}

.card {
    border: 1px solid #ddd; /* Añade un borde gris claro alrededor de cada tarjeta */
    border-radius: 0.5rem; /* Redondea las esquinas de las tarjetas */
    overflow: hidden; /* Asegura que las imágenes no se salgan del borde */
}

.card-body {
    background-color: #f9f9f9; /* Color de fondo de las tarjetas */
    padding: 1rem;
}

.btn-success {
    background-color: #28a745; /* Color verde para el botón */
    border-color: #28a745; /* Color del borde del botón */
}

.btn-success:hover {
    background-color: #218838; /* Color verde oscuro para el hover del botón */
    border-color: #1e7e34; /* Color del borde del botón en hover */
}

.btn-success:focus, .btn-success.focus {
    box-shadow: 0 0 0 0.2rem rgba(56, 139, 63, 0.5); /* Sombra para el enfoque del botón */
}

</style>