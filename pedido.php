<?php
// Iniciar la sesión
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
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

// Obtener cupones para llenar el campo de selección
$cupones_stmt = $pdo->query("SELECT id, codigo FROM cupones WHERE activo = 1");
$cupones = $cupones_stmt->fetchAll(PDO::FETCH_ASSOC);

// Procesar el formulario si se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_usuario = $_SESSION['id']; // Obtener el ID del usuario desde la sesión
    $direccion_envio = $_POST['direccion_envio'];
    $id_cupon = isset($_POST['cupon']) ? $_POST['cupon'] : null;
    
    // Insertar pedido
    $pdo->beginTransaction();
    $total = 0;
    $estado = 'pendiente';
    $stmt = $pdo->prepare("INSERT INTO pedidos (id_usuario, total, estado, direccion_envio) VALUES (?, ?, ?, ?)");
    $stmt->execute([$id_usuario, $total, $estado, $direccion_envio]);
    $id_pedido = $pdo->lastInsertId();
    
    // Insertar detalles del pedido desde el carrito de la sesión
    if (isset($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $id_producto => $producto) {
            $cantidad = $producto['cantidad'];
            $precio = $producto['precio'];
            
            $subtotal = $cantidad * $precio;
            $total += $subtotal;
            
            $stmt = $pdo->prepare("INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, precio, subtotal) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$id_pedido, $id_producto, $cantidad, $precio, $subtotal]);
        }
    }
    
    // Actualizar el total del pedido
    $stmt = $pdo->prepare("UPDATE pedidos SET total = ? WHERE id = ?");
    $stmt->execute([$total, $id_pedido]);
    
    // Aplicar cupón si es válido
    if ($id_cupon) {
        $descuento_stmt = $pdo->prepare("SELECT descuento FROM cupones WHERE id = ? AND activo = 1");
        $descuento_stmt->execute([$id_cupon]);
        $descuento = $descuento_stmt->fetchColumn();
        
        if ($descuento !== false) {
            $total_descuento = $total - ($total * ($descuento / 100));
            $stmt = $pdo->prepare("UPDATE pedidos SET total = ? WHERE id = ?");
            $stmt->execute([$total_descuento, $id_pedido]);
            
            $stmt = $pdo->prepare("INSERT INTO usos_cupones (id_pedido, id_cupon) VALUES (?, ?)");
            $stmt->execute([$id_pedido, $id_cupon]);
        }
    }
    
    $pdo->commit();
    
    echo "<div class='alert alert-success mt-3'>¡Pedido realizado con éxito! Tu número de pedido es $id_pedido.</div>";
    // Vaciar el carrito después de realizar el pedido
    unset($_SESSION['carrito']);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Realizar Pedido</title>
    <!-- Enlace a Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .form-container {
            max-width: 600px;
            margin: 0 auto;
        }
        .form-header {
            background-color: #007bff;
            color: white;
            padding: 15px;
            border-radius: 5px 5px 0 0;
            text-align: center;
        }
        .form-footer {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 0 0 5px 5px;
            text-align: center;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        .alert-success a {
            color: #155724;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="form-container">
            <div class="form-header">
                <h1 class="mb-0">Realizar Pedido</h1>
            </div>
            <form action="pedido.php" method="POST" class="bg-light p-4 rounded shadow-sm">
                <div class="mb-3">
                    <label for="direccion_envio" class="form-label">Dirección de Envío:</label>
                    <input type="text" id="direccion_envio" name="direccion_envio" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="cupon" class="form-label">Código de Cupón (opcional):</label>
                    <select id="cupon" name="cupon" class="form-select">
                        <option value="">Selecciona un cupón</option>
                        <?php foreach ($cupones as $cupon): ?>
                            <option value="<?php echo $cupon['id']; ?>"><?php echo $cupon['codigo']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Realizar Pedido</button>
            </form>
            <div class="form-footer mt-3">
                <a href="index.php" class="btn btn-primary">Seguir comprando</a>
                <?php if (isset($id_pedido)): ?>
                    <a href="ver_detalles_pedido.php?id_pedido=<?php echo $id_pedido; ?>" class="btn btn-primary">Ver Detalles del Pedido</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Scripts de Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
