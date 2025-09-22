<?php
include 'includes/conexion.php';

// Verificar si se enviaron los datos
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $precio = $_POST["precio"];
    
    // Manejar la imagen
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["imagen"]["name"]);
    $imagen_url = $target_file;
    move_uploaded_file($_FILES["imagen"]["tmp_name"], $target_file);

    // Insertar datos en la base de datos
    $sql = "INSERT INTO productos (nombre, descripcion, precio, imagen_url)
    VALUES ('$nombre', '$descripcion', '$precio', '$imagen_url')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Nuevo producto agregado exitosamente";
    } else {
        
    }

    $conn->close();
}

?>

