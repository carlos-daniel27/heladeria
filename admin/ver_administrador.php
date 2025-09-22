<?php
session_start();
include("../includes/conexion.php");

$mensajeError = '';
$administradores = [];

$sql = "SELECT id, nombre, apellido_paterno, apellido_materno, email, direccion, fecha_nacimiento, telefono, usuario_tipo FROM usuarios WHERE usuario_tipo = 'admin'";
$resultado = mysqli_query($enlace, $sql);

if ($resultado) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $administradores[] = $fila;
    }
} else {
    $mensajeError = 'Error al recuperar los administradores: ' . mysqli_error($enlace);
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">
<body>
    <main>
        <section>
            <div class="containers logins-forms">
                <h1 class="forms-titles">Lista de Administradores</h1>

                <?php if (!empty($mensajeError)): ?>
                    <div class="errors">
                        <?php echo htmlspecialchars($mensajeError); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($administradores)): ?>
                    <table class="forms-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Apellido Paterno</th>
                                <th>Apellido Materno</th>
                                <th>Email</th>
                                <th>Dirección</th>
                                <th>Fecha de Nacimiento</th>
                                <th>Teléfono</th>
                                <th>Tipo de Usuario</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($administradores as $admin): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($admin['id']); ?></td>
                                    <td><?php echo htmlspecialchars($admin['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($admin['apellido_paterno']); ?></td>
                                    <td><?php echo htmlspecialchars($admin['apellido_materno']); ?></td>
                                    <td><?php echo htmlspecialchars($admin['email']); ?></td>
                                    <td><?php echo htmlspecialchars($admin['direccion']); ?></td>
                                    <td><?php echo htmlspecialchars($admin['fecha_nacimiento']); ?></td>
                                    <td><?php echo htmlspecialchars($admin['telefono']); ?></td>
                                    <td><?php echo htmlspecialchars($admin['usuario_tipo']); ?></td>
                                    <td>
                                        <a href="editar_administrador.php?id=<?php echo $admin['id']; ?>">Editar</a>
                                        <a href="eliminar_administrador.php?id=<?php echo $admin['id']; ?>" onclick="return confirm('¿Estás seguro de que deseas eliminar este administrador?');">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>No se encontraron administradores.</p>
                <?php endif; ?>
                
              
                <a href="ver_usuarios.php" class="forms-links">Ver Todos los Usuarios</a>
            </div>
        </section>
    </main>
</body>
</html>
