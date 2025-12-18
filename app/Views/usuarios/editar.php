<style>
    /* Estilos específicos para el formulario dentro del modal */
    .form-label {
        font-weight: 500;
        color: #555;
        font-size: 0.9rem;
    }

    .form-control, .form-select {
        border-radius: 10px;
        padding: 10px 15px;
        border: 1px solid #eee;
        background-color: #f9f9f9;
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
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

    .btn-eye {
        border: 1px solid #eee;
        border-left: none;
        background-color: #f9f9f9;
        color: #aaa;
        border-radius: 0 10px 10px 0;
        cursor: pointer;
    }

    .btn-update {
        background: linear-gradient(to right, #4facfe 0%, #00f2fe 100%);
        border: none;
        color: white;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(0, 242, 254, 0.4);
        transition: 0.3s;
    }

    .btn-update:hover { transform: translateY(-2px); color: white; }
</style>

<form method="post" action="<?= site_url('usuarios/actualizar/'.$usuario['id']) ?>">
    
    <div class="mb-3">
        <label class="form-label">Nombre Completo</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-regular fa-id-card"></i></span>
            <input type="text" name="nombre" class="form-control" 
                   value="<?= esc($usuario['nombre']) ?>" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Nombre de Usuario</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
            <input type="text" name="usuario" class="form-control" 
                   value="<?= esc($usuario['usuario']) ?>" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label d-flex justify-content-between">
            Contraseña
            <span class="text-muted small fw-normal">(Opcional)</span>
        </label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
            <input type="password" name="clave" id="txtPasswordEdit" class="form-control" style="border-radius: 0;" placeholder="Nueva clave...">
            <button class="btn btn-eye" type="button" onclick="togglePasswordEdit()">
                <i class="fa-regular fa-eye" id="eyeIconEdit"></i>
            </button>
        </div>
        <div class="form-text text-muted" style="font-size: 0.75rem;">
            <i class="fa-solid fa-circle-info me-1"></i> Dejar en blanco para mantener la actual.
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label">Rol de Acceso</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-user-shield"></i></span>
            <select name="rol" class="form-select" required>
                <option value="admin" <?= $usuario['rol'] == 'admin' ? 'selected' : '' ?>>Administrador</option>
                <option value="vendedor" <?= $usuario['rol'] == 'vendedor' ? 'selected' : '' ?>>Vendedor</option>
            </select>
        </div>
    </div>

    <div class="text-center mt-4">
        <button type="button" class="btn btn-light rounded-pill me-2" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-update">
            <i class="fa-solid fa-rotate me-2"></i> Guardar Cambios
        </button>
    </div>
</form>

<script>
    // Función de ver contraseña específica para este modal
    function togglePasswordEdit() {
        const passwordInput = document.getElementById('txtPasswordEdit');
        const eyeIcon = document.getElementById('eyeIconEdit');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>