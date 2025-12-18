<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>

<style>
    /* Estilos específicos para la tarjeta de productos */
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

    /* Miniatura de Producto */
    .product-thumb {
        width: 50px; height: 50px; object-fit: cover;
        border-radius: 10px; border: 1px solid #eee;
    }

    .product-placeholder {
        width: 50px; height: 50px; background-color: #f0f2f5;
        border-radius: 10px; display: flex; align-items: center;
        justify-content: center; color: #adb5bd; font-size: 1.2rem;
    }

    .price-tag { font-weight: 600; color: #2c3e50; }

    /* Botón Nuevo */
    .btn-add {
        background: linear-gradient(to right, #11998e, #38ef7d);
        border: none; color: white; padding: 10px 25px; border-radius: 50px;
        font-weight: 500; box-shadow: 0 4px 15px rgba(56, 239, 125, 0.3);
        text-decoration: none; transition: transform 0.2s; cursor: pointer;
    }
    .btn-add:hover { transform: translateY(-2px); color: white; }

    /* Botones de Acción */
    .btn-action {
        width: 32px; height: 32px; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        border: none; transition: all 0.2s; margin: 0 2px; color: white; font-size: 0.8rem;
        cursor: pointer;
    }
    .btn-edit { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .btn-delete { background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%); }
    .btn-action:hover { transform: scale(1.1); color: white; }

    /* Estilos del Modal */
    .modal-content { border: none; border-radius: 20px; }
</style>

<div class="container-fluid mt-4">
    <div class="card card-custom">
        <div class="card-header-custom">
            <h4 class="table-title">
                <i class="fa-solid fa-boxes-stacked text-primary me-3"></i> Listado de Productos
            </h4>
            <button type="button" onclick="abrirModalCrear()" class="btn-add">
                <i class="fa-solid fa-plus me-2"></i> Nuevo Producto
            </button>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive p-3">
                <table id="tablaProductos" class="table table-hover align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th width="5%">ID</th>
                            <th width="10%">Imagen</th>
                            <th>Nombre</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $p): ?>
                        <tr>
                            <td class="fw-bold text-muted">#<?= esc($p['id']) ?></td>
                            <td>
                                <?php 
                                    // LÓGICA DE VERIFICACIÓN DE IMAGEN
                                    $nombreImagen = $p['imagen'];
                                    $rutaFisica = FCPATH . 'uploads/productos/' . $nombreImagen;
                                    
                                    if (!empty($nombreImagen) && file_exists($rutaFisica)): ?>
                                        <img src="<?= base_url('uploads/productos/' . $nombreImagen) ?>" class="product-thumb" alt="Producto">
                                <?php else: ?>
                                    <div class="product-placeholder" title="Sin imagen o no encontrada">
                                        <i class="fa-solid fa-image"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="fw-500"><?= esc($p['nombre']) ?></td>
                            <td>
                                <span class="price-tag">$ <?= number_format($p['precio'], 2) ?></span>
                            </td>
                            <td>
                                <?php if($p['stock'] <= 5): ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger rounded-pill px-3">
                                        <i class="fa-solid fa-circle-exclamation me-1"></i> <?= esc($p['stock']) ?>
                                    </span>
                                <?php elseif($p['stock'] <= 20): ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning rounded-pill px-3">
                                        <?= esc($p['stock']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3">
                                        <?= esc($p['stock']) ?> u.
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <button onclick="abrirModalEditar(<?= $p['id'] ?>)" class="btn-action btn-edit" title="Editar">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                
                                <a href="<?= site_url('productos/eliminar/' . $p['id']) ?>"
                                   class="btn-action btn-delete" 
                                   onclick="return confirm('¿Seguro que deseas eliminar este producto?')" 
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

<div class="modal fade" id="modalProducto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="tituloModal">Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="cuerpoModal">
                <div class="text-center p-4">
                    <div class="spinner-border text-success" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        if (!$.fn.DataTable.isDataTable('#tablaProductos')) {
            $('#tablaProductos').DataTable({
                language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" },
                columnDefs: [
                    { orderable: false, targets: [1, 5] },
                    { searchable: false, targets: [1, 5] }
                ]
            });
        }
    });

    function abrirModalCrear() {
        $('#tituloModal').text('Registrar Nuevo Producto');
        $('#cuerpoModal').html('<div class="text-center p-4"><div class="spinner-border text-success"></div></div>');
        $('#modalProducto').modal('show');

        $.get("<?= site_url('productos/crear') ?>", function(data) {
            $('#cuerpoModal').html(data);
        });
    }

    function abrirModalEditar(id) {
        $('#tituloModal').text('Editar Producto');
        $('#cuerpoModal').html('<div class="text-center p-4"><div class="spinner-border text-primary"></div></div>');
        $('#modalProducto').modal('show');

        $.get("<?= site_url('productos/editar/') ?>" + id, function(data) {
            $('#cuerpoModal').html(data);
        });
    }
</script>

<?= $this->endSection() ?>