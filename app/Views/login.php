<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            /* Degradado de fondo profesional */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            position: relative;
            overflow: hidden;
        }

        /* Adorno visual superior */
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, #667eea, #764ba2);
        }

        .brand-logo {
            width: 80px;
            height: 80px;
            background: #f0f2f5;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #764ba2;
            font-size: 2rem;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.05);
        }

        .login-title {
            text-align: center;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .login-subtitle {
            text-align: center;
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        /* Inputs estilizados */
        .form-control {
            background-color: #f9f9f9;
            border: 1px solid #eee;
            padding: 12px 15px;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            background-color: white;
            border-color: #764ba2;
            box-shadow: 0 0 0 4px rgba(118, 75, 162, 0.1);
        }

        .input-group-text {
            background-color: #f9f9f9;
            border: 1px solid #eee;
            border-right: none;
            color: #764ba2;
            border-radius: 10px 0 0 10px;
        }
        
        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }

        /* Botón Ingresar */
        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(to right, #667eea, #764ba2);
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.5px;
            margin-top: 1rem;
            box-shadow: 0 5px 15px rgba(118, 75, 162, 0.3);
            transition: transform 0.2s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            color: white;
        }

        /* Alerta de Error */
        .alert-custom {
            border-radius: 10px;
            font-size: 0.9rem;
            border: none;
            background-color: #fee2e2;
            color: #dc2626;
            display: flex;
            align-items: center;
        }

        .footer-text {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.8rem;
            color: #aaa;
        }

    </style>
</head>
<body>

    <div class="login-card">
        
        <div class="brand-logo">
            <i class="fa-solid fa-layer-group"></i>
        </div>

        <h3 class="login-title">Bienvenido</h3>
        <p class="login-subtitle">Ingresa tus credenciales para acceder</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-custom mb-4" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i>
                <div>
                    <?= session()->getFlashdata('error'); ?>
                </div>
            </div>
        <?php endif; ?>

        <form method="post" action="/login">
            
            <div class="mb-3">
                <label class="form-label text-muted small fw-bold">Usuario</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                    <input type="text" name="usuario" class="form-control" placeholder="Ej: admin" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label text-muted small fw-bold">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="clave" id="txtPassword" class="form-control" placeholder="••••••••" required>
                    <button class="btn btn-outline-secondary" type="button" style="border:1px solid #eee; border-left:none; background:#f9f9f9;" onclick="togglePassword()">
                        <i class="fa-regular fa-eye" id="eyeIcon" style="color: #aaa;"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-login">
                INGRESAR <i class="fa-solid fa-arrow-right-to-bracket ms-2"></i>
            </button>

        </form>

        <div class="footer-text">
            &copy; <?= date('Y') ?> Sistema de Ventas v2.0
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