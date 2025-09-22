<!DOCTYPE html>
<html lang="es">

<?php include("includes/head.php"); ?>

  <!-- Enlace a Bootstrap Icons CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css" rel="stylesheet">
<body>
    <?php include("includes/header.php"); ?>

    <main class="main-content py-5">
        <section class="container">
            <div class="d-flex justify-content-center">
                <div class="col-md-10">
                    <h2 class="text-center mb-4">Carrito de Compras</h2>
                    <div class="table-responsive">
                        <table id="lista-carrito" class="table table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Imagen</th>
                                    <th>Nombre</th>
                                    <th>Precio</th>
                                    <th>Cantidad</th>
                                    <th>Subtotal</th>
                                    <th>Eliminar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($_SESSION['carrito'])): ?>
                                    <?php foreach ($_SESSION['carrito'] as $idProducto => $producto): ?>
                                        <tr>
                                            <td><img src="../imagenes/?php echo htmlspecialchars($producto['url_imagen']); ?>" class="cart-img" alt="<?php echo htmlspecialchars($producto['nombre']); ?>"></td>
                                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                            <td><?php echo htmlspecialchars($producto['precio']); ?> USD</td>
                                            <td><?php echo htmlspecialchars($producto['cantidad']); ?></td>
                                            <td><?php echo htmlspecialchars($producto['precio'] * $producto['cantidad']); ?> USD</td>
                                            <td><a href="eliminar_del_carrito.php?id_producto=<?php echo $idProducto; ?>" class="btn btn-danger btn-sm">Eliminar</a></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="vaciar_carrito.php" id="vaciar-carrito" class="btn btn-warning">Vaciar Carrito</a>
                        <p class="mb-0">Total: <span id="total">
                            <?php
                            $total = 0;
                            if (isset($_SESSION['carrito'])) {
                                foreach ($_SESSION['carrito'] as $producto) {
                                    $total += $producto['precio'] * $producto['cantidad'];
                                }
                            }
                            echo number_format($total, 2);
                            ?>
                            USD
                        </span></p>
                        <button id="checkoutButton" class="btn btn-success">Proceder a Pagar</button>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <button id="deliveryButton" class="btn btn-lg btn-delivery">
    <i class="bi bi-truck"></i> Delivery
</button>




    <script>
        document.getElementById('checkoutButton').addEventListener('click', function() {
            <?php if (isset($_SESSION['email'])): ?>
                window.location.href = 'fpdf/checkout.php';
            <?php else: ?>
                alert('Debe iniciar sesión para poder realizar la compra.');
            <?php endif; ?>
        });
        document.getElementById('deliveryButton').addEventListener('click', function() {
    <?php if (isset($_SESSION['email'])): ?>
        window.location.href = 'pedido.php';
    <?php else: ?>
        alert('Debe iniciar sesión para poder realizar el pedido.');
    <?php endif; ?>
});
    </script>
</body>

</html>
<style>
     
        

    /* Estilo adicional para personalizar el botón */
    .btn-delivery {
        margin-left: 690px;
        position: center;
      background-color: mediumorchid;
      border-color: #28a745;
    }

    .btn-delivery:hover {
      background-color: #218838;
      border-color: #1e7e34;
    }
  </style>