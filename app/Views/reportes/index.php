<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes de Ventas</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
        }

        /* Contenedores tipo tarjeta */
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            background: white;
            margin-bottom: 30px;
        }

        .card-header-custom {
            padding: 1.5rem;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Títulos */
        .section-title {
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
            display: flex;
            align-items: center;
        }

        /* Botones de Exportación (Estilo Outline) */
        .btn-export {
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 500;
            margin-left: 5px;
            transition: all 0.3s;
        }
        
        .btn-pdf { color: #dc3545; border-color: #dc3545; }
        .btn-pdf:hover { background-color: #dc3545; color: white; }
        
        .btn-excel { color: #198754; border-color: #198754; }
        .btn-excel:hover { background-color: #198754; color: white; }
        
        .btn-csv { color: #0d6efd; border-color: #0d6efd; }
        .btn-csv:hover { background-color: #0d6efd; color: white; }
        
        .btn-print { color: #6c757d; border-color: #6c757d; }
        .btn-print:hover { background-color: #6c757d; color: white; }

        /* Estilos específicos de la tabla */
        .table thead th {
            background-color: #f8f9fa;
            color: #555;
            font-weight: 600;
            font-size: 0.9rem;
            border-bottom: none;
        }
        
        .amount-col {
            font-weight: 600;
            color: #2c3e50;
            text-align: right;
        }

        .date-col {
            color: #777;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="container mt-5 mb-5">
        
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark m-0">Reportes de Ventas</h2>
                <p class="text-muted small">Análisis de rendimiento y exportación de datos</p>
            </div>
            
            <div class="mt-3 mt-md-0">
                <span class="text-muted small me-2 d-none d-md-inline">Exportar como:</span>
                <a href="<?= site_url('reportes/pdf') ?>" class="btn btn-outline-danger btn-export btn-pdf">
                    <i class="fa-solid fa-file-pdf me-1"></i> PDF
                </a>
                <a href="<?= site_url('reportes/excel') ?>" class="btn btn-outline-success btn-export btn-excel">
                    <i class="fa-solid fa-file-excel me-1"></i> Excel
                </a>
                <a href="<?= site_url('reportes/csv') ?>" class="btn btn-outline-primary btn-export btn-csv">
                    <i class="fa-solid fa-file-csv me-1"></i> CSV
                </a>
                <a href="<?= site_url('reportes/html') ?>" target="_blank" class="btn btn-outline-secondary btn-export btn-print">
                    <i class="fa-solid fa-print me-1"></i> Vista HTML
                </a>
            </div>
        </div>

        <div class="card card-custom">
            <div class="card-header-custom">
                <h5 class="section-title">
                    <i class="fa-solid fa-chart-pie me-2 text-primary"></i> Resumen de Ventas por Cliente
                </h5>
            </div>
            <div class="card-body p-4">
                <div style="height: 350px; width: 100%;">
                    <canvas id="graficoVentas"></canvas>
                </div>
            </div>
        </div>

        <div class="card card-custom">
            <div class="card-header-custom">
                <h5 class="section-title">
                    <i class="fa-solid fa-table-list me-2 text-primary"></i> Detalle de Transacciones
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table id="tablaReportes" class="table table-hover align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID Venta</th>
                                <th>Cliente</th>
                                <th>Fecha de Emisión</th>
                                <th class="text-end">Total Facturado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ventas as $v): ?>
                            <tr>
                                <td class="fw-bold text-muted">#<?= str_pad($v['id'], 6, '0', STR_PAD_LEFT) ?></td>
                                
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle p-2 me-2 text-primary">
                                            <i class="fa-solid fa-user"></i>
                                        </div>
                                        <span class="fw-500">Cliente ID: <?= $v['cliente_id'] ?></span>
                                    </div>
                                </td>

                                <td class="date-col">
                                    <i class="fa-regular fa-calendar me-1"></i>
                                    <?= date('d/m/Y', strtotime($v['fecha'])) ?>
                                    <small class="ms-1 text-muted"><?= date('H:i', strtotime($v['fecha'])) ?></small>
                                </td>

                                <td class="amount-col">
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2">
                                        $ <?= number_format($v['total'], 2) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        // 1. Configuración de DataTables
        $(document).ready(function() {
            $('#tablaReportes').DataTable({
                language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" },
                order: [[ 0, "desc" ]] // Ordenar por ID descendente (lo más nuevo primero)
            });
        });

        // 2. Configuración del Gráfico (Chart.js)
        const ctx = document.getElementById('graficoVentas').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar', // Tipo de gráfico
            data: {
                labels: <?= json_encode(array_keys($resumen)) ?>,
                datasets: [{
                    label: 'Ventas Totales ($)',
                    data: <?= json_encode(array_values($resumen)) ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 5, // Bordes redondeados en las barras (Toque moderno)
                    barPercentage: 0.6 // Barras no tan gordas
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }, // Ocultamos leyenda si solo hay un dato
                    tooltip: {
                        backgroundColor: '#2c3e50',
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return '$ ' + context.parsed.y.toLocaleString('en-US', {minimumFractionDigits: 2});
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5], color: '#f0f0f0' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    </script>

</body>
</html>