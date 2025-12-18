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
    .btn-update-client {
        background: linear-gradient(to right, #4facfe 0%, #00f2fe 100%);
        border: none;
        color: white;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(0, 242, 254, 0.4);
        transition: transform 0.2s;
    }

    .btn-update-client:hover {
        transform: translateY(-2px);
        color: white;
    }
</style>

<form method="post" action="<?= site_url('clientes/actualizar/'.$cliente['id']) ?>">
    
    <div class="mb-3">
        <label class="form-label">Nombre Completo</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
            <input type="text" name="nombre" class="form-control" 
                   value="<?= esc($cliente['nombre']) ?>" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Correo Electrónico</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
            <input type="email" name="correo" class="form-control" 
                   value="<?= esc($cliente['correo']) ?>" required>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label">Teléfono / Celular</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
            <input type="text" name="telefono" class="form-control" 
                   value="<?= esc($cliente['telefono']) ?>" required>
        </div>
    </div>

    <div class="text-center mt-4">
        <button type="button" class="btn btn-light rounded-pill me-2 px-4" data-bs-dismiss="modal">
            Cancelar
        </button>
        
        <button type="submit" class="btn btn-update-client">
            <i class="fa-solid fa-rotate me-2"></i> Actualizar Cliente
        </button>
    </div>

</form>