<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket #<?= $venta['id'] ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inconsolata:wght@400;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inconsolata', monospace;
            background-color: #f0f2f5;
            color: #000;
        }

        .ticket-container {
            background: white;
            width: 380px; 
            margin: 20px auto;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 4px;
        }

        .ticket-header { text-align: center; margin-bottom: 15px; }
        .store-name { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1.5rem; margin-bottom: 0; }
        .dashed-line { border-top: 1px dashed #000; margin: 10px 0; }
        .info-row { display: flex; justify-content: space-between; font-size: 0.9rem; margin-bottom: 3px; }
        .table-ticket { width: 100%; font-size: 0.85rem; margin-top: 10px; }
        .table-ticket th { border-bottom: 1px dashed #000; text-transform: uppercase; padding-bottom: 5px; }
        .table-ticket td { padding: 5px 0; vertical-align: top; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .total-row { display: flex; justify-content: space-between; font-weight: bold; font-size: 1.1rem; }
        .footer-ticket { text-align: center; font-size: 0.8rem; margin-top: 20px; }
        
        /* Botones superiores */
        .controls { 
            max-width: 380px; 
            margin: 20px auto; 
            display: flex; 
            gap: 10px;
        }

        /* CONFIGURACIÓN DE IMPRESIÓN */
        @media print {
            .no-print { display: none !important; }
            body { background-color: white; margin: 0; padding: 0; }
            .ticket-container {
                width: 100%; 
                box-shadow: none;
                margin: 0;
                padding: 10px;
            }
            @page { margin: 0; size: auto; }
        }
    </style>
</head>
<body>

    <div class="controls no-print">
        <a href="<?= site_url('ventas/listado') ?>" class="btn btn-secondary flex-grow-1">
            <i class="fa-solid fa-arrow-left"></i> Volver
        </a>
        <button onclick="ejecutarImpresion()" class="btn btn-dark flex-grow-1">
            <i class="fa-solid fa-print"></i> Imprimir Ticket
        </button>
    </div>

    <div class="ticket-container" id="ticket">
        <div class="ticket-header">
            <p class="store-name">MI SISTEMA VENTA</p>
            <p class="mb-0 small">R.U.C. 20123456789</p>
            <p class="mb-0 small">Av. Floral - UNAP</p>
            <p class="mb-0 small">Tel: (01) 456-7890</p>
        </div>

        <div class="dashed-line"></div>

        <div class="info-section">
            <div class="info-row">
                <span>TICKET:</span>
                <span>#<?= str_pad($venta['id'], 8, '0', STR_PAD_LEFT) ?></span>
            </div>
            <div class="info-row">
                <span>FECHA:</span>
                <span><?= date('d/m/Y H:i', strtotime($venta['fecha'])) ?></span>
            </div>
            <div class="info-row">
                <span>CLIENTE:</span>
                <span><?= strtoupper(esc($cliente['nombre'])) ?></span>
            </div>
        </div>

        <div class="dashed-line"></div>

        <table class="table-ticket">
            <thead>
                <tr>
                    <th width="15%">CANT</th>
                    <th width="55%">DESCRIPCIÓN</th>
                    <th width="30%" class="text-end">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($detalles as $d): ?>
                    <?php $precioUnitario = $d['cantidad'] > 0 ? $d['subtotal'] / $d['cantidad'] : 0; ?>
                    <tr>
                        <td class="text-center"><?= $d['cantidad'] ?></td>
                        <td>
                            <?= strtoupper(esc($d['producto_nombre'])) ?><br>
                            <small>P.U. S/ <?= number_format($precioUnitario, 2) ?></small>
                        </td>
                        <td class="text-end">S/ <?= number_format($d['subtotal'], 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="dashed-line"></div>

        <div class="total-container">
            <div class="total-row">
                <span>TOTAL A PAGAR:</span>
                <span>S/ <?= number_format($venta['total'], 2) ?></span>
            </div>
        </div>

        <div class="dashed-line"></div>

        <div class="footer-ticket">
            <p class="mb-1 fw-bold">¡GRACIAS POR SU COMPRA!</p>
            <p class="mb-0">Vuelva pronto</p>
        </div>
    </div>

    <script>
        function ejecutarImpresion() {
            // 1. Abrir cuadro de impresión
            window.print();

            // 2. Esperar a que el usuario termine y redirigir
            // Nota: Este evento se dispara cuando se cierra el diálogo de impresión
            window.onafterprint = function() {
                window.location.href = "<?= site_url('ventas/listado') ?>";
            };
        }
    </script>

</body>
</html>