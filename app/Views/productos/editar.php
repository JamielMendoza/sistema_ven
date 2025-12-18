<style>
    .form-label {
        font-weight: 500;
        color: #555;
        font-size: 0.9rem;
    }

    /* Inputs Modernos (Tema Azul) */
    .form-control {
        border-radius: 10px;
        padding: 10px 15px;
        border: 1px solid #eee;
        background-color: #f9f9f9;
        transition: all 0.3s;
    }

    .form-control:focus {
        background-color: #fff;
        border-color: #4facfe;
        box-shadow: 0 0 0 4px rgba(79, 172, 254, 0.1);
        outline: none;
    }

    .input-group-text {
        border: 1px solid #eee;
        background-color: #f9f9f9;
        border-radius: 10px 0 0 10px;
        border-right: none;
        color: #4facfe;
    }
    
    .input-group .form-control {
        border-left: none;
        border-radius: 0 10px 10px 0;
    }

    /* Botón Actualizar (Degradado Azul) */
    .btn-update-prod {
        background: linear-gradient(to right, #4facfe 0%, #00f2fe 100%);
        border: none;
        color: white;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(0, 242, 254, 0.4);
        transition: transform 0.2s;
    }

    .btn-update-prod:hover {
        transform: translateY(-2px);
        color: white;
    }

    .img-preview-edit {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #eee;
    }
</style>

<form method="post" action="<?= site_url('productos/actualizar/'.$producto['id']) ?>" enctype="multipart/form-data">
    
    <div class="mb-3">
        <label class="form-label">Nombre del Producto</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-tag"></i></span>
            <input type="text" name="nombre" class="form-control" 
                   value="<?= esc($producto['nombre']) ?>" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Precio de Venta</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-dollar-sign"></i></span>
                <input type="number" step="0.01" name="precio" class="form-control" 
                       value="<?= esc($producto['precio']) ?>" required>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Stock Actual</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-layer-group"></i></span>
                <input type="number" name="stock" class="form-control" 
                       value="<?= esc($producto['stock']) ?>" required>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label">Imagen del Producto (Opcional)</label>
        <div class="d-flex align-items-center gap-3">
            <?php 
                // ✅ VALIDACIÓN DE IMAGEN ACTUAL SEGÚN NUEVA RUTA
                $nombreImg = $producto['imagen'];
                $rutaFisica = FCPATH . 'uploads/productos/' . $nombreImg;
                
                if (!empty($nombreImg) && file_exists($rutaFisica)): ?>
                    <img src="<?= base_url('uploads/productos/' . $nombreImg) ?>" 
                         class="img-preview-edit" alt="Actual">
            <?php endif; ?>
            
            <input type="file" name="imagen" class="form-control" accept="image/*">
        </div>
        <small class="text-muted d-block mt-1">Sube una nueva imagen solo si deseas cambiarla.</small>
    </div>

    <div class="text-center mt-4">
        <button type="button" class="btn btn-light rounded-pill me-2 px-4" data-bs-dismiss="modal">
            Cancelar
        </button>
        
        <button type="submit" class="btn btn-update-prod">
            <i class="fa-solid fa-rotate me-2"></i> Actualizar Producto
        </button>
    </div>

</form>