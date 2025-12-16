<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Usuario</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
        }

        .card-form {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            background: white;
            overflow: hidden;
        }

        .card-header-custom {
            padding: 2rem 2rem 1rem;
            text-align: center;
            background: white;
        }

        .form-label {
            font-weight: 500;
            color: #555;
            font-size: 0.9rem;
        }

        /* Inputs Modernos */
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #eee;
            background-color: #f9f9f9;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            background-color: #fff;
            border-color: #11998e;
            box-shadow: 0 0 0 4px rgba(17, 153, 142, 0.1);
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

        /* Botón para ver contraseña */
        .btn-eye {
            border: 1px solid #eee;
            border-left: none;
            background-color: #f9f9f9;
            color: #aaa;
            border-radius: 0 10px 10px 0;
            cursor: pointer;
            z-index: 10;
        }
        .btn-eye:hover { color: #555; }
        
        /* Ajuste para que el input de pass no tenga borde redondeado a la derecha */
        .input-pass { border-radius: 0 !important; }

        /* Botón Guardar (Gradiente Verde) */
        .btn-save {
            background: linear-gradient(to right, #11998e, #38ef7d);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(56, 239, 125, 0.4);
            transition: transform 0.2s;
        }

        .btn-save:hover { transform: translateY(-2px); color: white; }

        .btn-cancel {
            background: transparent;
            border: 2px solid #eee;
            color: #777;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 500;
            margin-right: 10px;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-cancel:hover { background: #eee; color: #333; }
    </style>
</head>
<body>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                
                <div class="card card-form">
                    
                    <div class="card-header-custom">
                        <div class="mb-3">
                            <span class="fa-stack fa-2x" style="font-size: 1.5rem;">
                                <i class="fa-solid fa-circle fa-stack-2x text-success opacity-25"></i>
                                <i class="fa-solid fa-user-plus fa-stack-1x text-success"></i>
                            </span>
                        </div>
                        <h4 class="fw-bold text-dark">Registrar Usuario</h4>
                        <p class="text-muted small">Crea credenciales de acceso al sistema</p>
                    </div>

                    <div class="card-body p-4 pt-0">
                        <form method="post" action="<?= site_url('usuarios/guardar') ?>">
                            
                            <div class="mb-4">
                                <label class="form-label">Nombre Completo</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-regular fa-id-card"></i></span>
                                    <input type="text" name="nombre" class="form-control" placeholder="Ej: Juan Pérez" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Nombre de Usuario</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                                    <input type="text" name="usuario" class="form-control" placeholder="Ej: jperez" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                    <input type="password" name="clave" id="txtPassword" class="form-control input-pass" placeholder="••••••••" required>
                                    <button class="btn btn-eye" type="button" onclick="togglePassword()">
                                        <i class="fa-regular fa-eye" id="eyeIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-5">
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

                            <div class="d-flex justify-content-center align-items-center">
                                <a href="<?= site_url('usuarios') ?>" class="btn btn-cancel">Cancelar</a>
                                <button type="submit" class="btn btn-save">
                                    <i class="fa-solid fa-check me-2"></i> Guardar Usuario
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('txtPassword');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>

</body>
</html>