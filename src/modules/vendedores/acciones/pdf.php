<?php
//date_default_timezone_set('America/Lima');
date_default_timezone_set('America/Lima');

require_once '../../../tcpdf/tcpdf.php';
include '../../../includes/config.php';
include '../../../includes/models/vendedor.php';

// Crear conexión
$database = new Database();
$db = $database->getConnection();
$cliente = new Vendedor($db);

// Obtener todos los clientes
$stmt = $cliente->leer();
$total_clientes = $cliente->contar();

// Crear PDF (horizontal A4)
$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);

// Información del documento
$pdf->SetCreator('Sistema Vendedores');
$pdf->SetAuthor('Administrador');
$pdf->SetTitle('Reporte de Vendedores');
$pdf->SetSubject('Reporte PDF');





// Reducir márgenes para que todo quepa en una hoja
$pdf->SetMargins(8, 12, 8);
$pdf->SetHeaderMargin(5);
$pdf->SetFooterMargin(5);
$pdf->SetAutoPageBreak(false, 0);

// Agregar página


$pdf->AddPage();

// ===== ENCABEZADO =====
$pdf->SetFillColor(200, 0, 0); // Rojo intenso
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('helvetica', 'B', 18);
$pdf->Cell(0, 15, 'REPORTE COMPLETO DE VENDEDORES', 0, 1, 'C', 1);



$pdf->Ln(3);

// ===== INFORMACIÓN DEL REPORTE =====
$pdf->SetTextColor(80, 0, 0);
$pdf->SetFont('helvetica', '', 10);


$pdf->Cell(0, 7, ' Fecha de generación: ' . date('d/m/Y  H:i:s'), 0, 1, 'L');
$pdf->Cell(0, 7, ' Total de vendedores: ' . $total_clientes, 0, 1, 'L');
$pdf->Ln(4);

// ===== TABLA =====
$html = '
<style>
    table {
        width: 100%;
        border-collapse: collapse;
        font-family: helvetica;
        font-size: 9pt;
    }
    th {
        background-color: #c00000;
        color: #ffffff;
        font-weight: bold;
        padding: 5px;
        text-align: center;
        border: 1px solid #900000;
    }
    td {
        padding: 4px;
        border: 1px solid #c00000;
        text-align: left;
    }
    tr:nth-child(even) {
        background-color: #ffe6e6;
    }
    .numero {
        text-align: center;
        font-weight: bold;
        color: #900000;
    }
</style>

<table>
    <thead>
        <tr>
            <th width="20%">ID</th>
            <th width="20%">Vendedor</th>
            <th width="20%">Dirección</th>
            <th width="20%">Fecha de Registro</th>
            <th width="20%">Observación</th>
        </tr>
    </thead>
    <tbody>';

$contador = 0;
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $contador++;
    $html .= '
        <tr>
            <td class="numero">' . $row['id'] . '</td>
            <td>' . htmlspecialchars($row['vendedor']) . '</td>
            <td>' . htmlspecialchars($row['direccion']) . '</td>
            <td>' . htmlspecialchars($row['fechaventa']) . '</td>
            <td>' . htmlspecialchars($row['Observación'] ?? '—') . '</td>
        </tr>';
}

$html .= '
    </tbody>
</table>';

// ===== RESUMEN =====
$html .= '
<div style="margin-top: 12px; padding: 8px; background-color: #fce4e4; border: 1px solid #c00000; border-radius: 4px;">
    <h4 style="color: #a00000; margin-bottom: 5px; font-size: 11pt;"> RESUMEN DEL REPORTE</h4>
    <p style="font-size: 9pt; margin: 3px 0;"><strong>Total de vendedores registrados:</strong> ' . $contador . '</p>
    <p style="font-size: 9pt; margin: 3px 0;"><strong>Fecha de generación:</strong> ' . date('d/m/Y H:i:s') . '</p>
    <p style="font-size: 8pt; font-style: italic; color: #555;">
        Documento generado automáticamente por el sistema de gestión de vendedores
    </p>
</div>';

// Escribir contenido
$pdf->writeHTML($html, true, false, true, false, '');

// ===== PIE DE PÁGINA =====
$pdf->SetY(-10);
$pdf->SetFont('helvetica', 'I', 8);
$pdf->SetTextColor(120, 0, 0);
$pdf->Cell(0, 10, 'Página ' . $pdf->getAliasNumPage() . ' de ' . $pdf->getAliasNbPages(), 0, false, 'C');

// ===== SALIDA =====

$nombre_archivo = 'reporte_vendedores_' . date('Y-m-d_H-i-s') . '.pdf';
$pdf->Output($nombre_archivo, 'D');
?>
