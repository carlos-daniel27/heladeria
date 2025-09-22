
<?php
session_start();

// Incluir el archivo de conexión a la base de datos
include("includes/conexion.php");


    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['publicar'])) {
        $admin_id = $_POST['admin_id'];
        $título = $_POST['título'];
        $contenido = $_POST['contenido'];

        // Preparar la consulta SQL para insertar datos
        $insertarAnuncio = "INSERT INTO anuncios (admin_id, título, contenido) 
                            VALUES (?, ?, ?)";

        // Preparar la consulta
        $stmt = mysqli_prepare($enlace, $insertarAnuncio);
        mysqli_stmt_bind_param($stmt, "iss", $admin_id, $título, $contenido);

        // Ejecutar la consulta
        $ejecutarInsertar = mysqli_stmt_execute($stmt);

        if ($ejecutarInsertar) {
            echo "<p>Anuncio publicado correctamente.</p>";
        } else {
            echo "<p>Error al publicar el anuncio.</p>";
        }

        // Cerrar la consulta preparada
        mysqli_stmt_close($stmt);
    }
    ?>