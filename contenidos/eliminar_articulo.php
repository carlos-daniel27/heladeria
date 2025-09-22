<?php
include("includes/conexion.php");

$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "DELETE FROM articulos WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    echo "Artículo eliminado exitosamente.";
}
?>

<form method="POST" action="">
    <p>¿Estás seguro de que deseas eliminar este artículo?</p>
    <input type="submit" value="Eliminar Artículo">
</form>
