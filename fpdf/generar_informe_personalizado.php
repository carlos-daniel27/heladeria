<?php

require('./fpdf.php');

class PDF extends FPDF
{
    // Cabecera de página
    function Header()
    {
        $this->Image('logo.png', 185, 5, 20); // Logo de la empresa
        $this->SetFont('Arial', 'B', 19); // Fuente y tamaño
        $this->Cell(45); // Mover a la derecha
        $this->SetTextColor(0, 0, 0); // Color de texto
        $this->Cell(110, 15, utf8_decode('Análisis Estadístico'), 1, 1, 'C', 0); // Título del informe
        $this->Ln(10); // Salto de línea
    }

    // Pie de página
    function Footer()
    {
        $this->SetY(-15); // Posición del pie de página
        $this->SetFont('Arial', 'I', 8); // Fuente y tamaño
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'C'); // Número de página
        $this->Cell(0, 10, utf8_decode(date('d/m/Y')), 0, 0, 'R'); // Fecha de la página
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->AliasNbPages();
$pdf->SetFont('Arial', '', 12);

// Conexión a la base de datos
include("../includes/conexion.php");

// Obtener cantidad de usuarios registrados por fecha
$sqlUsuarios = "SELECT DATE(fecha_registro) AS fecha, COUNT(*) AS cantidad FROM usuarios GROUP BY DATE(fecha_registro)";
$resultadoUsuarios = mysqli_query($enlace, $sqlUsuarios);
$usuariosRegistrados = [];
while ($fila = mysqli_fetch_assoc($resultadoUsuarios)) {
    $usuariosRegistrados[] = $fila;
}

// Obtener cantidad de productos comprados por fecha, total de ventas y nombre del usuario
$sqlProductos = "
    SELECT 
        DATE(p.fecha_pedido) AS fecha, 
        SUM(dp.cantidad) AS cantidad,
        SUM(dp.subtotal) AS total_ventas,
        COUNT(DISTINCT p.id_usuario) AS usuarios_que_compraron,
        GROUP_CONCAT(DISTINCT u.nombre SEPARATOR ', ') AS nombres_usuarios
    FROM pedidos p 
    INNER JOIN detalle_pedidos dp ON p.id = dp.id_pedido 
    INNER JOIN usuarios u ON p.id_usuario = u.id
    GROUP BY DATE(p.fecha_pedido)";
$resultadoProductos = mysqli_query($enlace, $sqlProductos);
$productosComprados = [];
$totalVentas = 0;
while ($fila = mysqli_fetch_assoc($resultadoProductos)) {
    $productosComprados[] = $fila;
    $totalVentas += $fila['total_ventas'];
}

// Obtener cantidad de comentarios por fecha
$sqlComentarios = "SELECT DATE(fecha_opinion) AS fecha, COUNT(*) AS cantidad FROM opiniones_productos GROUP BY DATE(fecha_opinion)";
$resultadoComentarios = mysqli_query($enlace, $sqlComentarios);
$comentariosPorFecha = [];
$totalComentarios = 0;
while ($fila = mysqli_fetch_assoc($resultadoComentarios)) {
    $comentariosPorFecha[] = $fila;
    $totalComentarios += $fila['cantidad'];
}

// Obtener datos de usuarios (nombre, correo)
$sqlUsuariosDatos = "SELECT nombre, email FROM usuarios";
$resultadoUsuariosDatos = mysqli_query($enlace, $sqlUsuariosDatos);
$usuariosDatos = [];
while ($fila = mysqli_fetch_assoc($resultadoUsuariosDatos)) {
    $usuariosDatos[] = $fila;
}

mysqli_close($enlace);

// Título de la sección de Usuarios Registrados
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('Cantidad de Usuarios Registrados por Fecha'), 0, 1, 'L');
$pdf->SetFont('Arial', '', 12);

// Cabecera de la tabla de Usuarios Registrados
$pdf->SetFillColor(228, 100, 0);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(90, 10, utf8_decode('Fecha'), 1, 0, 'C', 1);
$pdf->Cell(0, 10, utf8_decode('Cantidad de Usuarios'), 1, 1, 'C', 1);

