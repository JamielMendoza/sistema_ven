<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>

<style>
    .card-custom {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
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
    .table-title { font-weight: 600; color: #333; margin: 0; display: flex; align-items: center; }
    
    .btn-add {
        background: linear-gradient(to right, #11998e, #38ef7d);
        border: none; color: white; padding: 10px 25px; border-radius: 50px;
        font-weight: 500; box-shadow: 0 4px 15px rgba(56, 239, 125, 0.3);
        transition: transform 0.2s; text-decoration: none;
        cursor: pointer;
    }
    .btn-add:hover { transform: translateY(-2px); color: white; }

    .btn-action {
        width: 35px; height: 35px; border-radius: 50%; display: inline-flex;
        align-items: center; justify-content: center; border: none;
        transition: all 0.2s; margin: 0 3px; color: white;
        cursor: pointer;
    }
    .btn-edit { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .btn-delete { background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%); }
    
    .avatar-circle {
        width: 40px; height: 40px; background-color: #e9ecef; color: #555;
        border-radius: 50%; display: flex; align-items: center;
        justify-content: center; font-weight: bold; margin-right: 15px;
    }

    /* Estilos del Modal */
    .modal-content { border: none; border-radius: 20px; }
    .modal-header { border-bottom: 1px solid #f8f9fa; }
</style>

<div class="container-fluid mt-4">
    <div class="card card-custom">
        <div class="card-header-custom">
            <h4 class="table-title">
                <i class="fa-solid fa-users text-primary me-3"></i> Listado de Clientes
            </h4>
            <button type="button" onclick="abrirModalCrear()" class="btn-add">
                <i class="fa-solid fa-plus me-2"></i> Nuevo Cliente
            </button>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive p-3">
                <table id="tablaClientes" class="table table-hover align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Contacto</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $c): ?>
                        <tr>
                            <td class="text-muted fw-bold">#<?= $c['id'] ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle">
                                        <?= strtoupper(substr($c['nombre'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold"><?= esc($c['nombre']) ?></div>
                                        <small class="text-muted">ID Cliente: <?= $c['id'] ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="mb-1">
                                        <i class="fa-regular fa-envelope text-muted me-2"></i>
                                        <?= esc($c['correo'] ?? 'Sin correo') ?>
                                    </span>
                                    <span class="small text-muted">
                                        <i class="fa-solid fa-phone text-muted me-2"></i>
                                        <?= esc($c['telefono'] ?? 'Sin teléfono') ?>
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">
                                <button onclick="abrirModalEditar(<?= $c['id'] ?>)" class="btn-action btn-edit" title="Editar">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                
                                <a href="<?= site_url('clientes/eliminar/' . $c['id']) ?>"
                                   class="btn-action btn-delete" 
                                   onclick="return confirm('¿Seguro que deseas eliminar este cliente?')" 
                                   title="Eliminar">
                                    <i class="fa-solid fa-trash"></i>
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

<div class="modal fade" id="modalCliente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="tituloModal">Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="cuerpoModal">
                <div class="text-center p-4">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        if (!$.fn.DataTable.isDataTable('#tablaClientes')) {
            $('#tablaClientes').DataTable({
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
                },
                responsive: true,
                columnDefs: [
                    { orderable: false, targets: 3 }
                ]
            });
        }
    });

    // Función para abrir Modal de Creación
    function abrirModalCrear() {
        $('#tituloModal').text('Registrar Nuevo Cliente');
        $('#cuerpoModal').html('<div class="text-center p-4"><div class="spinner-border text-primary" role="status"></div></div>');
        $('#modalCliente').modal('show');

        $.get("<?= site_url('clientes/crear') ?>", function(data) {
            $('#cuerpoModal').html(data);
        });
    }

    // Función para abrir Modal de Edición
    function abrirModalEditar(id) {
        $('#tituloModal').text('Editar Datos del Cliente');
        $('#cuerpoModal').html('<div class="text-center p-4"><div class="spinner-border text-primary" role="status"></div></div>');
        $('#modalCliente').modal('show');

        $.get("<?= site_url('clientes/editar/') ?>" + id, function(data) {
            $('#cuerpoModal').html(data);
        });
    }
</script>

<?= $this->endSection() ?>