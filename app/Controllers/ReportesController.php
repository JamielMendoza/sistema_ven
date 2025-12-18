<?php 

namespace App\Controllers;

use App\Models\VentaModel;
use App\Models\ClienteModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Csv;

class ReportesController extends BaseController
{
    // ===================== INDEX (VISTA PROFESIONAL) =====================
    public function index()
    {
        if (!session('isLoggedIn')) {
            return redirect()->to(site_url('login'));
        }

        $ventaModel   = new VentaModel();
        $clienteModel = new ClienteModel();

        $ventas = $ventaModel->orderBy('id', 'DESC')->findAll();

        // Agrupar totales por cliente y adjuntar nombres para la tabla
        $resumen = [];
        foreach ($ventas as &$v) {
            $cliente = $clienteModel->find($v['cliente_id']);
            $nombre  = $cliente ? $cliente['nombre'] : 'Sin cliente';
            
            // Guardamos el nombre en el array de ventas para que la tabla lo muestre
            $v['cliente_nombre'] = $nombre;

            // Acumulamos para el gráfico
            if (!isset($resumen[$nombre])) {
                $resumen[$nombre] = 0;
            }
            $resumen[$nombre] += $v['total'];
        }

        return view('reportes/index', [
            'ventas'  => $ventas,
            'resumen' => $resumen
        ]);
    }

    // ===================== PDF (REPARADO PARA PHP 8.2) =====================
public function ventasPDF()
{
    if (ob_get_contents()) ob_end_clean();

    $ventaModel   = new VentaModel();
    $clienteModel = new ClienteModel();
    $ventas = $ventaModel->findAll();

    $pdf = new \FPDF(); 
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    
    // Título - Usamos iconv en lugar de utf_decode
    $titulo = iconv('UTF-8', 'ISO-8859-1//TRANSLIT', 'REPORTE DE VENTAS');
    $pdf->Cell(0, 10, $titulo, 0, 1, 'C');
    $pdf->Ln(10);

    // Encabezado de Tabla
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->SetFillColor(0, 78, 146); 
    $pdf->SetTextColor(255, 255, 255);
    
    $pdf->Cell(20, 10, 'ID', 1, 0, 'C', true);
    $pdf->Cell(75, 10, 'CLIENTE', 1, 0, 'C', true);
    $pdf->Cell(45, 10, 'FECHA', 1, 0, 'C', true);
    $pdf->Cell(50, 10, 'TOTAL', 1, 1, 'C', true);

    // Cuerpo de Tabla
    $pdf->SetFont('Arial', '', 10);
    $pdf->SetTextColor(0, 0, 0);
    
    $fill = false;
    foreach ($ventas as $v) {
        $cliente = $clienteModel->find($v['cliente_id']);
        $nombreCliente = $cliente ? $cliente['nombre'] : 'Sin cliente';

        // Convertimos el nombre del cliente para evitar el error
        $nombreLimpio = iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $nombreCliente);

        $pdf->Cell(20, 8, $v['id'], 1, 0, 'C', $fill);
        $pdf->Cell(75, 8, $nombreLimpio, 1, 0, 'L', $fill);
        $pdf->Cell(45, 8, $v['fecha'], 1, 0, 'C', $fill);
        $pdf->Cell(50, 8, 'S/ ' . number_format($v['total'], 2), 1, 1, 'R', $fill);
    }

    $this->response->setHeader('Content-Type', 'application/pdf');
    $pdf->Output('I', 'Reporte_Ventas.pdf'); // 'I' para abrir en el navegador y probar
    exit;
}
    // ===================== EXCEL =====================
    public function ventasExcel()
    {
        $ventaModel   = new VentaModel();
        $clienteModel = new ClienteModel();
        $ventas = $ventaModel->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Estilo para el encabezado
        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Cliente');
        $sheet->setCellValue('C1', 'Fecha');
        $sheet->setCellValue('D1', 'Total');
        $sheet->getStyle('A1:D1')->getFont()->setBold(true);

        $row = 2;
        foreach ($ventas as $v) {
            $cliente = $clienteModel->find($v['cliente_id']);
            $nombreCliente = $cliente ? $cliente['nombre'] : 'Sin cliente';

            $sheet->setCellValue('A'.$row, $v['id']);
            $sheet->setCellValue('B'.$row, $nombreCliente);
            $sheet->setCellValue('C'.$row, $v['fecha']);
            $sheet->setCellValue('D'.$row, $v['total']);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="reporte_ventas_'.date('Ymd').'.xlsx"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }

    // ===================== CSV =====================
    public function ventasCSV()
    {
        $ventaModel   = new VentaModel();
        $clienteModel = new ClienteModel();
        $ventas = $ventaModel->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'ID');
        $sheet->setCellValue('B1', 'Cliente');
        $sheet->setCellValue('C1', 'Fecha');
        $sheet->setCellValue('D1', 'Total');

        $row = 2;
        foreach ($ventas as $v) {
            $cliente = $clienteModel->find($v['cliente_id']);
            $nombreCliente = $cliente ? $cliente['nombre'] : 'Sin cliente';

            $sheet->setCellValue('A'.$row, $v['id']);
            $sheet->setCellValue('B'.$row, $nombreCliente);
            $sheet->setCellValue('C'.$row, $v['fecha']);
            $sheet->setCellValue('D'.$row, $v['total']);
            $row++;
        }

        $writer = new Csv($spreadsheet);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="reporte_ventas.csv"');
        header('Cache-Control: max-age=0');
        $writer->save('php://output');
        exit;
    }

    // ===================== HTML =====================
    public function ventasHTML()
    {
        $ventaModel   = new VentaModel();
        $clienteModel = new ClienteModel();
        $ventas = $ventaModel->findAll();

        header('Content-Type: text/html; charset=utf-8');

        echo "<h2>Reporte de Ventas (HTML)</h2>";
        echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse: collapse; width: 100%; font-family: sans-serif;'>
                <tr style='background-color: #f2f2f2;'>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Total</th>
                </tr>";

        foreach ($ventas as $v) {
            $cliente = $clienteModel->find($v['cliente_id']);
            $nombreCliente = $cliente ? $cliente['nombre'] : 'Sin cliente';

            echo "<tr>
                    <td align='center'>{$v['id']}</td>
                    <td>{$nombreCliente}</td>
                    <td align='center'>{$v['fecha']}</td>
                    <td align='right'>S/ " . number_format($v['total'], 2) . "</td>
                  </tr>";
        }

        echo "</table>";
        echo "<br><button onclick='window.print()'>Imprimir Reporte</button>";
        exit;
    }
}