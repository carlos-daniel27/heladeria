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
    $idProducto = $_POST['id'] ?? '';
    $nombre = $_POST['nombre'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $precio = $_POST['precio'] ?? '';
    $stock = $_POST['stock'] ?? '';
    $categoria = $_POST['categoria'] ?? '';

    if (empty($idProducto) || !is_numeric($idProducto) || empty($nombre) || empty($descripcion) || empty($precio) || empty($stock) || empty($categoria)) {
        header('Location: editar_producto.php?id=' . $idProducto . '&status=error&message=Todos los campos son obligatorios.');
        exit;
    }

    // Preparar la actualización de datos del producto
    $sqlActualizarProducto = "
        UPDATE productos
        SET nombre = ?, descripcion = ?, precio = ?, stock = ?, id_categoria = ?
        WHERE id = ?
    ";
    $stmt = mysqli_prepare($enlace, $sqlActualizarProducto);
    mysqli_stmt_bind_param($stmt, 'ssdiii', $nombre, $descripcion, $precio, $stock, $categoria, $idProducto);
    if (mysqli_stmt_execute($stmt)) {
        // Verificar si se subió una nueva imagen
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == UPLOAD_ERR_OK) {
            $urlImagen = $_FILES['imagen']['name'];
            $tempPath = $_FILES['imagen']['tmp_name'];
            $uploadPath = "../imagenes/" . basename($urlImagen);

            if (move_uploaded_file($tempPath, $uploadPath)) {
                // Eliminar la imagen antigua
                $sqlEliminarImagen = "DELETE FROM imagenes_productos WHERE id_producto = ?";
                $stmtEliminarImagen = mysqli_prepare($enlace, $sqlEliminarImagen);
                mysqli_stmt_bind_param($stmtEliminarImagen, 'i', $idProducto);
                mysqli_stmt_execute($stmtEliminarImagen);

                // Insertar la nueva imagen
                $sqlInsertarImagen = "INSERT INTO imagenes_productos (id_producto, url_imagen) VALUES (?, ?)";
                $stmtInsertarImagen = mysqli_prepare($enlace, $sqlInsertarImagen);
                mysqli_stmt_bind_param($stmtInsertarImagen, 'is', $idProducto, $urlImagen);
                mysqli_stmt_execute($stmtInsertarImagen);
            } else {
                header('Location: editar_producto.php?id=' . $idProducto . '&status=error&message=Error al subir la imagen.');
                exit;
            }
        }

        // Redirigir con mensaje de éxito
        header('Location: editar_producto.php?id=' . $idProducto . '&status=success&message=Producto actualizado exitosamente.');
    } else {
        header('Location: editar_producto.php?id=' . $idProducto . '&status=error&message=Error al actualizar el producto.');
    }

    mysqli_close($enlace);
    exit;
} else {
    header('Location: ../index.php');
    exit;
}
