<?php
require('./fpdf.php');

// Definición de la clase PDF que extiende FPDF
class PDF extends FPDF
{
    // Cabecera de página
    function Header()
    {
        $this->SetFont('Arial', 'B', 16); // Fuente y tamaño
        $this->Cell(0, 10, utf8_decode('Voucher de Compra'), 0, 1, 'C'); // Título
        $this->SetFont('Arial', '', 12); // Fuente para detalles
        $this->Cell(0, 10, utf8_decode('¡Gracias por tu compra!'), 0, 1, 'C'); // Mensaje de agradecimiento
        $this->Ln(10); // Espacio entre el título y los detalles
    }

    // Pie de página
    function Footer()
    {
        $this->SetY(-15); // Posición del pie de página
        $this->SetFont('Arial', 'I', 8); // Fuente y tamaño
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'C'); // Número de página
        $this->Cell(0, 10, utf8_decode(date('d/m/Y')), 0, 0, 'R'); // Fecha
    }
}

// Crear instancia del objeto PDF
$pdf = new PDF();
$pdf->AddPage();
$pdf->AliasNbPages();
$pdf->SetFont('Arial', '', 12);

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

// Obtener el ID del pedido desde la URL de manera segura
$id_pedido = isset($_GET['id_pedido']) ? intval($_GET['id_pedido']) : 0;

// Verificar si el ID del pedido es válido
if ($id_pedido <= 0) {
    die("ID de pedido inválido.");
}

// Obtener los detalles del pedido
$pedido_stmt = $pdo->prepare("
    SELECT p.id, p.fecha_pedido, p.total, p.estado, p.direccion_envio, u.nombre
    FROM pedidos p
    JOIN usuarios u ON p.id_usuario = u.id
    WHERE p.id = ?
");
$pedido_stmt->execute([$id_pedido]);
$pedido = $pedido_stmt->fetch(PDO::FETCH_ASSOC);

// Verificar si el pedido existe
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

// Detalles del Pedido
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('Detalles del Pedido'), 0, 1, 'L');
$pdf->SetFont('Arial', '', 12);

$pdf->Cell(50, 10, utf8_decode('Pedido #: '), 0, 0, 'L');
$pdf->Cell(0, 10, utf8_decode($pedido['id']), 0, 1, 'L');
$pdf->Cell(50, 10, utf8_decode('Fecha del Pedido: '), 0, 0, 'L');
$pdf->Cell(0, 10, utf8_decode($pedido['fecha_pedido']), 0, 1, 'L');
$pdf->Cell(50, 10, utf8_decode('Nombre del Usuario: '), 0, 0, 'L');
$pdf->Cell(0, 10, utf8_decode($pedido['nombre']), 0, 1, 'L');
$pdf->Cell(50, 10, utf8_decode('Estado: '), 0, 0, 'L');
$pdf->Cell(0, 10, utf8_decode($pedido['estado']), 0, 1, 'L');
$pdf->Cell(50, 10, utf8_decode('Total: '), 0, 0, 'L');
$pdf->Cell(0, 10, utf8_decode(number_format($pedido['total'], 2, ',', '.') . ' USD'), 0, 1, 'L');
$pdf->Cell(50, 10, utf8_decode('Dirección de Envío: '), 0, 0, 'L');
$pdf->MultiCell(0, 10, utf8_decode($pedido['direccion_envio'])); // Usar MultiCell para texto largo

// Detalles de los Productos
$pdf->Ln(10); // Espacio antes de la tabla
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('Detalles de los Productos'), 0, 1, 'L');
$pdf->SetFont('Arial', '', 12);

// Cabecera de la tabla
$pdf->SetFillColor(228, 100, 0);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(90, 10, utf8_decode('Producto'), 1, 0, 'C', 1);
$pdf->Cell(30, 10, utf8_decode('Cantidad'), 1, 0, 'C', 1);
$pdf->Cell(30, 10, utf8_decode('Precio'), 1, 0, 'C', 1);
$pdf->Cell(0, 10, utf8_decode('Subtotal'), 1, 1, 'C', 1);

// Datos de la tabla
$pdf->SetTextColor(0, 0, 0);
foreach ($detalles as $detalle) {
    $pdf->Cell(90, 10, utf8_decode($detalle['nombre']), 1, 0, 'L', 0);
    $pdf->Cell(30, 10, utf8_decode($detalle['cantidad']), 1, 0, 'C', 0);
    $pdf->Cell(30, 10, utf8_decode(number_format($detalle['precio'], 2, ',', '.') . ' USD'), 1, 0, 'R', 0);
    $pdf->Cell(0, 10, utf8_decode(number_format($detalle['subtotal'], 2, ',', '.') . ' USD'), 1, 1, 'R', 0);
}

// Salida del archivo PDF
$pdf->Output('Voucher_de_Compra_' . $pedido['id'] . '.pdf', 'I'); // Mostrar en el navegador
?>
