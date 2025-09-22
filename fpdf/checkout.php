<?php
// checkout.php

session_start();
include("../includes/conexion.php");

if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $metodo_pago = $_POST['metodo_pago'] ?? '';
    $info_pago = $_POST['info_pago'] ?? '';

    // Validar que el método de pago está seleccionado
    if (empty($metodo_pago)) {
        $error = 'Por favor, selecciona un método de pago.';
    } elseif ($metodo_pago == 'tarjeta') {
        $nombre_titular = $_POST['nombre_titular'] ?? '';
        $numero_tarjeta = $_POST['numero_tarjeta'] ?? '';
        $fecha_expiracion = $_POST['fecha_expiracion'] ?? '';
        $codigo_seguridad = $_POST['codigo_seguridad'] ?? '';

        if (empty($nombre_titular) || empty($numero_tarjeta) || empty($fecha_expiracion) || empty($codigo_seguridad)) {
            $error = 'Por favor, completa todos los detalles de tu tarjeta.';
        } else {
            $info_pago = "Nombre del Titular: $nombre_titular\nNúmero de Tarjeta: $numero_tarjeta\nFecha de Expiración: $fecha_expiracion\nCódigo de Seguridad: $codigo_seguridad";
        }
    } elseif ($metodo_pago == 'efectivo') {
        if (empty($info_pago)) {
            $error = 'Por favor, ingresa la dirección de entrega.';
        }
    } elseif ($metodo_pago == 'yape') {
        if (empty($info_pago)) {
            $error = 'Por favor, ingresa tu número de Yape.';
        }
    } elseif ($metodo_pago == 'transferencia') {
        $documento_identidad = $_POST['documento_identidad'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $cuenta_origen = $_POST['cuenta_origen'] ?? '';
        $monto_transferir = $_POST['monto_transferir'] ?? '';

        if (empty($documento_identidad) || empty($telefono) || empty($cuenta_origen) || empty($monto_transferir)) {
            $error = 'Por favor, completa todos los detalles de la transferencia.';
        } else {
            $info_pago = "Documento de Identidad: $documento_identidad\nTeléfono: $telefono\nCuenta de Origen: $cuenta_origen\nMonto a Transferir: $monto_transferir";
        }
    } else {
        $error = 'Método de pago no válido.';
    }

    if (!isset($error)) {
        // Generar el PDF
        require('./fpdf.php');

        class PDF extends FPDF
        {
            function Header()
            {
                $this->Image('lgoo.png', 185, 5, 20);
                $this->SetFont('Arial', 'B', 19);
                $this->Cell(45);
                $this->SetTextColor(0, 0, 0);
                $this->Cell(110, 15, utf8_decode('HELADERIA BLUE ZONE'), 1, 1, 'C', 0);
                $this->Ln(3);
                $this->SetTextColor(103);
                $this->Cell(110);
                $this->SetFont('Arial', 'B', 10);
                $this->Cell(96, 10, utf8_decode("Ubicación : JR. los saurces planicie"), 0, 0, '', 0);
                $this->Ln(5);
                $this->Cell(110);
                $this->SetFont('Arial', 'B', 10);
                $this->Cell(59, 10, utf8_decode("Teléfono :+51 994353423 "), 0, 0, '', 0);
                $this->Ln(5);
                $this->Cell(110);
                $this->SetFont('Arial', 'B', 10);
                $this->Cell(85, 10, utf8_decode("Correo : bluezone@gmail.com "), 0, 0, '', 0);
                $this->Ln(5);
                $this->Cell(110);
                $this->SetFont('Arial', 'B', 10);
                $this->Cell(85, 10, utf8_decode("Sucursal : los morrales(/1) "), 0, 0, '', 0);
                $this->Ln(10);
                $this->SetTextColor(228, 100, 0);
                $this->SetFont('Arial', 'B', 15);
                $this->Cell(50);
                $this->Cell(100, 10, utf8_decode("REPORTE DE PEDIDO"), 0, 1, 'C', 0);
                $this->Ln(7);
                $this->SetFillColor(228, 100, 0);
                $this->SetTextColor(255, 255, 255);
                $this->SetDrawColor(163, 163, 163);
                $this->SetFont('Arial', 'B', 11);
                $this->Cell(18, 10, utf8_decode('N°'), 1, 0, 'C', 1);
                $this->Cell(80, 10, utf8_decode('PRODUCTO'), 1, 0, 'C', 1);
                $this->Cell(25, 10, utf8_decode('PRECIO'), 1, 0, 'C', 1);
                $this->Cell(30, 10, utf8_decode('CANTIDAD'), 1, 0, 'C', 1);
                $this->Cell(30, 10, utf8_decode('TOTAL'), 1, 1, 'C', 1);
            }

            function Footer()
            {
                $this->SetY(-15);
                $this->SetFont('Arial', 'I', 8);
                $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'C');
                $this->SetY(-15);
                $this->SetFont('Arial', 'I', 8);
                $hoy = date('d/m/Y');
                $this->Cell(355, 10, utf8_decode($hoy), 0, 0, 'C');
            }

            function UserDetails($nombre, $email)
            {
                $this->Ln(10);
                $this->SetTextColor(228, 100, 0);
                $this->SetFont('Arial', 'B', 15);
                $this->Cell(50);
                $this->Cell(100, 10, utf8_decode("DATOS DEL USUARIO"), 0, 1, 'C', 0);
                $this->Ln(7);
                $this->SetFillColor(228, 100, 0);
                $this->SetTextColor(255, 255, 255);
                $this->SetDrawColor(163, 163, 163);
                $this->SetFont('Arial', 'B', 11);
                $this->Cell(50, 10, utf8_decode('NOMBRE'), 1, 0, 'C', 1);
                $this->SetTextColor(0, 0, 0);  // Color azul para el nombre
                $this->Cell(130, 10, utf8_decode($nombre), 1, 1, 'C', 0);
                $this->SetTextColor(255, 255, 255);  // Color blanco para la siguiente celda
                $this->Cell(50, 10, utf8_decode('CORREO'), 1, 0, 'C', 1);
                $this->SetTextColor(0, 0, 0);  // Color azul para el correo
                $this->Cell(130, 10, utf8_decode($email), 1, 1, 'C', 0);
            }
        }

        $pdf = new PDF();
        $pdf->AddPage();
        $pdf->AliasNbPages();
        $pdf->SetFont('Arial', '', 12);
        $pdf->SetDrawColor(163, 163, 163);

        $i = 0;
        $total = 0;
        foreach ($_SESSION['carrito'] as $producto) {
            $total += $producto['precio'] * $producto['cantidad'];
            $i++;
            $pdf->Cell(18, 10, $i, 1, 0, 'C', 0);
            $pdf->Cell(80, 10, utf8_decode($producto['nombre']), 1, 0, 'L', 0);
            $pdf->Cell(25, 10, number_format($producto['precio'], 2), 1, 0, 'R', 0);
            $pdf->Cell(30, 10, $producto['cantidad'], 1, 0, 'C', 0);
            $pdf->Cell(30, 10, number_format($producto['precio'] * $producto['cantidad'], 2), 1, 1, 'R', 0);
        }

        $nombre = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : 'Usuario Anónimo';
        $email = isset($_SESSION['email']) ? $_SESSION['email'] : 'No disponible';

        $pdf->UserDetails($nombre, $email);

        $pdf->Cell(153, 10, utf8_decode('Total a Pagar'), 1, 0, 'C', 1);
        $pdf->Cell(30, 10, number_format($total, 2), 1, 0, 'R', 1);
        $pdf->Cell(30, 10, utf8_decode($metodo_pago), 1, 1, 'C', 0);

        $pdf->Cell(0, 10, utf8_decode('Método de Pago: ' . $metodo_pago), 0, 1, 'L', 0);
        $pdf->Cell(0, 10, utf8_decode('Información del Pago: ' . $info_pago), 0, 1, 'L', 0);

        // Salida del PDF
        $pdf->Output('pedido.pdf', 'I');
        exit;
    }
}
?>











