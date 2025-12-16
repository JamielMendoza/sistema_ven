<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Venta #<?= $venta['id'] ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            color: #444;
        }

        /* Estilo tipo Hoja/Factura */
        .invoice-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .invoice-header {
            background: linear-gradient(to right, #2c3e50, #34495e);
            color: white;
            padding: 2rem;
            position: relative;
        }

        /* Marca de agua o adorno */
        .invoice-icon {
            position: absolute;
            right: 30px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 5rem;
            opacity: 0.1;
            color: white;
        }

        .info-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .info-value {
            font-size: 1.1rem;
            font-weight: 500;
            color: #333;
        }

        /* Tabla de items */
        .table-invoice th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #eee;
            color: #555;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        .table-invoice td {
            vertical-align: middle;
            padding: 1rem 0.75rem;
        }

        /* Sección de Totales */
        .total-section {
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: right;
        }

        .total-label {
            font-size: 1rem;
            color: #666;
            margin-right: 15px;
        }

        .total-amount {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2c3e50; /* Color oscuro */
        }
        
        .btn-print {
            background-color: #6c757d;
            color: white;
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
            transition: 0.3s;
        }
        .btn-print:hover { background-color: #5a6268; color: white; }

        /* Ocultar botones al imprimir */
        @media print {
            .no-print { display: none !important; }
            body { background-color: white; }
            .invoice-card { box-shadow: none; }
        }
    </style>
</head>
<body>

    <div class="container mt-5 mb-5">
        
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <div class="d-flex justify-content-between align-items-center mb-4 no-print">
                    <a href="<?= site_url('ventas/listado') ?>" class="text-decoration-none text-muted">
                        <i class="fa-solid fa-arrow-left me-2"></i> Volver al listado
                    </a>
                    <button onclick="window.print()" class="btn btn-print">
                        <i class="fa-solid fa-print me-2"></i> Imprimir Comprobante
                    </button>
                </div>

                <div class="card invoice-card">
                    
                    <div class="invoice-header">
                        <i class="fa-solid fa-file-invoice-dollar invoice-icon"></i>
                        <div class="row">
                            <div class="col-md-6">
                                <h2 class="fw-bold m-0">Comprobante de Venta</h2>
                                <p class="mb-0 opacity-75">Orden #<?= str_pad($venta['id'], 6, '0', STR_PAD_LEFT) ?></p>
                            </div>
                            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                                <span class="badge bg-success border border-light">PAGADO</span>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        
                        <div class="row mb-5">
                            <div class="col-md-4 mb-4 mb-md-0">
                                <div class="info-label">Cliente</div>
                                <div class="info-value">
                                    <i class="fa-regular fa-user me-2 text-primary"></i>
                                    <?= esc($cliente['nombre']) ?>
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-4 mb-md-0">
                                <div class="info-label">Fecha de Emisión</div>
                                <div class="info-value">
                                    <i class="fa-regular fa-calendar me-2 text-primary"></i>
                                    <?= date('d/m/Y', strtotime($venta['fecha'])) ?>
                                    <small class="text-muted ms-1" style="font-size:0.7em"><?= date('H:i', strtotime($venta['fecha'])) ?></small>
                                </div>
                            </div>

                            <div class="col-md-4 text-md-end">
                                <div class="info-label">ID Transacción</div>
                                <div class="info-value text-secondary">
                                    #<?= $venta['id'] ?>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive mb-4">
                            <table class="table table-invoice">
                                <thead>
                                    <tr>
                                        <th width="50%">Producto</th>
                                        <th class="text-center">Cantidad</th>
                                        <th class="text-end">Precio Unit. (Est.)</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($detalles as $d): ?>
                                        <?php $precioUnitario = $d['cantidad'] > 0 ? $d['subtotal'] / $d['cantidad'] : 0; ?>
                                        <tr>
                                            <td>
                                                <span class="fw-bold text-dark"><?= esc($d['producto_nombre']) ?></span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-light text-dark border">
                                                    <?= esc($d['cantidad']) ?>
                                                </span>
                                            </td>
                                            <td class="text-end text-muted">
                                                $ <?= number_format($precioUnitario, 2) ?>
                                            </td>
                                            <td class="text-end fw-bold text-dark">
                                                $ <?= number_format($d['subtotal'], 2) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="row justify-content-end">
                            <div class="col-md-5">
                                <div class="total-section">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-muted">Subtotal</span>
                                        <span class="fw-bold">$ <?= number_format($venta['total'], 2) ?></span>
                                    </div>
                                    <hr style="border-top: 1px dashed #ccc;">
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="total-label fw-bold text-uppercase">Total Total</span>
                                        <span class="total-amount text-primary">$ <?= number_format($venta['total'], 2) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 pt-4 text-center border-top">
                            <p class="text-muted small mb-0">Gracias por su compra</p>
                            <p class="text-muted small">Para cualquier consulta sobre esta factura, contacte con soporte.</p>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>