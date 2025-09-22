<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['email'])) {
    // Si no está autenticado, redirigir a la página de inicio de sesión
    header("Location: login.php");
    exit();
}

include("includes/conexion.php");

$email = $_SESSION['email'];

// Consulta para obtener los datos del usuario
$consulta = "SELECT nombre, apellido_paterno, apellido_materno, email, dirección, fecha_nacimiento, teléfono FROM usuarios WHERE email = ?";
$stmt = mysqli_prepare($enlace, $consulta);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if ($fila = mysqli_fetch_assoc($resultado)) {
        // Datos del usuario encontrados
        $nombre = htmlspecialchars($fila['nombre']);
        $apellido_paterno = htmlspecialchars($fila['apellido_paterno']);
        $apellido_materno = htmlspecialchars($fila['apellido_materno']);
        $email = htmlspecialchars($fila['email']);
        $dirección = htmlspecialchars($fila['dirección']);
        $fecha_nacimiento = htmlspecialchars($fila['fecha_nacimiento']);
        $teléfono = htmlspecialchars($fila['teléfono']);
    } else {
        // No se encontraron datos del usuario (manejar caso de error)
        echo "No se encontraron datos del usuario.";
        exit();
    }

    mysqli_stmt_close($stmt);
} else {
    // Error en la preparación de la consulta (manejar caso de error)
    echo "Error al preparar la consulta.";
    exit();
}

// Función para actualizar datos del usuario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actualizar'])) {
    // Obtener los datos del formulario
    $nombre_nuevo = $_POST['nombre'];
    $apellido_paterno_nuevo = $_POST['apellido_paterno'];
    $apellido_materno_nuevo = $_POST['apellido_materno'];
    $dirección_nueva = $_POST['dirección'];
    $teléfono_nuevo = $_POST['teléfono'];

    // Preparar la consulta SQL para actualizar los datos
    $actualizarDatos = "UPDATE usuarios SET nombre=?, apellido_paterno=?, apellido_materno=?, dirección=?, teléfono=? WHERE email=?";
    $stmt = mysqli_prepare($enlace, $actualizarDatos);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssssss", $nombre_nuevo, $apellido_paterno_nuevo, $apellido_materno_nuevo, $dirección_nueva, $teléfono_nuevo, $email);
        $ejecutarActualizar = mysqli_stmt_execute($stmt);

        if ($ejecutarActualizar) {
            echo "<div class='success'>Datos actualizados correctamente.</div>";
            // Actualizar variables para mostrar los datos actualizados
            $nombre = $nombre_nuevo;
            $apellido_paterno = $apellido_paterno_nuevo;
            $apellido_materno = $apellido_materno_nuevo;
            $dirección = $dirección_nueva;
            $teléfono = $teléfono_nuevo;
        } else {
            echo "<div class='error'>Error al actualizar los datos.</div>";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<div class='error'>Error al preparar la consulta de actualización.</div>";
    }
}

// Función para eliminar la cuenta del usuario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['eliminar'])) {
    // Preparar la consulta SQL para eliminar la cuenta
    $eliminarCuenta = "DELETE FROM usuarios WHERE email=?";
    $stmt = mysqli_prepare($enlace, $eliminarCuenta);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        $ejecutarEliminar = mysqli_stmt_execute($stmt);

        if ($ejecutarEliminar) {
            // Eliminación exitosa, redirigir a la página de inicio de sesión
            session_destroy();
            header("Location: login.php");
            exit();
        } else {
            echo "<div class='error'>Error al eliminar la cuenta.</div>";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "<div class='error'>Error al preparar la consulta de eliminación.</div>";
    }
}

mysqli_close($enlace);
?>