<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('metodo_pago').addEventListener('change', function() {
                const metodo = this.value;
                const infoPagoContainer = document.getElementById('info_pago_container');
                const infoPagoLabel = document.getElementById('info_pago_label');
                const tarjetaFields = document.getElementById('tarjeta_fields');
                const transferenciaFields = document.getElementById('transferencia_fields');

                switch (metodo) {
                    case 'tarjeta':
                        infoPagoContainer.style.display = 'block';
                        infoPagoLabel.textContent = 'Número de Tarjeta:';
                        tarjetaFields.style.display = 'block';
                        transferenciaFields.style.display = 'none';
                        break;
                    case 'efectivo':
                        infoPagoContainer.style.display = 'block';
                        infoPagoLabel.textContent = 'Dirección de Entrega:';
                        tarjetaFields.style.display = 'none';
                        transferenciaFields.style.display = 'none';
                        break;
                    case 'yape':
                        infoPagoContainer.style.display = 'block';
                        infoPagoLabel.textContent = 'Número de Yape:';
                        tarjetaFields.style.display = 'none';
                        transferenciaFields.style.display = 'none';
                        break;
                    case 'transferencia':
                        infoPagoContainer.style.display = 'block';
                        infoPagoLabel.textContent = 'Número de Cuenta/Detalles de Transferencia:';
                        tarjetaFields.style.display = 'none';
                        transferenciaFields.style.display = 'block';
                        break;
                    default:
                        infoPagoContainer.style.display = 'none';
                        infoPagoLabel.textContent = '';
                        tarjetaFields.style.display = 'none';
                        transferenciaFields.style.display = 'none';
                }
            });
        });
    </script>
