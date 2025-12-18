<style>
    .form-label {
        font-weight: 500;
        color: #555;
        font-size: 0.9rem;
    }

    /* Inputs Modernos */
    .form-control, .form-select {
        border-radius: 10px;
        padding: 10px 15px;
        border: 1px solid #eee;
        background-color: #f9f9f9;
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
        background-color: #fff;
        border-color: #11998e;
        box-shadow: 0 0 0 4px rgba(17, 153, 142, 0.1);
        outline: none;
    }

    .input-group-text {
        border: 1px solid #eee;
        background-color: #f9f9f9;
        border-radius: 10px 0 0 10px;
        border-right: none;
        color: #11998e;
    }
    
    .input-group .form-control, 
    .input-group .form-select {
        border-left: none;
        border-radius: 0 10px 10px 0;
    }

    .btn-eye {
        border: 1px solid #eee;
        border-left: none;
        background-color: #f9f9f9;
        color: #aaa;
        border-radius: 0 10px 10px 0;
        cursor: pointer;
    }

    /* Botón Guardar (Gradiente Verde) */
    .btn-save {
        background: linear-gradient(to right, #11998e, #38ef7d);
        border: none;
        color: white;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(56, 239, 125, 0.4);
        transition: transform 0.2s;
    }
    .btn-save:hover { transform: translateY(-2px); color: white; }
</style>

<form method="post" action="<?= site_url('usuarios/guardar') ?>">
    
    <div class="mb-3">
        <label class="form-label">Nombre Completo</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-regular fa-id-card"></i></span>
            <input type="text" name="nombre" class="form-control" placeholder="Ej: Juan Pérez" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Nombre de Usuario</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
            <input type="text" name="usuario" class="form-control" placeholder="Ej: jperez" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Contraseña</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
            <input type="password" name="clave" id="txtPasswordCreate" class="form-control" style="border-radius: 0;" placeholder="••••••••" required>
            <button class="btn btn-eye" type="button" onclick="togglePasswordCreate()">
                <i class="fa-regular fa-eye" id="eyeIconCreate"></i>
            </button>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label">Rol de Acceso</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-user-shield"></i></span>
            <select name="rol" class="form-select" required>
                <option value="" disabled selected>Seleccione un rol...</option>
                <option value="admin">Administrador (Acceso Total)</option>
                <option value="vendedor">Vendedor (Solo Ventas)</option>
            </select>
        </div>
    </div>

    <div class="text-center mt-4">
        <button type="button" class="btn btn-light rounded-pill me-2" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-save">
            <i class="fa-solid fa-check me-2"></i> Guardar Usuario
        </button>
    </div>
</form>

<script>
    function togglePasswordCreate() {
        const passwordInput = document.getElementById('txtPasswordCreate');
        const eyeIcon = document.getElementById('eyeIconCreate');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>