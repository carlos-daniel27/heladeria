<?php
include("config.php"); // Asegúrate de que la ruta es correcta

// Inicializa la sesión
session_start();

// Verifica si el usuario es un administrador
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

// Obtén la conexión a la base de datos
$enlace = getDbConnection();

// Inicializa variables para los mensajes
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $colorBoton = $_POST['colorBoton'];
    $fuente = $_POST['fuente'];
    $tamanoFuente = $_POST['tamanoFuente'];

    // Asegúrate de que los valores están escapados para evitar inyecciones SQL
    $colorBoton = mysqli_real_escape_string($enlace, $colorBoton);
    $fuente = mysqli_real_escape_string($enlace, $fuente);
    $tamanoFuente = (int)$tamanoFuente; // Convertir a entero

    // Actualizar configuraciones en la base de datos
    $sql1 = "INSERT INTO configuraciones (clave, valor) VALUES ('colorBoton', '$colorBoton') ON DUPLICATE KEY UPDATE valor='$colorBoton'";
    $sql2 = "INSERT INTO configuraciones (clave, valor) VALUES ('fuente', '$fuente') ON DUPLICATE KEY UPDATE valor='$fuente'";
    $sql3 = "INSERT INTO configuraciones (clave, valor) VALUES ('tamanoFuente', '$tamanoFuente') ON DUPLICATE KEY UPDATE valor='$tamanoFuente'";

    if (mysqli_query($enlace, $sql1) && mysqli_query($enlace, $sql2) && mysqli_query($enlace, $sql3)) {
        $message = 'Configuraciones actualizadas correctamente.';
        $messageType = 'success';
    } else {
        $message = 'Error al actualizar las configuraciones: ' . mysqli_error($enlace);
        $messageType = 'danger';
    }
}

// Recuperar configuraciones actuales
$configuraciones = [];
$resultado = mysqli_query($enlace, "SELECT clave, valor FROM configuraciones");
while ($fila = mysqli_fetch_assoc($resultado)) {
    $configuraciones[$fila['clave']] = $fila['valor'];
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración de Estilos</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.1/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Arial:wght@400;700&family=Verdana:wght@400;700&family=Times+New+Roman:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .btn-primary {
            background-color: <?php echo htmlspecialchars($configuraciones['colorBoton'] ?? '#28a745'); ?>;
            border-color: <?php echo htmlspecialchars($configuraciones['colorBoton'] ?? '#28a745'); ?>;
        }

        .btn-primary:hover {
            background-color: <?php echo htmlspecialchars(darkenColor($configuraciones['colorBoton'] ?? '#28a745')); ?>;
            border-color: <?php echo htmlspecialchars(darkenColor($configuraciones['colorBoton'] ?? '#28a745')); ?>;
        }

        .form-label {
            font-weight: bold;
        }

        /* Función para oscurecer el color */
        <?php
        function darkenColor($color, $percent = 20) {
            $color = str_replace('#', '', $color);
            $r = hexdec(substr($color, 0, 2));
            $g = hexdec(substr($color, 2, 2));
            $b = hexdec(substr($color, 4, 2));

            $r = max(0, min(255, $r - $r * $percent / 100));
            $g = max(0, min(255, $g - $g * $percent / 100));
            $b = max(0, min(255, $b - $b * $percent / 100));

            return sprintf('#%02x%02x%02x', $r, $g, $b);
        }
        ?>
    </style>
</head>

<body>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <?php include("../includes/herader_admin.php"); ?>

    <main class="main-content">
        <section class="configuracion container py-5">
            <h2 class="text-center mb-4">Configuración de Estilos</h2>
            
            <!-- Mensaje de Error o Éxito dentro del formulario -->
            <?php if ($message): ?>
                <div class="alert alert-<?php echo htmlspecialchars($messageType); ?> mb-4">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form action="opciones_generales.php" method="post">
                <div class="mb-3">
                    <label for="colorBoton" class="form-label">Color del Botón:</label>
                    <input type="color" id="colorBoton" name="colorBoton" class="form-control" value="<?php echo htmlspecialchars($configuraciones['colorBoton'] ?? '#28a745'); ?>">
                </div>
                <div class="mb-3">
                    <label for="fuente" class="form-label">Tipo de Fuente:</label>
                    <select id="fuente" name="fuente" class="form-select">
                        <option value="Arial" <?php echo (isset($configuraciones['fuente']) && $configuraciones['fuente'] == 'Arial') ? 'selected' : ''; ?>>Arial</option>
                        <option value="Verdana" <?php echo (isset($configuraciones['fuente']) && $configuraciones['fuente'] == 'Verdana') ? 'selected' : ''; ?>>Verdana</option>
                        <option value="Times New Roman" <?php echo (isset($configuraciones['fuente']) && $configuraciones['fuente'] == 'Times New Roman') ? 'selected' : ''; ?>>Times New Roman</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="tamanoFuente" class="form-label">Tamaño de Fuente:</label>
                    <input type="number" id="tamanoFuente" name="tamanoFuente" class="form-control" value="<?php echo htmlspecialchars($configuraciones['tamanoFuente'] ?? '16'); ?>">
                </div>
                <button type="submit" class="btn btn-primary">Guardar Configuración</button>
            </form>
        </section>
    </main>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.1/js/bootstrap.bundle.min.js"></script>
</body>
</html>
