<?php
include("includes/conexion.php");

// IDs de las categorías "Frutas", "Tortas" y "Chocolates" (cámbialos si son diferentes)
$categoriaFrutas = 1; // ID de la categoría "Frutas"
$categoriaTortas = 2; // ID de la categoría "Tortas"
$categoriaChocolates = 3; // ID de la categoría "Chocolates"

// Obtener las categorías para el menú
$sqlCategorias = "SELECT id, nombre FROM categorias";
$resultadoCategorias = mysqli_query($enlace, $sqlCategorias);
if ($resultadoCategorias) {
    $categorias = mysqli_fetch_all($resultadoCategorias, MYSQLI_ASSOC);
} else {
    die('Error al recuperar las categorías: ' . mysqli_error($enlace));
}

// Consultar los productos de la categoría "Frutas"
$sqlProductosFrutas = "
    SELECT p.id, p.nombre, p.descripcion, p.precio, i.url_imagen
    FROM productos p
    LEFT JOIN imagenes_productos i ON p.id = i.id_producto
    WHERE p.id_categoria = ?
";
$stmtFrutas = mysqli_prepare($enlace, $sqlProductosFrutas);
mysqli_stmt_bind_param($stmtFrutas, 'i', $categoriaFrutas);
mysqli_stmt_execute($stmtFrutas);
$resultadoProductosFrutas = mysqli_stmt_get_result($stmtFrutas);
if ($resultadoProductosFrutas) {
    $productosFrutas = mysqli_fetch_all($resultadoProductosFrutas, MYSQLI_ASSOC);
} else {
    die('Error al recuperar los productos: ' . mysqli_error($enlace));
}
mysqli_stmt_close($stmtFrutas);

// Consultar los productos de la categoría "Tortas"
$sqlProductosTortas = "
    SELECT p.id, p.nombre, p.descripcion, p.precio, i.url_imagen
    FROM productos p
    LEFT JOIN imagenes_productos i ON p.id = i.id_producto
    WHERE p.id_categoria = ?
";
$stmtTortas = mysqli_prepare($enlace, $sqlProductosTortas);
mysqli_stmt_bind_param($stmtTortas, 'i', $categoriaTortas);
mysqli_stmt_execute($stmtTortas);
$resultadoProductosTortas = mysqli_stmt_get_result($stmtTortas);
if ($resultadoProductosTortas) {
    $productosTortas = mysqli_fetch_all($resultadoProductosTortas, MYSQLI_ASSOC);
} else {
    die('Error al recuperar los productos: ' . mysqli_error($enlace));
}
mysqli_stmt_close($stmtTortas);

// Consultar los productos de la categoría "Chocolates"
$sqlProductosChocolates = "
    SELECT p.id, p.nombre, p.descripcion, p.precio, i.url_imagen
    FROM productos p
    LEFT JOIN imagenes_productos i ON p.id = i.id_producto
    WHERE p.id_categoria = ?
";
$stmtChocolates = mysqli_prepare($enlace, $sqlProductosChocolates);
mysqli_stmt_bind_param($stmtChocolates, 'i', $categoriaChocolates);
mysqli_stmt_execute($stmtChocolates);
$resultadoProductosChocolates = mysqli_stmt_get_result($stmtChocolates);
if ($resultadoProductosChocolates) {
    $productosChocolates = mysqli_fetch_all($resultadoProductosChocolates, MYSQLI_ASSOC);
} else {
    die('Error al recuperar los productos: ' . mysqli_error($enlace));
}
mysqli_stmt_close($stmtChocolates);

mysqli_close($enlace);
?>
<!DOCTYPE html>
<html lang="es">

<?php include("includes/head.php"); ?>

<body>

<?php include("includes/header.php"); ?>

<main class="main-content">
   <section class="products" id="lista-1">
       <h2>Nuestros Productos de Frutas</h2> 
       <p>Descubre nuestra selección de frutas frescas y deliciosas.</p>
   </section>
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

    </section>

   <section class="presentacion bg-purple py-5">
       <div class="container">
           <h1>Categoría Helados</h1>
           <div class="row align-items-center">
               <button id="prev" class="btn btn-light me-3" aria-label="Anterior">‹</button>
               <div class="col overflow-hidden">
                   <div class="d-flex flex-nowrap" id="carousel">
                       <?php if ($productosFrutas): ?>
                           <?php foreach ($productosFrutas as $producto): ?>
                               <div class="card product-card me-3">
                                   <a href="detalle_producto.php?id=<?php echo $producto['id']; ?>">
                                       <img src="imagenes/<?php echo htmlspecialchars($producto['url_imagen']); ?>" class="card-img-top product-img frutas" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                                   </a>
                               </div>
                           <?php endforeach; ?>
                       <?php else: ?>
                           <p>No hay productos disponibles en esta categoría.</p>
                       <?php endif; ?>
                   </div>
               </div>
               <button id="next" class="btn btn-light ms-3" aria-label="Siguiente">›</button>
           </div>
       </div>
   </section>

   <section class="presentacion bg-purple py-5">
       <div class="container">
           <h1>Tortas</h1>
           <div class="row align-items-center">
               <button id="prev-tortas" class="btn btn-light me-3" aria-label="Anterior">‹</button>
               <div class="col overflow-hidden">
                   <div class="d-flex flex-nowrap" id="carousel-tortas">
                       <?php if ($productosTortas): ?>
                           <?php foreach ($productosTortas as $producto): ?>
                               <div class="card product-card me-3">
                                   <a href="detalle_producto.php?id=<?php echo $producto['id']; ?>">
                                       <img src="imagenes/<?php echo htmlspecialchars($producto['url_imagen']); ?>" class="card-img-top product-img tortas" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                                   </a>
                               </div>
                           <?php endforeach; ?>
                       <?php else: ?>
                           <p>No hay productos disponibles en esta categoría.</p>
                       <?php endif; ?>
                   </div>
               </div>
               <button id="next-tortas" class="btn btn-light ms-3" aria-label="Siguiente">›</button>
           </div>
       </div>
   </section>

  
 
   <div class="video-containe ab">
    <iframe width="560" height="315" src="https://www.youtube.com/embed/5u1wa85SfUc?si=QU_GY9MfTqI7JxQE" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
    <div class="video-description">
        <h2 class="video-title">Título del Video</h2>
        <p class="video-text">
            Este es un breve resumen del video. Aquí puedes describir el contenido del video, su propósito, y lo que los espectadores pueden esperar aprender o disfrutar al verlo. Asegúrate de hacer la descripción interesante y relevante para captar la atención del público.
        </p>
        <a href="https://www.youtube.com/watch?v=5u1wa85SfUc" class="video-link" target="_blank">Ver en YouTube</a>
    </div>
