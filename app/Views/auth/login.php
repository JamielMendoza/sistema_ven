<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            /* Fondo degradado moderno */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh; /* Ocupa toda la altura de la pantalla */
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-login {
            border: none;
            border-radius: 20px; /* Bordes muy redondeados */
            box-shadow: 0 10px 25px rgba(0,0,0,0.2); /* Sombra flotante */
            width: 100%;
            max-width: 400px; /* Ancho máximo elegante */
            padding: 2rem;
            background: rgba(255, 255, 255, 0.95); /* Blanco casi opaco */
        }

        .login-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .login-subtitle {
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #ddd;
            background-color: #f8f9fa;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #764ba2; /* Color morado al escribir */
            background-color: #fff;
        }

        .input-group-text {
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
            background-color: #f8f9fa;
            border: 1px solid #ddd;
            border-right: none;
            color: #888;
        }

        .btn-login {
            background: linear-gradient(to right, #667eea, #764ba2);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px); /* Efecto de elevación */
            box-shadow: 0 5px 15px rgba(118, 75, 162, 0.4);
        }
        
        /* Icono de avatar arriba */
        .avatar-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(to right, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: white;
            margin: -60px auto 20px auto; /* Flota un poco hacia arriba */
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <div class="card card-login">
        
        <div class="avatar-icon">
            <i class="fa-solid fa-user"></i>
        </div>

        <div class="text-center">
            <h3 class="login-title">Bienvenido</h3>
            <p class="login-subtitle">Ingresa tus credenciales para acceder</p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                <div class="small">
                    <?php echo session()->getFlashdata('error'); ?>
                </div>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('login') ?>">
            
            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                    <input type="text" name="usuario" class="form-control" placeholder="Usuario" required>
                </div>
            </div>

            <div class="mb-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="clave" class="form-control" placeholder="Contraseña" required>
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-login text-white">
                    INGRESAR
                </button>
            </div>

        </form>

        <div class="text-center mt-3">
            <small class="text-muted">Sistema de Ventas &copy; <?= date('Y') ?></small>
        </div>
    </div>

</body>
</html>