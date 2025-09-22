<?php
include("includes/conexion.php");

$id = $_GET['id'];
$articulo = $pdo->query("SELECT * FROM articulos WHERE id = $id")->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];

    $sql = "UPDATE articulos SET titulo = ?, contenido = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $contenido, $id]);

    echo "Artículo actualizado exitosamente.";
}
?>

<form method="POST" action="">
    Título: <input type="text" name="titulo" value="<?= $articulo['titulo'] ?>" required><br>
    Contenido:<br>
    <textarea name="contenido" rows="10" cols="30" required><?= $articulo['contenido'] ?></textarea><br>
    <input type="submit" value="Actualizar Artículo">
</form>