// Datos de la tabla de Usuarios Registrados
$pdf->SetTextColor(0, 0, 0);
foreach ($usuariosRegistrados as $registro) {
    $pdf->Cell(90, 10, utf8_decode($registro['fecha']), 1, 0, 'C', 0);
    $pdf->Cell(0, 10, utf8_decode($registro['cantidad']), 1, 1, 'C', 0);
}

// Título de la sección de Datos de Usuarios
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('Datos de Usuarios'), 0, 1, 'L');
$pdf->SetFont('Arial', '', 12);

// Cabecera de la tabla de Datos de Usuarios
$pdf->SetFillColor(228, 100, 0);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(90, 10, utf8_decode('Nombre'), 1, 0, 'C', 1);
$pdf->Cell(0, 10, utf8_decode('Email'), 1, 1, 'C', 1);

// Datos de la tabla de Datos de Usuarios
$pdf->SetTextColor(0, 0, 0);
foreach ($usuariosDatos as $usuario) {
    $pdf->Cell(90, 10, utf8_decode($usuario['nombre']), 1, 0, 'C', 0);
    $pdf->Cell(0, 10, utf8_decode($usuario['email']), 1, 1, 'C', 0);
}

// Título de la sección de Productos Comprados
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('Cantidad de Productos Comprados por Fecha'), 0, 1, 'L');
$pdf->SetFont('Arial', '', 12);

// Cabecera de la tabla de Productos Comprados
$pdf->SetFillColor(228, 100, 0);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(40, 10, utf8_decode('Fecha'), 1, 0, 'C', 1);
$pdf->Cell(30, 10, utf8_decode('Cantidad'), 1, 0, 'C', 1);
$pdf->Cell(30, 10, utf8_decode('Total Ventas'), 1, 0, 'C', 1);
$pdf->Cell(50, 10, utf8_decode('Usuarios que Compraron'), 1, 0, 'C', 1);
$pdf->Cell(0, 10, utf8_decode('Nombres de Usuarios'), 1, 1, 'C', 1);

// Datos de la tabla de Productos Comprados
$pdf->SetTextColor(0, 0, 0);
foreach ($productosComprados as $compra) {
    $pdf->Cell(40, 10, utf8_decode($compra['fecha']), 1, 0, 'C', 0);
    $pdf->Cell(30, 10, utf8_decode($compra['cantidad']), 1, 0, 'C', 0);
    $pdf->Cell(30, 10, utf8_decode(number_format($compra['total_ventas'], 2, ',', '.')) . ' €', 1, 0, 'C', 0);
    $pdf->Cell(50, 10, utf8_decode($compra['usuarios_que_compraron']), 1, 0, 'C', 0);
    $pdf->Cell(0, 10, utf8_decode($compra['nombres_usuarios']), 1, 1, 'C', 0);
}

// Total de Ventas
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('Total Ventas: ' . number_format($totalVentas, 2, ',', '.') . ' €'), 0, 1, 'L');

// Título de la sección de Comentarios
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('Cantidad de Comentarios por Fecha'), 0, 1, 'L');
$pdf->SetFont('Arial', '', 12);

// Cabecera de la tabla de Comentarios
$pdf->SetFillColor(228, 100, 0);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(90, 10, utf8_decode('Fecha'), 1, 0, 'C', 1);
$pdf->Cell(0, 10, utf8_decode('Cantidad de Comentarios'), 1, 1, 'C', 1);

// Datos de la tabla de Comentarios
$pdf->SetTextColor(0, 0, 0);
foreach ($comentariosPorFecha as $comentario) {
    $pdf->Cell(90, 10, utf8_decode($comentario['fecha']), 1, 0, 'C', 0);
    $pdf->Cell(0, 10, utf8_decode($comentario['cantidad']), 1, 1, 'C', 0);
}

// Total de Comentarios
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('Total Comentarios: ' . $totalComentarios), 0, 1, 'L');

// Salida del archivo PDF
$pdf->Output('Informe_Estadistico.pdf', 'I'); // Mostrar en el navegador
?>