</head>
<body>
    <header>
    <ul class="nav justify-content-end">
    <li class="nav-item">
    <a class="nav-link fs-5 text-primary " aria-current="page" href="../lista_carrito.php">salir</a>
</li>

 

</ul>
    </header>
    <main class="container my-5">
        <section class="checkout">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white text-center">
                            <h2 class="mb-0">Checkout</h2>
                        </div>
                        <div class="card-body">
                            <p class="text-center mb-4">Tu carrito de compras está listo para el pago. A continuación, puedes proceder a pagar.</p>
                            <p class="text-center mb-4">Total a pagar: 
                                <span class="fw-bold">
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
                                </span>
                            </p>

                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
                            <?php endif; ?>

                            <form action="checkout.php" method="post" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label for="metodo_pago" class="form-label">Método de Pago:</label>
                                    <select id="metodo_pago" name="metodo_pago" class="form-select" required>
                                        <option value="">Selecciona un método de pago</option>
                                        <option value="tarjeta">Tarjeta de Crédito/Débito</option>
                                        <option value="efectivo">Efectivo</option>
                                        <option value="yape">Yape</option>
                                        <option value="transferencia">Transferencia Bancaria</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Por favor, selecciona un método de pago.
                                    </div>
                                </div>

                                <!-- Campos específicos para cada método de pago -->
                                <div id="tarjeta_fields" style="display: none;">
                                    <div class="mb-3">
                                        <label for="nombre_titular" class="form-label">Nombre del Titular:</label>
                                        <input type="text" id="nombre_titular" name="nombre_titular" class="form-control" placeholder="Nombre del titular de la tarjeta" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="numero_tarjeta" class="form-label">Número de Tarjeta:</label>
                                        <input type="text" id="numero_tarjeta" name="numero_tarjeta" class="form-control" placeholder="Número de la tarjeta" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="fecha_expiracion" class="form-label">Fecha de Expiración:</label>
                                        <input type="text" id="fecha_expiracion" name="fecha_expiracion" class="form-control" placeholder="MM/AA" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="codigo_seguridad" class="form-label">Código de Seguridad:</label>
                                        <input type="text" id="codigo_seguridad" name="codigo_seguridad" class="form-control" placeholder="Código de seguridad de 3 dígitos" />
                                    </div>
                                </div>

                                <div id="transferencia_fields" style="display: none;">
                                    <div class="mb-3">
                                        <label for="documento_identidad" class="form-label">Documento de Identidad:</label>
                                        <input type="text" id="documento_identidad" name="documento_identidad" class="form-control" placeholder="Documento de Identidad" />
                                    </div>
                                    <div class="mb-3">
                                 

                          
    
                                        <label for="telefono" class="form-label">ingrese su telefono</label>
                                        
                                        <input type="text" id="telefono" name="telefono" class="form-control" placeholder="ingrese su numero" />
                                        <label for="telefono" class="form-label">yapear a este QR</label>
                                        <img src="codigo.jpeg" alt="telefono" class="img-fluid mx-auto d-block" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="cuenta_origen" class="form-label">Cuenta de Origen:</label>
                                        <input type="text" id="cuenta_origen" name="cuenta_origen" class="form-control" placeholder="Número de cuenta de origen" />
                                    </div>
                                    <div class="mb-3">
                                        <label for="monto_transferir" class="form-label">Monto a Transferir:</label>
                                        <input type="text" id="monto_transferir" name="monto_transferir" class="form-control" placeholder="Monto a transferir" />
                                    </div>
                                </div>

                                <div id="info_pago_container" class="mb-3" style="display: none;">
                                    <label for="info_pago" id="info_pago_label" class="form-label"></label>
                                    <input type="text" id="info_pago" name="info_pago" class="form-control" placeholder="Ingresa la información necesaria" />
                                    <div class="invalid-feedback">
                                        Este campo es obligatorio.
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">Generar reporte</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
