<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>

<style>
    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        background: white;
        overflow: hidden;
    }

    .card-header-custom {
        background: white;
        padding: 1.5rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #f0f0f0;
    }

    .section-title {
        font-weight: 600;
        color: #2c3e50;
        margin: 0;
        display: flex;
        align-items: center;
    }

    .btn-new-sale {
        background: linear-gradient(to right, #11998e, #38ef7d);
        border: none;
        color: white;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 500;
        box-shadow: 0 4px 15px rgba(56, 239, 125, 0.3);
        text-decoration: none;
        transition: transform 0.2s;
    }
    .btn-new-sale:hover { transform: translateY(-2px); color: white; }

    /* Estilos de Tabla */
    #tablaVentas thead th {
        background-color: #f8f9fa;
        color: #666;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        border: none;
    }
    
    .id-col {
        font-family: 'Courier New', Courier, monospace;
        font-weight: 700;
        color: #444;
    }

    .amount-col {
        font-weight: 700;
        color: #2c3e50;
    }

    .btn-view {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        background-color: #e3f2fd;
        color: #2196f3;
        transition: all 0.2s;
        text-decoration: none;
    }
    .btn-view:hover {
        background-color: #2196f3;
        color: white;
        transform: scale(1.1);
    }
</style>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<div class="container-fluid py-4">
    <div class="card card-custom">
        <div class="card-header-custom">
            <h4 class="section-title">
                <i class="fa-solid fa-file-invoice-dollar text-primary me-3"></i> 
                Historial de Ventas
            </h4>
            <a href="<?= site_url('ventas/crear') ?>" class="btn-new-sale">
                <i class="fa-solid fa-plus me-2"></i> Nueva Venta
            </a>
        </div>

        <div class="card-body p-4">
            <div class="table-responsive">
                <table id="tablaVentas" class="table table-hover align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID Transacción</th>
                            <th>Cliente</th>
                            <th>Fecha de Emisión</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ventas as $v): ?>
                        <tr>
                            <td class="id-col">
                                #<?= str_pad($v['id'], 6, '0', STR_PAD_LEFT) ?>
                            </td>
                            
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle p-2 me-2 text-secondary d-none d-md-block">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                    <span class="fw-bold"><?= esc($v['cliente_nombre']) ?></span>
                                </div>
                            </td>

                            <td class="text-muted">
                                <i class="fa-regular fa-calendar me-1"></i>
                                <?= date('d/m/Y', strtotime($v['fecha'])) ?>
                                <small class="ms-1 opacity-75"><?= date('H:i', strtotime($v['fecha'])) ?></small>
                            </td>

                            <td class="amount-col text-end">
                                S/ <?= number_format($v['total'], 2) ?>
                            </td>

                            <td class="text-center">
                                <a href="<?= site_url('ventas/detalle/'.$v['id']) ?>" 
                                   class="btn-view" 
                                   title="Ver Detalle">
                                    <i class="fa-regular fa-eye"></i>
                                </a>
                                <a href="<?= site_url('ventas/pdf/'.$v['id']) ?>" 
                                   class="btn-view ms-1" 
                                   style="color: #f44336; background-color: #ffebee;"
                                   title="Descargar PDF">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#tablaVentas').DataTable({
            language: { 
                url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" 
            },
            order: [[ 0, "desc" ]],
            columnDefs: [
                { orderable: false, targets: [4] }
            ],
            pageLength: 10,
            responsive: true
        });
    });
</script>

<?= $this->endSection() ?>