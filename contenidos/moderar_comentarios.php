<?php
include("includes/conexion.php");

$comentarios = $pdo->query("SELECT * FROM comentarios WHERE moderado = 0")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $estado = $_POST['estado'];

    $sql = "UPDATE comentarios SET moderado = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$estado, $id]);

    echo "Comentario actualizado exitosamente.";
}
?>

<form method="POST" action="">
    <select name="id">
        <?php foreach ($comentarios as $comentario): ?>
            <option value="<?= $comentario['id'] ?>"><?= $comentario['contenido'] ?></option>
        <?php endforeach; ?>
    </select>
    Estado:
    <select name="estado">
        <option value="1">Aprobar</option>
        <option value="0">Rechazar</option>
    </select>
    <input type="submit" value="Actualizar Estado">
</form>
