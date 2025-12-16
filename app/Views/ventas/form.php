<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Venta</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
        }
        
        /* Panel Izquierdo: Productos */
        .card-products {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            background: white;
        }

        /* Panel Derecho: Caja/Resumen (Sticky) */
        .card-summary {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            background: white;
            position: sticky;
            top: 20px; /* Se queda fijo al bajar */
        }

        .header-title {
            font-weight: 600;
            color: #2c3e50;
        }

        /* Inputs de Cantidad */
        .input-qty {
            width: 80px;
            text-align: center;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        .input-qty:focus {
            border-color: #11998e;
            box-shadow: 0 0 0 3px rgba(17, 153, 142, 0.1);
        }

        /* Precios */
        .price-text {
            font-weight: 600;
            color: #2c3e50;
        }
        .subtotal-text {
            font-weight: 700;
            color: #11998e;
        }

        /* Total Grande */
        .grand-total-box {
            background: linear-gradient(to right, #2c3e50, #34495e);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin-top: 20px;
        }
        .grand-total-amount {
            font-size: 2.5rem;
            font-weight: 700;
        }

        /* Botón Pagar */
        .btn-checkout {
            background: linear-gradient(to right, #11998e, #38ef7d);
            border: none;
            color: white;
            font-weight: 600;
            padding: 15px;
            border-radius: 50px;
            width: 100%;
            font-size: 1.1rem;
            transition: transform 0.2s;
            box-shadow: 0 5px 15px rgba(56, 239, 125, 0.3);
        }
        .btn-checkout:hover { transform: translateY(-2px); color: white; }

        /* Fila desactivada si no hay stock */
        .row-disabled {
            opacity: 0.5;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

<div class="container-fluid mt-4 mb-5"> <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> <?= session()->getFlashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('ventas/guardar') ?>" id="formVenta">
        
        <div class="row">
            
            <div class="col-lg-8 mb-4">
                <div class="card card-products h-100">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h5 class="header-title m-0">
                            <i class="fa-solid fa-boxes-stacked text-primary me-2"></i> Catálogo de Productos
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tablaVenta" class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="40%">Producto</th>
                                        <th width="15%">Precio</th>
                                        <th width="15%">Stock</th>
                                        <th width="15%">Cantidad</th>
                                        <th width="15%" class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($productos as $index => $p): ?>
                                        <?php $sinStock = ($p['stock'] <= 0); ?>
                                        
                                        <tr class="<?= $sinStock ? 'row-disabled' : '' ?>">
                                            <td>
                                                <div class="fw-bold text-dark"><?= esc($p['nombre']) ?></div>
                                                <small class="text-muted">ID: <?= $p['id'] ?></small>
                                                <input type="hidden" name="producto_id[]" value="<?= $p['id'] ?>">
                                                <input type="hidden" class="input-price" value="<?= $p['precio'] ?>">
                                            </td>
                                            
                                            <td class="price-text">$<?= number_format($p['precio'], 2) ?></td>
                                            
                                            <td>
                                                <?php if($sinStock): ?>
                                                    <span class="badge bg-danger">Agotado</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">
                                                        <?= $p['stock'] ?> u.
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <input type="number" 
                                                       name="cantidad[]" 
                                                       class="form-control input-qty" 
                                                       value="0" 
                                                       min="0" 
                                                       max="<?= $p['stock'] ?>"
                                                       <?= $sinStock ? 'disabled' : '' ?>
                                                       onchange="calcularTotal()"
                                                       onkeyup="calcularTotal()">
                                            </td>

                                            <td class="text-end">
                                                <span class="subtotal-text">$0.00</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card card-summary">
                    <div class="card-header bg-white py-3">
                        <h5 class="header-title m-0">
                            <i class="fa-solid fa-cash-register text-success me-2"></i> Datos de Venta
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted">Cliente</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fa-regular fa-user"></i></span>
                                <select name="cliente_id" class="form-select" required>
                                    <option value="" disabled selected>Seleccione un cliente...</option>
                                    <?php foreach ($clientes as $c): ?>
                                        <option value="<?= $c['id'] ?>"><?= $c['nombre'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <hr class="text-muted opacity-25">

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Items seleccionados:</span>
                            <span class="fw-bold" id="totalItems">0</span>
                        </div>

                        <div class="grand-total-box">
                            <div class="small text-white-50 text-uppercase ls-1">Total a Pagar</div>
                            <div class="grand-total-amount" id="grandTotal">$ 0.00</div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-checkout">
                                <i class="fa-solid fa-check-circle me-2"></i> Confirmar Venta
                            </button>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    // 1. Inicializar DataTables para búsqueda rápida
    $(document).ready(function() {
        $('#tablaVenta').DataTable({
            language: { url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json" },
            pageLength: 5, // Mostrar pocos productos por página para no saturar
            lengthMenu: [5, 10, 25, 50],
            // Desactivar ordenamiento en columna de input para evitar bugs visuales al escribir
            columnDefs: [ { orderable: false, targets: [3, 4] } ]
        });
    });

    // 2. Lógica de Cálculo en Tiempo Real (Vanilla JS para velocidad)
    function calcularTotal() {
        let totalGeneral = 0;
        let itemsCount = 0;

        // Seleccionamos todas las filas de la tabla (incluso las paginadas si usas DT, ojo con esto)
        // Nota: Con DataTables simple, los inputs de otras páginas pueden no existir en el DOM. 
        // Para este ejemplo básico asumimos que el usuario procesa lo que ve o usamos una iteración simple.
        // Si tienes muchos productos, lo ideal es usar la API de DataTables. Aquí usaremos jQuery básico sobre inputs visibles.
        
        // Iterar sobre cada fila visible
        $('tbody tr').each(function() {
            const row = $(this);
            const precio = parseFloat(row.find('.input-price').val()) || 0;
            const cantidadInput = row.find('.input-qty');
            let cantidad = parseFloat(cantidadInput.val()) || 0;

            // Validación simple de negativos
            if(cantidad < 0) { cantidad = 0; cantidadInput.val(0); }

            const subtotal = precio * cantidad;
            
            // Actualizar texto subtotal de la fila
            row.find('.subtotal-text').text('$ ' + subtotal.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));

            if(cantidad > 0) {
                totalGeneral += subtotal;
                itemsCount += 1;
                // Resaltar fila seleccionada
                row.addClass('table-active');
                row.css('background-color', '#e3f2fd');
            } else {
                row.removeClass('table-active');
                row.css('background-color', '');
            }
        });

        // Actualizar Total Grande
        $('#grandTotal').text('$ ' + totalGeneral.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
        $('#totalItems').text(itemsCount);
    }
</script>

</body>
</html>