<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>

<style>
    /* Tarjeta Principal */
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

    .table-title {
        font-weight: 600;
        color: #333;
        margin: 0;
        display: flex;
        align-items: center;
    }

    /* Avatar Simulado */
    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin-right: 15px;
        flex-shrink: 0;
    }

    .avatar-admin { background-color: #2c3e50; color: white; }
    .avatar-vendedor { background-color: #e3f2fd; color: #2196f3; }

    /* Botón Nuevo */
    .btn-add {
        background: linear-gradient(to right, #11998e, #38ef7d);
        border: none;
        color: white;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 500;
        box-shadow: 0 4px 15px rgba(56, 239, 125, 0.3);
        text-decoration: none;
        transition: transform 0.2s;
        cursor: pointer;
    }
    .btn-add:hover { transform: translateY(-2px); color: white; }

    /* Botones Acción */
    .btn-action {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.2s;
        margin: 0 2px;
        color: white;
        font-size: 0.8rem;
        cursor: pointer;
    }

    .btn-edit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        box-shadow: 0 3px 10px rgba(118, 75, 162, 0.3);
    }

    .btn-delete {
        background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
        box-shadow: 0 3px 10px rgba(255, 65, 108, 0.3);
    }

    .btn-action:hover { transform: scale(1.1); color: white; }

    /* Estilos para el Modal */
    .modal-content { border: none; border-radius: 20px; }
    .modal-header { border-bottom: 1px solid #f8f9fa; padding: 1.5rem; }
</style>

<div class="container-fluid mt-4">
    <div class="card card-custom">
        <div class="card-header-custom">
            <h4 class="table-title">
                <i class="fa-solid fa-users-gear text-primary me-3"></i> Gestión de Usuarios
            </h4>
            <button type="button" class="btn-add" onclick="abrirModalCrear()">
                <i class="fa-solid fa-user-plus me-2"></i> Nuevo Usuario
            </button>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive p-3">
                <table id="tablaUsuarios" class="table table-hover align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th width="5%">ID</th>
                            <th>Usuario / Rol</th> 
                            <th>Nombre Completo</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u): ?>
                            <?php 
                                $esAdmin = (strtolower($u['rol']) === 'admin');
                                $avatarClass = $esAdmin ? 'avatar-admin' : 'avatar-vendedor';
                                $iconClass = $esAdmin ? 'fa-user-shield' : 'fa-user';
                                $rolBadgeClass = $esAdmin ? 'bg-dark' : 'bg-info bg-opacity-10 text-info border border-info';
                            ?>
                        <tr>
                            <td class="fw-bold text-muted">#<?= esc($u['id']) ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle <?= $avatarClass ?>">
                                        <i class="fa-solid <?= $iconClass ?>"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark"><?= esc($u['usuario']) ?></div>
                                        <span class="badge rounded-pill <?= $rolBadgeClass ?>" style="font-size: 0.75rem;">
                                            <?= strtoupper(esc($u['rol'])) ?>
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-500"><?= esc($u['nombre']) ?></td>
                            <td class="text-center">
                                <span class="badge bg-success rounded-pill">
                                    <i class="fa-solid fa-circle-check me-1"></i> Activo
                                </span>
                            </td>
                            <td class="text-center">
                                <button onclick="abrirModalEditar(<?= $u['id'] ?>)" class="btn-action btn-edit" title="Editar Usuario">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                
                                <a href="<?= site_url('usuarios/eliminar/' . $u['id']) ?>" 
                                   class="btn-action btn-delete" 
                                   onclick="return confirm('¿Estás seguro de eliminar al usuario <?= esc($u['usuario']) ?>?')"
                                   title="Eliminar Usuario">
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

<div class="modal fade" id="modalGeneral" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="tituloModal">Cargando...</h5>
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
        if (!$.fn.DataTable.isDataTable('#tablaUsuarios')) {
            $('#tablaUsuarios').DataTable({
                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
                },
                columnDefs: [
                    { orderable: false, targets: [4] },
                    { searchable: false, targets: [4] }
                ]
            });
        }
    });

    // Función para abrir Modal de Creación
    function abrirModalCrear() {
        $('#tituloModal').text('Nuevo Usuario');
        $('#cuerpoModal').html('<div class="text-center p-4"><div class="spinner-border text-primary" role="status"></div></div>');
        $('#modalGeneral').modal('show');

        $.get("<?= site_url('usuarios/crear') ?>", function(data) {
            $('#cuerpoModal').html(data);
        });
    }

    // Función para abrir Modal de Edición
    function abrirModalEditar(id) {
        $('#tituloModal').text('Editar Usuario');
        $('#cuerpoModal').html('<div class="text-center p-4"><div class="spinner-border text-primary" role="status"></div></div>');
        $('#modalGeneral').modal('show');

        $.get("<?= site_url('usuarios/editar/') ?>" + id, function(data) {
            $('#cuerpoModal').html(data);
        });
    }
</script>

<?= $this->endSection() ?>