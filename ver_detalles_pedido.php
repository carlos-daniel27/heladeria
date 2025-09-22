<?php
// Iniciar la sesión
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// Conectar a la base de datos
$host = 'localhost';
$dbname = 'uno';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Obtener el ID del pedido desde la URL
$id_pedido = isset($_GET['id_pedido']) ? intval($_GET['id_pedido']) : 0;

// Obtener los detalles del pedido
$pedido_stmt = $pdo->prepare("
    SELECT p.id, p.fecha_pedido, p.total, p.estado, p.direccion_envio, u.nombre
    FROM pedidos p
    JOIN usuarios u ON p.id_usuario = u.id
    WHERE p.id = ?
");
$pedido_stmt->execute([$id_pedido]);
$pedido = $pedido_stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    die("Pedido no encontrado.");
}

// Obtener los detalles de los productos del pedido
$detalles_stmt = $pdo->prepare("
    SELECT dp.id_producto, pr.nombre, dp.cantidad, dp.precio, dp.subtotal
    FROM detalle_pedidos dp
    JOIN productos pr ON dp.id_producto = pr.id
    WHERE dp.id_pedido = ?
");
$detalles_stmt->execute([$id_pedido]);
$detalles = $detalles_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Pedido</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Enlace a Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .voucher-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            background-color: #f9f9f9;
        }
        .voucher-header, .voucher-footer {
            text-align: center;
        }
        .voucher-header h1, .voucher-footer h2 {
            margin-bottom: 10px;
        }
        .voucher-footer {
            margin-top: 20px;
            text-decoration: none;
        }
        .voucher-details {
            margin-bottom: 20px;
        }
        .voucher-details p {
            margin-bottom: 5px;
        }
        .btn-back {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <main class="container mt-5">
        <div class="voucher-container">
            <div class="voucher-header">
                <h1>Voucher de Pedido</h1>
                <p><strong>¡Gracias por tu compra!</strong></p>
            </div>
            
            <div class="voucher-details">
                <h2>Detalles del Pedido</h2>
                <p><strong>Pedido #:</strong> <?php echo htmlspecialchars($pedido['id']); ?></p>
                <p><strong>Fecha del Pedido:</strong> <?php echo htmlspecialchars($pedido['fecha_pedido']); ?></p>
                <p><strong>Nombre del Usuario:</strong> <?php echo htmlspecialchars($pedido['nombre']); ?></p>
                <p><strong>Estado:</strong> <?php echo htmlspecialchars($pedido['estado']); ?></p>
                <p><strong>Total:</strong> <?php echo number_format($pedido['total'], 2, ',', '.'); ?> USD</p>
                <p><strong>Dirección de Envío:</strong> <?php echo htmlspecialchars($pedido['direccion_envio']); ?></p>
            </div>

            <div class="voucher-details">
                <h3>Detalles de los Productos</h3>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detalles as $detalle): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($detalle['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($detalle['cantidad']); ?></td>
                                <td><?php echo number_format($detalle['precio'], 2, ',', '.'); ?> USD</td>
                                <td><?php echo number_format($detalle['subtotal'], 2, ',', '.'); ?> USD</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div >
            
           
            <a href="fpdf/vocuher.php"><button class="btn btn-primary">imprimir voucher</button></a> 
           <br><br><br>
           
           <a href="index.php"><button class="btn btn-primary">volver a la pagina principal</button></a> 
           
               
          
        </div>
        
    </main>

    <!-- Scripts de Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
