<?php
session_start();
include("../includes/conexion.php");

// Verificar si el usuario es un administrador
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Verificar que el formulario fue enviado usando POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Variables del formulario
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $precio = $_POST['precio'] ?? '';
    $stock = $_POST['stock'] ?? '';
    $categoria = $_POST['categoria'] ?? '';

    // Validar datos del formulario
    if (empty($nombre) || empty($descripcion) || empty($precio) || empty($stock) || empty($categoria)) {
        header('Location: agregar_producto.php?status=error&message=Todos los campos son obligatorios.');
        exit;
    }

    // Subida de imagen
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $archivoImagen = $_FILES['imagen'];
        $nombreArchivo = basename($archivoImagen['name']);
        $rutaTemporal = $archivoImagen['tmp_name'];
        $directorioImagenes = $_SERVER['DOCUMENT_ROOT'] . "/PRUEBA3/imagenes/";

        // Verificar si el directorio existe, si no, crearlo
        if (!file_exists($directorioImagenes)) {
            mkdir($directorioImagenes, 0777, true); // Crear el directorio con permisos adecuados
        }

        $rutaDestino = $directorioImagenes . $nombreArchivo;

        // Validar que el archivo es una imagen
        $extensionesPermitidas = ['jpg', 'jpeg', 'png', 'gif'];
        $extensionArchivo = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));

        if (!in_array($extensionArchivo, $extensionesPermitidas)) {
            header('Location: agregar_producto.php?status=error&message=Tipo de archivo no permitido. Solo se aceptan imágenes jpg, jpeg, png, gif.');
            exit;
        }

        // Mover el archivo a la carpeta de imágenes
        if (move_uploaded_file($rutaTemporal, $rutaDestino)) {
            // Insertar datos del producto en la base de datos
            $sqlInsertarProducto = "
                INSERT INTO productos (nombre, descripcion, precio, stock, id_categoria, fecha_creacion)
                VALUES (?, ?, ?, ?, ?, NOW())
            ";
            $stmt = mysqli_prepare($enlace, $sqlInsertarProducto);
            mysqli_stmt_bind_param($stmt, 'ssdii', $nombre, $descripcion, $precio, $stock, $categoria);
            if (mysqli_stmt_execute($stmt)) {
                $idProducto = mysqli_insert_id($enlace);

                // Insertar la imagen del producto en la base de datos
                $sqlInsertarImagen = "
                    INSERT INTO imagenes_productos (id_producto, url_imagen, fecha_subida)
                    VALUES (?, ?, NOW())
                ";
                $stmt = mysqli_prepare($enlace, $sqlInsertarImagen);
                mysqli_stmt_bind_param($stmt, 'is', $idProducto, $nombreArchivo);
                if (mysqli_stmt_execute($stmt)) {
                    header('Location: agregar_producto.php?status=success&message=Producto agregado exitosamente.');
                } else {
                    header('Location: agregar_producto.php?status=error&message=Error al agregar la imagen del producto: ' . mysqli_error($enlace));
                }
            } else {
                header('Location: agregar_producto.php?status=error&message=Error al agregar el producto: ' . mysqli_error($enlace));
            }
        } else {
            header('Location: agregar_producto.php?status=error&message=Error al mover el archivo de imagen.');
        }
    } else {
        header('Location: agregar_producto.php?status=error&message=No se ha subido ninguna imagen o se produjo un error.');
    }

    mysqli_close($enlace);
} else {
    header('Location: agregar_producto.php?status=error&message=Método de solicitud inválido. Debe ser POST.');
}
?>
