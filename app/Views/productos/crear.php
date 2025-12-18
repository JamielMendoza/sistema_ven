<style>
    .form-label { font-weight: 500; color: #555; font-size: 0.9rem; }

    /* Inputs estilizados (Tema Verde para creación) */
    .form-control {
        border-radius: 10px; padding: 10px 15px; border: 1px solid #eee;
        background-color: #f9f9f9; transition: all 0.3s;
    }
    
    .form-control:focus {
        background-color: #fff; border-color: #11998e;
        box-shadow: 0 0 0 4px rgba(17, 153, 142, 0.1); outline: none;
    }

    .input-group-text {
        border: 1px solid #eee; background-color: #f9f9f9;
        border-radius: 10px 0 0 10px; border-right: none; color: #11998e;
    }
    
    .input-group .form-control { border-left: none; border-radius: 0 10px 10px 0; }

    /* Zona de carga de imagen */
    .image-preview-container {
        width: 100%; height: 160px; border: 2px dashed #ddd;
        border-radius: 15px; display: flex; align-items: center;
        justify-content: center; background-color: #fcfcfc;
        overflow: hidden; position: relative; cursor: pointer; transition: all 0.3s;
    }

    .image-preview-container:hover { border-color: #11998e; background-color: #f0fdfa; }
    .preview-text { text-align: center; color: #aaa; font-size: 0.85rem; }

    #imgPreview { width: 100%; height: 100%; object-fit: cover; display: none; }

    /* Botón Guardar */
    .btn-save-prod {
        background: linear-gradient(to right, #11998e, #38ef7d);
        border: none; color: white; padding: 12px 30px; border-radius: 50px;
        font-weight: 600; box-shadow: 0 4px 15px rgba(56, 239, 125, 0.4);
        transition: transform 0.2s;
    }
    .btn-save-prod:hover { transform: translateY(-2px); color: white; }
</style>

<form method="post" enctype="multipart/form-data" action="<?= site_url('productos/guardar') ?>">
    
    <div class="mb-3">
        <label class="form-label">Nombre del Producto</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-tag"></i></span>
            <input type="text" name="nombre" class="form-control" placeholder="Ej: Laptop HP Gamer" required>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Precio de Venta</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-dollar-sign"></i></span>
                <input type="number" step="0.01" name="precio" class="form-control" placeholder="0.00" required>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label">Stock Inicial</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-layer-group"></i></span>
                <input type="number" name="stock" class="form-control" placeholder="0" required>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Imagen del Producto</label>
        <input type="file" name="imagen" id="imagenInput" class="form-control mb-2" accept="image/*" onchange="previewImage(event)">
        
        <div class="image-preview-container" onclick="document.getElementById('imagenInput').click()">
            <div class="preview-text" id="previewText">
                <i class="fa-regular fa-image fa-2x mb-2"></i><br>
                <span>Click para seleccionar imagen</span>
            </div>
            <img id="imgPreview" src="#" alt="Previsualización">
        </div>
        <div class="form-text text-center small">JPG o PNG. Máx 2MB.</div>
    </div>

    <div class="text-center mt-4">
        <button type="button" class="btn btn-light rounded-pill me-2 px-4" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-save-prod">
            <i class="fa-solid fa-check me-2"></i> Guardar Producto
        </button>
    </div>
</form>

<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('imgPreview');
        const previewText = document.getElementById('previewText');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                previewText.style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.style.display = 'none';
            previewText.style.display = 'block';
        }
    }
</script>