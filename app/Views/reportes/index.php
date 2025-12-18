<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>

<style>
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

    /* Botones de Exportación */
    .btn-export {
        border-radius: 50px;
        padding: 8px 20px;
        font-weight: 500;
        margin-left: 5px;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-pdf { color: #dc3545; border: 1px solid #dc3545; }
    .btn-pdf:hover { background-color: #dc3545; color: white; }
    
    .btn-excel { color: #198754; border: 1px solid #198754; }
    .btn-excel:hover { background-color: #198754; color: white; }
    
    .btn-csv { color: #0d6efd; border: 1px solid #0d6efd; }
    .btn-csv:hover { background-color: #0d6efd; color: white; }
    
    .btn-print { color: #6c757d; border: 1px solid #6c757d; }
    .btn-print:hover { background-color: #6c757d; color: white; }

    /* Tabla */
    #tablaReportes thead th {
        background-color: #f8f9fa;
        color: #555;
        font-weight: 600;
        font-size: 0.9rem;
        border: none;
    }
    
    .amount-col {
        font-weight: 600;
        color: #2c3e50;
    }
</style>

<div class="container-fluid py-4">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark m-0">Reportes de Ventas</h2>
            <p class="text-muted small">Análisis de rendimiento y exportación de datos</p>
        </div>
        
        <div class="mt-3 mt-md-0">
            <span class="text-muted small me-2 d-none d-md-inline">Exportar como:</span>
            <a href="<?= site_url('reportes/pdf') ?>" class="btn-export btn-pdf">
                <i class="fa-solid fa-file-pdf me-1"></i> PDF
            </a>
            <a href="<?= site_url('reportes/excel') ?>" class="btn-export btn-excel">
                <i class="fa-solid fa-file-excel me-1"></i> Excel
            </a>
            <a href="<?= site_url('reportes/csv') ?>" class="btn-export btn-csv">
                <i class="fa-solid fa-file-csv me-1"></i> CSV
            </a>
            <a href="<?= site_url('reportes/html') ?>" target="_blank" class="btn-export btn-print">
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
                                    <div class="bg-light rounded-circle p-2 me-2 text-primary d-none d-md-block">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                    <span class="fw-500">
                                        <?= isset($v['cliente_nombre']) ? esc($v['cliente_nombre']) : 'ID Cliente: '.$v['cliente_id'] ?>
                                    </span>
                                </div>
                            </td>
                            <td class="text-muted">
                                <i class="fa-regular fa-calendar me-1"></i>
                                <?= date('d/m/Y', strtotime($v['fecha'])) ?>
                                <small class="ms-1 opacity-75"><?= date('H:i', strtotime($v['fecha'])) ?></small>
                            </td>
                            <td class="amount-col text-end">
                                <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2">
                                    S/ <?= number_format($v['total'], 2) ?>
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

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function() {
        // 1. DataTables
        $('#tablaReportes').DataTable({
            language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" },
            order: [[ 0, "desc" ]]
        });

        // 2. Chart.js
        const ctx = document.getElementById('graficoVentas').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_keys($resumen)) ?>,
                datasets: [{
                    label: 'Ventas Totales (S/)',
                    data: <?= json_encode(array_values($resumen)) ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 5,
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#2c3e50',
                        callbacks: {
                            label: function(context) {
                                return 'S/ ' + context.parsed.y.toLocaleString('es-PE', {minimumFractionDigits: 2});
                            }
                        }
                    }
                },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [5, 5], color: '#f0f0f0' } },
                    x: { grid: { display: false } }
                }
            }
        });
    });
</script>
<?= $this->endSection() ?>