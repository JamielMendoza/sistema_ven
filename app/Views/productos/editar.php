<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    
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

        /* Inputs (Tema Azul) */
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #eee;
            background-color: #f9f9f9;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            background-color: #fff;
            border-color: #4facfe; /* Azul brillante */
            box-shadow: 0 0 0 4px rgba(79, 172, 254, 0.1);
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
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-cancel:hover { background: #eee; color: #333; }

    </style>
</head>
<body>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="card card-form">
                    
                    <div class="card-header-custom">
                        <div class="mb-3">
                            <span class="fa-stack fa-2x" style="font-size: 1.5rem;">
                                <i class="fa-solid fa-circle fa-stack-2x text-primary opacity-25"></i>
                                <i class="fa-solid fa-box-open fa-stack-1x text-primary"></i>
                                <i class="fa-solid fa-pencil position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary" 
                                   style="font-size: 0.8rem; border: 2px solid white;"></i>
                            </span>
                        </div>
                        <h4 class="fw-bold text-dark">Editar Producto</h4>
                        <p class="text-muted small">Modifica la información del inventario</p>
                    </div>

                    <div class="card-body p-4 pt-0">
                        <form method="post" action="<?= site_url('productos/actualizar/'.$producto['id']) ?>">
                            
                            <div class="mb-4">
                                <label class="form-label">Nombre del Producto</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-tag"></i></span>
                                    <input type="text" name="nombre" class="form-control" 
                                           value="<?= $producto['nombre'] ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Precio de Venta</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-solid fa-dollar-sign"></i></span>
                                        <input type="number" step="0.01" name="precio" class="form-control" 
                                               value="<?= $producto['precio'] ?>" required>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Stock Actual</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-solid fa-layer-group"></i></span>
                                        <input type="number" name="stock" class="form-control" 
                                               value="<?= $producto['stock'] ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-center align-items-center mt-3">
                                <a href="<?= site_url('productos') ?>" class="btn btn-cancel">Cancelar</a>
                                
                                <button type="submit" class="btn btn-update">
                                    <i class="fa-solid fa-rotate me-2"></i> Actualizar Producto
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