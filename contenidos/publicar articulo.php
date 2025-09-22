<?php
include("includes/conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];

    $sql = "INSERT INTO articulos (titulo, contenido, fecha_publicacion) VALUES (?, ?, NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $contenido]);

    echo "Artículo publicado exitosamente.";
}
?>

<form method="POST" action="">
    Título: <input type="text" name="titulo" required><br>
    Contenido:<br>
    <textarea name="contenido" rows="10" cols="30" required></textarea><br>
    <input type="submit" value="Publicar Artículo">
</form>
