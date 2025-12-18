<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>

<style>
    .card-custom { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); background: white; overflow: hidden; }
    .card-header-custom { background: white; padding: 1.5rem 2rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f0f0f0; }
    .section-title { font-weight: 600; color: #2c3e50; margin: 0; display: flex; align-items: center; }
    .btn-new-sale { background: linear-gradient(to right, #11998e, #38ef7d); border: none; color: white; padding: 10px 25px; border-radius: 50px; font-weight: 500; box-shadow: 0 4px 15px rgba(56, 239, 125, 0.3); text-decoration: none; transition: transform 0.2s; cursor: pointer; }
    .btn-new-sale:hover { transform: translateY(-2px); color: white; }
    #tablaVentas thead th { background-color: #f8f9fa; color: #666; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; border: none; }
    .id-col { font-family: 'Courier New', Courier, monospace; font-weight: 700; color: #444; }
    .amount-col { font-weight: 700; color: #2c3e50; }
    .btn-view { width: 35px; height: 35px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; border: none; background-color: #e3f2fd; color: #2196f3; transition: all 0.2s; cursor: pointer; }
    .btn-view:hover { background-color: #2196f3; color: white; transform: scale(1.1); }
</style>

<div class="container-fluid py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-check-circle me-2"></i> <?= session()->getFlashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card card-custom">
        <div class="card-header-custom">
            <h4 class="section-title">
                <i class="fa-solid fa-file-invoice-dollar text-primary me-3"></i> Historial de Ventas
            </h4>
            <button type="button" class="btn-new-sale" data-bs-toggle="modal" data-bs-target="#modalVenta">
                <i class="fa-solid fa-plus me-2"></i> Nueva Venta
            </button>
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
                            <th class="text-center">Recibo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ventas as $v): ?>
                        <tr>
                            <td class="id-col">#<?= str_pad($v['id'], 6, '0', STR_PAD_LEFT) ?></td>
                            <td><span class="fw-bold"><?= esc($v['cliente_nombre']) ?></span></td>
                            <td class="text-muted"><?= date('d/m/Y H:i', strtotime($v['fecha'])) ?></td>
                            <td class="amount-col text-end">S/ <?= number_format($v['total'], 2) ?></td>
                            <td class="text-center">
                                <button type="button" class="btn-view" onclick="verRecibo(<?= $v['id'] ?>)">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalVenta" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header border-0 bg-light">
                <h5 class="modal-title fw-bold">Registrar Nueva Venta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" id="contenedorFormVenta">
                <div class="text-center p-5">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalRecibo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header border-0 bg-light">
                <h5 class="modal-title fw-bold">Detalle de Recibo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="contenedorRecibo">
                <div class="text-center p-4">
                    <div class="spinner-border text-info" role="status"></div>
                </div>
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
            language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" },
            order: [[ 0, "desc" ]]
        });

        // Cargar Formulario
        $('#modalVenta').on('show.bs.modal', function () {
            $.get('<?= site_url('ventas/crear') ?>', function(data) {
                $('#contenedorFormVenta').html(data);
            });
        });
    });

    // Función para ver Recibo en Modal
    function verRecibo(id) {
        var myModal = new bootstrap.Modal(document.getElementById('modalRecibo'));
        myModal.show();
        $.get('<?= site_url('ventas/detalle/') ?>' + id, function(data) {
            $('#contenedorRecibo').html(data);
        });
    }
</script>

<?= $this->endSection() ?>