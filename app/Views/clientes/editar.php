<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>
    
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
            background: white;
            padding: 2rem 2rem 1rem;
            text-align: center;
        }

        .form-label {
            font-weight: 500;
            color: #555;
            margin-bottom: 0.5rem;
        }

        /* Inputs Modernos (Tema Azul) */
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #eee;
            background-color: #f9f9f9;
            transition: all 0.3s;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: #4facfe; /* Azul brillante al enfocar */
            box-shadow: 0 0 0 4px rgba(79, 172, 254, 0.1);
        }

        .input-group-text {
            border: 1px solid #eee;
            background-color: #f9f9f9;
            border-radius: 10px 0 0 10px;
            border-right: none;
            color: #4facfe; /* Icono Azul */
        }
        
        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }

        /* Botón Actualizar (Degradado Azul) */
        .btn-update {
            background: linear-gradient(to right, #4facfe 0%, #00f2fe 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(0, 242, 254, 0.4);
            transition: transform 0.2s;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            color: white;
        }

        .btn-cancel {
            background: transparent;
            border: 2px solid #eee;
            color: #777;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 500;
            margin-right: 10px;
            transition: all 0.3s;
        }
        
        .btn-cancel:hover {
            background: #eee;
            color: #333;
        }
    </style>
</head>
<body>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <div class="card card-form">
                    
                    <div class="card-header-custom">
                        <div class="mb-3">
                            <span class="fa-stack fa-2x" style="font-size: 1.5rem;">
                                <i class="fa-solid fa-circle fa-stack-2x text-primary opacity-25"></i>
                                <i class="fa-solid fa-user-pen fa-stack-1x text-primary"></i>
                            </span>
                        </div>
                        <h4 class="fw-bold text-dark">Editar Cliente</h4>
                        <p class="text-muted small">Modifica los datos del cliente seleccionado</p>
                    </div>

                    <div class="card-body p-4 pt-0">
                        <form method="post" action="<?= site_url('clientes/actualizar/'.$cliente['id']) ?>">
                            
                            <div class="mb-4">
                                <label class="form-label">Nombre Completo</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                                    <input type="text" name="nombre" class="form-control" 
                                           value="<?= $cliente['nombre'] ?>" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Correo Electrónico</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                                    <input type="email" name="correo" class="form-control" 
                                           value="<?= $cliente['correo'] ?>" required>
                                </div>
                            </div>

                            <div class="mb-5">
                                <label class="form-label">Teléfono / Celular</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                                    <input type="text" name="telefono" class="form-control" 
                                           value="<?= $cliente['telefono'] ?>" required>
                                </div>
                            </div>

                            <div class="d-flex justify-content-center align-items-center">
                                <a href="<?= site_url('clientes') ?>" class="btn btn-cancel">
                                    Cancelar
                                </a>
                                
                                <button type="submit" class="btn btn-update">
                                    <i class="fa-solid fa-rotate me-2"></i> Actualizar
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>