<div class="modal fade" id="carritoModal" tabindex="-1" aria-labelledby="carritoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="carritoModalLabel">Carrito de Compras</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table id="lista-carrito" class="table table-striped">
                    <thead>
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
                        <?php if (count($_SESSION['carrito']) > 0): ?>
                            <?php foreach ($_SESSION['carrito'] as $idProducto => $producto): ?>
                                <?php
                                $subtotal = $producto['precio'] * $producto['cantidad'];
                                ?>
                                <tr>
                                    <td><img src="imagenes/<?php echo htmlspecialchars($producto['url_imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" class="cart-img rounded-circle" style="width: 50px; height: 50px;"></td>
                                    <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars(number_format($producto['precio'], 2, ',', '.')); ?> USD</td>
                                    <td><?php echo htmlspecialchars($producto['cantidad']); ?></td>
                                    <td><?php echo number_format($subtotal, 2, ',', '.'); ?> USD</td>
                                    <td><a href="../eliminar_del_carrito.php?id_producto=<?php echo $idProducto; ?>" class="btn btn-danger btn-sm">Eliminar</a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Tu carrito está vacío</td>
                            </tr>
                        <?php endif; ?>
                        <tr>
                            <td colspan="4" class="text-end"><strong>Total:</strong></td>
                            <td colspan="2"><?php echo number_format($totalAmount, 2, ',', '.'); ?> USD</td>
                        </tr>
                    </tbody>
                </table>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <a href="../vaciar_carrito.php" class="btn btn-warning">Vaciar Carrito</a>
                    <a href="../lista_carrito.php" class="btn btn-warning">ver lista carrito</a>

                    
                </div>
            </div>
        </div>
    </div>
</div>