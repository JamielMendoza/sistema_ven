<?php namespace App\Controllers;

use App\Models\VentaModel;
use App\Models\ClienteModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Csv;

class ReportesController extends BaseController
{
    // ===================== INDEX (VISTA) =====================
    public function index()
    {
        $ventaModel   = new VentaModel();
        $clienteModel = new ClienteModel();

        $ventas = $ventaModel->findAll();

        // Agrupar totales por cliente
        $resumen = [];
        foreach ($ventas as $v) {
            $cliente = $clienteModel->find($v['cliente_id']);
            $nombre  = $cliente ? $cliente['nombre'] : 'Sin cliente';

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

    // ===================== PDF =====================
    public function ventasPDF()
    {
        $ventaModel   = new VentaModel();
        $clienteModel = new ClienteModel();
        $ventas = $ventaModel->findAll();

        $pdf = new \FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial','B',16);
        $pdf->Cell(0,10,'Reporte de Ventas',0,1,'C');
        $pdf->Ln(10);

        $pdf->SetFont('Arial','B',12);
        $pdf->Cell(20,10,'ID',1);
        $pdf->Cell(60,10,'Cliente',1);
        $pdf->Cell(40,10,'Fecha',1);
        $pdf->Cell(40,10,'Total',1);
        $pdf->Ln();

        $pdf->SetFont('Arial','',12);
        foreach ($ventas as $v) {
            $cliente = $clienteModel->find($v['cliente_id']);
            $nombreCliente = $cliente ? $cliente['nombre'] : 'Sin cliente';

            $pdf->Cell(20,10,$v['id'],1);
            $pdf->Cell(60,10,$nombreCliente,1);
            $pdf->Cell(40,10,$v['fecha'],1);
            $pdf->Cell(40,10,$v['total'],1);
            $pdf->Ln();
        }

        header('Content-Type: application/pdf');
        $pdf->Output();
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

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="reporte_ventas.xlsx"');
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
        echo "<table border='1' cellpadding='5' cellspacing='0'>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Total</th>
                </tr>";

        foreach ($ventas as $v) {
            $cliente = $clienteModel->find($v['cliente_id']);
            $nombreCliente = $cliente ? $cliente['nombre'] : 'Sin cliente';

            echo "<tr>
                    <td>{$v['id']}</td>
                    <td>{$nombreCliente}</td>
                    <td>{$v['fecha']}</td>
                    <td>{$v['total']}</td>
                  </tr>";
        }

        echo "</table>";
        exit;
    }
}
