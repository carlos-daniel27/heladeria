

<!DOCTYPE html>
<html lang="es">

<?php
include("includes/head.php");
?>

<body>
<?php
include("includes/header.php");
?>
    <?php
include("procesa/procesar_datos_personales.php");
?>
    <div class="container">
        <h1>Datos Personales</h1>
        <form method="post">
            <label>Nombre:</label><br>
            <input type="text" name="nombre" value="<?php echo $nombre; ?>" class="input-field"><br>
            <label>Apellido Paterno:</label><br>
            <input type="text" name="apellido_paterno" value="<?php echo $apellido_paterno; ?>" class="input-field"><br>
            <label>Apellido Materno:</label><br>
            <input type="text" name="apellido_materno" value="<?php echo $apellido_materno; ?>" class="input-field"><br>
            <label>Correo electrónico:</label><br>
            <input type="email" name="email" value="<?php echo $email; ?>" class="input-field" readonly><br>
            <label>Dirección:</label><br>
            <input type="text" name="dirección" value="<?php echo $dirección; ?>" class="input-field"><br>
            <label>Fecha de Nacimiento:</label><br>
            <input type="date" name="fecha_nacimiento" value="<?php echo $fecha_nacimiento; ?>" class="input-field" readonly><br>
            <label>Teléfono:</label><br>
            <input type="text" name="teléfono" value="<?php echo $teléfono; ?>" class="input-field"><br>

            <input type="submit" name="actualizar" value="Actualizar Datos" class="btn-submit">
            <input type="submit" name="eliminar" value="Eliminar Cuenta" onclick="return confirm('¿Estás seguro de que deseas eliminar tu cuenta? Esta acción no se puede deshacer.')" class="btn-delete">
        </form>
    </div>



<?php
include("includes/footer.php");
?>


</body>

</html>
