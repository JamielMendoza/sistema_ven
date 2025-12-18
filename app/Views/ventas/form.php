<style>
    .price-text { font-weight: 600; }
    .subtotal-text { font-weight: 700; color: #11998e; }
    .grand-total-box { background: #2c3e50; color: white; padding: 20px; border-radius: 10px; text-align: center; }
    .grand-total-amount { font-size: 2.2rem; font-weight: 700; }
    .btn-checkout { background: linear-gradient(to right, #11998e, #38ef7d); border: none; color: white; font-weight: 600; padding: 15px; border-radius: 50px; width: 100%; }
</style>

<div class="container-fluid p-3">
    <form method="post" action="<?= site_url('ventas/guardar') ?>">
        <div class="row">
            <div class="col-lg-8 border-end">
                <div class="table-responsive">
                    <table id="tablaSeleccion" class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Producto</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th width="100px">Cant.</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos as $p): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($p['nombre']) ?></strong>
                                    <input type="hidden" name="producto_id[]" value="<?= $p['id'] ?>">
                                    <input type="hidden" class="input-price" value="<?= $p['precio'] ?>">
                                </td>
                                <td>S/ <?= number_format($p['precio'], 2) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= $p['stock'] ?></span></td>
                                <td>
                                    <input type="number" name="cantidad[]" class="form-control form-control-sm input-qty" value="0" min="0" max="<?= $p['stock'] ?>" onchange="calcularTotal()" onkeyup="calcularTotal()">
                                </td>
                                <td class="text-end subtotal-text">S/ 0.00</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-4 p-3">
                <label class="fw-bold mb-2">Seleccionar Cliente</label>
                <select name="cliente_id" class="form-select mb-4" required>
                    <option value="">Buscar cliente...</option>
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= $c['nombre'] ?></option>
                    <?php endforeach; ?>
                </select>

                <div class="grand-total-box mb-4">
                    <small>TOTAL A COBRAR</small>
                    <div class="grand-total-amount" id="grandTotal">S/ 0.00</div>
                </div>

                <button type="submit" class="btn btn-checkout">
                    <i class="fa-solid fa-check-circle me-2"></i> CONFIRMAR VENTA
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    function calcularTotal() {
        let total = 0;
        $('#tablaSeleccion tbody tr').each(function() {
            let p = parseFloat($(this).find('.input-price').val()) || 0;
            let c = parseFloat($(this).find('.input-qty').val()) || 0;
            let sub = p * c;
            $(this).find('.subtotal-text').text('S/ ' + sub.toFixed(2));
            total += sub;
        });
        $('#grandTotal').text('S/ ' + total.toFixed(2));
    }
    $('#tablaSeleccion').DataTable({ language: {url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"}, pageLength: 5, lengthChange: false });
</script>