</div>
</main>

<?php include("includes/footer.php"); ?>

<!-- Incluye el script para el carrusel -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const carouselFrutas = document.getElementById('carousel');
        const prevButtonFrutas = document.getElementById('prev');
        const nextButtonFrutas = document.getElementById('next');
        const carouselTortas = document.getElementById('carousel-tortas');
        const prevButtonTortas = document.getElementById('prev-tortas');
        const nextButtonTortas = document.getElementById('next-tortas');
        const carouselChocolates = document.getElementById('carousel-chocolates');
        const prevButtonChocolates = document.getElementById('prev-chocolates');
        const nextButtonChocolates = document.getElementById('next-chocolates');

        // Función para avanzar el carrusel
        const scrollNext = (carousel) => {
            carousel.scrollBy({
                left: 250, // Cambia este valor para ajustar la distancia del scroll
                behavior: 'smooth'
            });
        };

        // Función para retroceder el carrusel
        const scrollPrev = (carousel) => {
            carousel.scrollBy({
                left: -250, // Cambia este valor para ajustar la distancia del scroll
                behavior: 'smooth'
            });
        };

        // Añadir eventos a los botones
        nextButtonFrutas.addEventListener('click', () => scrollNext(carouselFrutas));
        prevButtonFrutas.addEventListener('click', () => scrollPrev(carouselFrutas));
        nextButtonTortas.addEventListener('click', () => scrollNext(carouselTortas));
        prevButtonTortas.addEventListener('click', () => scrollPrev(carouselTortas));
        nextButtonChocolates.addEventListener('click', () => scrollNext(carouselChocolates));
        prevButtonChocolates.addEventListener('click', () => scrollPrev(carouselChocolates));
    });
</script>

<style>
    .ab{
        margin-top: 40px;
        margin-left: 600px;
    }
        .video-container {
            display: flex;
            gap: 20px; /* Espacio entre el video y la descripción */
            margin: 20px 0; /* Margen alrededor del contenedor */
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
    
/* Estilos para el carrusel de productos */
.presentacion {
    position: relative;
    background: orchid; /* Fondo morado oscuro */
}

#carousel, #carousel-tortas, #carousel-chocolates {
    overflow-x: hidden; /* Ocultar la barra de desplazamiento horizontal */
    white-space: nowrap;
    scroll-behavior: smooth; /* Añade suavidad al scroll */
}

.product-card {
    min-width: 300px; /* Aumenta el tamaño de las tarjetas de productos */
}

.product-img {
    height: 200px; /* Aumenta la altura de las imágenes de productos */
    object-fit: cover;
    transition: filter 0.3s ease; /* Añade una transición suave para el cambio de filtro */
}

.product-img.frutas {
    height: 250px; /* Aumenta la altura de las imágenes de frutas */
}

.product-img.tortas {
    height: 200px; /* Altura estándar para las imágenes de tortas */
}

.product-img.chocolates {
    height: 200px; /* Altura estándar para las imágenes de chocolates */
}

.product-img:hover {
    filter: contrast(1.5); /* Aumenta el contraste al pasar el mouse por encima */
}

#prev, #next, #prev-tortas, #next-tortas, #prev-chocolates, #next-chocolates {
    background-color: white;
    border: 1px solid #ccc;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 24px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.3);
}

#prev:hover, #next:hover, #prev-tortas:hover, #next-tortas:hover, #prev-chocolates:hover, #next-chocolates:hover {
    background-color: #eee;
}

#prev:focus, #next:focus, #prev-tortas:focus, #next-tortas:focus, #prev-chocolates:focus, #next-chocolates:focus {
    outline: none;
}

/* Estilos para la sección de categorías */
.categories {
    background-color: #f8f9fa; /* Fondo gris claro */
}

.categories h2 {
    text-align: center;
    margin-bottom: 1.5rem;
}

.categories .btn {
    background-color: #007bff;
    color: white;
    font-size: 1.1rem;
}

.categories .btn:hover {
    background-color: #0056b3;
}
</style>

</body>
</html>
