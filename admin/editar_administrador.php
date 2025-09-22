<?php
session_start();
include("../includes/conexion.php");

$mensajeError = '';
$mensajeExito = '';
$admin = [];

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actualizar'])) {
        $nombre = $_POST['nombre'];
        $apellido_paterno = $_POST['apellido_paterno'];
        $apellido_materno = $_POST['apellido_materno'];
        $email = $_POST['email'];
        $direccion = $_POST['direccion'];
        $fecha_nacimiento = $_POST['fecha_nacimiento'];
        $telefono = $_POST['telefono'];
        $usuario_tipo = $_POST['usuario_tipo'];

        if (empty($nombre) || empty($apellido_paterno) || empty($email) || empty($usuario_tipo)) {
            $mensajeError = 'Todos los campos marcados con * son obligatorios.';
        } elseif (!in_array($usuario_tipo, ['admin', 'cliente'])) {
            $mensajeError = 'Tipo de usuario no válido.';
        } else {
            $sql = "UPDATE usuarios SET nombre=?, apellido_paterno=?, apellido_materno=?, email=?, direccion=?, fecha_nacimiento=?, telefono=?, usuario_tipo=? WHERE id=?";
            $stmt = mysqli_prepare($enlace, $sql);

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ssssssssi", $nombre, $apellido_paterno, $apellido_materno, $email, $direccion, $fecha_nacimiento, $telefono, $usuario_tipo, $id);
                $ejecutarActualizar = mysqli_stmt_execute($stmt);

                if ($ejecutarActualizar) {
                    $mensajeExito = 'Administrador actualizado correctamente.';
                } else {
                    $mensajeError = 'Error al actualizar el administrador: ' . mysqli_error($enlace);
                }

                mysqli_stmt_close($stmt);
            } else {
                $mensajeError = 'Error al preparar la consulta de actualización: ' . mysqli_error($enlace);
            }
        }
    } else {
        $sql = "SELECT nombre, apellido_paterno, apellido_materno, email, direccion, fecha_nacimiento, telefono, usuario_tipo FROM usuarios WHERE id = ?";
        $stmt = mysqli_prepare($enlace, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);
            $resultado = mysqli_stmt_get_result($stmt);

            if ($resultado && mysqli_num_rows($resultado) > 0) {
                $admin = mysqli_fetch_assoc($resultado);
            } else {
                $mensajeError = 'Administrador no encontrado.';
            }

            mysqli_stmt_close($stmt);
        } else {
            $mensajeError = 'Error al preparar la consulta: ' . mysqli_error($enlace);
        }
    }
} else {
    $mensajeError = 'ID de administrador no proporcionado.';
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">
<body>
    <main>
        <section>
            <div class="containers logins-forms">
                <h1 class="forms-titles">Editar Administrador</h1>

                <?php if (!empty($mensajeError)): ?>
                    <div class="errors">
                        <?php echo htmlspecialchars($mensajeError); ?>
                    </div>
                <?php elseif (!empty($mensajeExito)): ?>
                    <div class="success">
                        <?php echo htmlspecialchars($mensajeExito); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($admin)): ?>
                    <form method="post">
                        <label for="nombre" class="forms-labels">Nombre: *</label>
                        <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($admin['nombre']); ?>" class="forms-inputs" required>

                        <label for="apellido_paterno" class="forms-labels">Apellido Paterno: *</label>
                        <input type="text" name="apellido_paterno" id="apellido_paterno" value="<?php echo htmlspecialchars($admin['apellido_paterno']); ?>" class="forms-inputs" required>

                        <label for="apellido_materno" class="forms-labels">Apellido Materno:</label>
                        <input type="text" name="apellido_materno" id="apellido_materno" value="<?php echo htmlspecialchars($admin['apellido_materno']); ?>" class="forms-inputs">

                        <label for="email" class="forms-labels">Correo Electrónico: *</label>
                        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($admin['email']); ?>" class="forms-inputs" required>

                        <label for="direccion" class="forms-labels">Dirección:</label>
                        <input type="text" name="direccion" id="direccion" value="<?php echo htmlspecialchars($admin['direccion']); ?>" class="forms-inputs">

                        <label for="fecha_nacimiento" class="forms-labels">Fecha de Nacimiento:</label>
                        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo htmlspecialchars($admin['fecha_nacimiento']); ?>" class="forms-inputs">

                        <label for="telefono" class="forms-labels">Teléfono:</label>
                        <input type="text" name="telefono" id="telefono" value="<?php echo htmlspecialchars($admin['telefono']); ?>" class="forms-inputs">
                        
                        <label for="usuario_tipo" class="forms-labels">Tipo de Usuario: *</label>
                        <select name="usuario_tipo" id="usuario_tipo" class="forms-inputs" required>
                            <option value="">Seleccionar Tipo de Usuario</option>
                            <option value="admin" <?php if ($admin['usuario_tipo'] == 'admin') echo 'selected'; ?>>Administrador</option>
                            <option value="cliente" <?php if ($admin['usuario_tipo'] == 'cliente') echo 'selected'; ?>>Cliente</option>
                        </select>
                        
                        <input type="submit" name="actualizar" class="forms-buttons" value="Actualizar Administrador">
                        <a href="ver_administrador.php" class="forms-links">Ver Administradores</a>
                    </form>
                <?php endif; ?>
            </div>
        </section>
    </main>
</
