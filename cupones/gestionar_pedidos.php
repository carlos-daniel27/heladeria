<?php
session_start();
include("../includes/conexion.php");

// Verificar si el usuario es un administrador
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Inicializar variables de mensaje
$mensaje = '';
if (isset($_GET['mensaje'])) {
    $mensaje = htmlspecialchars($_GET['mensaje']);
}

// Obtener el ID del pedido de la URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: ver_pedidos.php?mensaje=Error: ID de pedido inválido.');
    exit;
}

$id_pedido = intval($_GET['id']);

// Procesar la actualización del estado del pedido
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['id_pedido']) || !is_numeric($_POST['id_pedido']) || !isset($_POST['estado'])) {
        header('Location: gestionar_pedidos.php?id=' . $id_pedido . '&mensaje=Error: Datos inválidos.');
        exit;
    }

    $id_pedido = intval($_POST['id_pedido']);
    $estado = mysqli_real_escape_string($enlace, $_POST['estado']);

    // Actualizar el estado del pedido en la base de datos
    $sql = "UPDATE pedidos SET estado='$estado' WHERE id=$id_pedido";
    if (mysqli_query($enlace, $sql)) {
        header('Location: gestionar_pedidos.php?id=' . $id_pedido . '&mensaje=Estado del pedido actualizado correctamente.');
        exit;
    } else {
        header('Location: gestionar_pedidos.php?id=' . $id_pedido . '&mensaje=Error al actualizar el estado del pedido: ' . mysqli_error($enlace));
        exit;
    }
}

// Obtener el pedido y sus detalles
$sqlPedido = "SELECT p.id, u.nombre, u.apellido_paterno, p.fecha_pedido, p.total, p.estado, p.direccion_envio
              FROM pedidos p
              JOIN usuarios u ON p.id_usuario = u.id
              WHERE p.id = $id_pedido";
$resultadoPedido = mysqli_query($enlace, $sqlPedido);
if (!$resultadoPedido || mysqli_num_rows($resultadoPedido) === 0) {
    header('Location: ver_pedidos.php?mensaje=Error: Pedido no encontrado.');
    exit;
}

$pedido = mysqli_fetch_assoc($resultadoPedido);

// Obtener los detalles del pedido
$sqlDetalles = "SELECT dp.id, pr.nombre, dp.cantidad, dp.precio, dp.subtotal
                FROM detalle_pedidos dp
                JOIN productos pr ON dp.id_producto = pr.id
                WHERE dp.id_pedido = $id_pedido";
$resultadoDetalles = mysqli_query($enlace, $sqlDetalles);
if (!$resultadoDetalles) {
    die('Error al recuperar los detalles del pedido: ' . mysqli_error($enlace));
}

mysqli_close($enlace);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <style>
        .containere {
            width: 70%;
            margin-left: 1%;
            margin-right: 5%;
            margin-left: 300px;
        }
        .aa{
            margin-right: 10px;
            margin-left: 1000px;
            margin-bottom: 20px;

        }
        .table {
            font-size: 0.9rem; /* Reducir tamaño de fuente de la tabla */
        }
    </style>
</head>
<body>
    <main class="containere my-5">
        <section class="mb-5">
            <?php include("../includes/herader_admin.php"); ?>
            </div><a href="ver_pedido.php"><button  class="btn btn-primary aa ">volver</button></a>
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="card-title text-center mb-4">Gestionar Pedido #<?php echo $pedido['id']; ?></h1>

                    <!-- Mensaje de éxito o error -->
                    <?php if ($mensaje): ?>
                        <?php if (strpos($mensaje, 'Error') !== false): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $mensaje; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo $mensaje; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <h5>Información del Pedido</h5>
                    <p><strong>Cliente:</strong> <?php echo htmlspecialchars($pedido['nombre'] . ' ' . $pedido['apellido_paterno']); ?></p>
                    <p><strong>Fecha del Pedido:</strong> <?php echo htmlspecialchars($pedido['fecha_pedido']); ?></p>
                    <p><strong>Total:</strong> $<?php echo number_format($pedido['total'], 2); ?></p>
                    <p><strong>Estado:</strong> <?php echo htmlspecialchars(ucfirst($pedido['estado'])); ?></p>
                    <p><strong>Dirección de Envío:</strong> <?php echo htmlspecialchars($pedido['direccion_envio']); ?></p>

                    <h5>Detalles del Pedido</h5>
                    <table class="table table-striped mb-4">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($detalle = mysqli_fetch_assoc($resultadoDetalles)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($detalle['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($detalle['cantidad']); ?></td>
                                    <td>$<?php echo number_format($detalle['precio'], 2); ?></td>
                                    <td>$<?php echo number_format($detalle['subtotal'], 2); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>

                    <form action="gestionar_pedidos.php?id=<?php echo $pedido['id']; ?>" method="post">
                        <input type="hidden" name="id_pedido" value="<?php echo $pedido['id']; ?>">
                        <div class="mb-3">
                            <label for="estado" class="form-label">Actualizar Estado</label>
                            <select id="estado" name="estado" class="form-select" required>
                                <option value="pendiente" <?php echo $pedido['estado'] === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                <option value="procesando" <?php echo $pedido['estado'] === 'procesando' ? 'selected' : ''; ?>>Procesando</option>
                                <option value="completado" <?php echo $pedido['estado'] === 'completado' ? 'selected' : ''; ?>>Completado</option>
                                <option value="cancelado" <?php echo $pedido['estado'] === 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Actualizar Estado</button>
                  
                    </form>
                   
                </div>
         
        </section>
    </main>

    <?php include("../includes/a_footer.php"); ?>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
