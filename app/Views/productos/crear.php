<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Producto</title>
    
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

        /* Inputs estilizados */
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #eee;
            background-color: #f9f9f9;
            transition: all 0.3s;
        }
        
        .form-control:focus {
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
        
        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }

        /* Zona de carga de imagen */
        .image-preview-container {
            width: 100%;
            height: 200px;
            border: 2px dashed #ddd;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #fcfcfc;
            overflow: hidden;
            position: relative;
            cursor: pointer;
            transition: all 0.3s;
        }

        .image-preview-container:hover {
            border-color: #11998e;
            background-color: #f0fdfa;
        }

        .preview-text {
            text-align: center;
            color: #aaa;
        }

        #imgPreview {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Asegura que la imagen llene el cuadro sin deformarse */
            display: none; /* Oculto al inicio */
        }

        /* Botón Guardar */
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

        .btn-save:hover { transform: translateY(-2px); color: white;}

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
                                <i class="fa-solid fa-circle fa-stack-2x text-success opacity-25"></i>
                                <i class="fa-solid fa-box-open fa-stack-1x text-success"></i>
                            </span>
                        </div>
                        <h4 class="fw-bold text-dark">Registrar Producto</h4>
                        <p class="text-muted small">Ingresa los detalles del nuevo inventario</p>
                    </div>

                    <div class="card-body p-4 pt-0">
                        <form method="post" enctype="multipart/form-data" action="<?= site_url('productos/guardar') ?>">
                            
                            <div class="mb-4">
                                <label class="form-label">Nombre del Producto</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-tag"></i></span>
                                    <input type="text" name="nombre" class="form-control" placeholder="Ej: Laptop HP Gamer" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Precio de Venta</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-solid fa-dollar-sign"></i></span>
                                        <input type="number" step="0.01" name="precio" class="form-control" placeholder="0.00" required>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Stock Inicial</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-solid fa-layer-group"></i></span>
                                        <input type="number" name="stock" class="form-control" placeholder="0" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Imagen del Producto</label>
                                
                                <input type="file" name="imagen" id="imagenInput" class="form-control mb-2" accept="image/*" onchange="previewImage(event)">
                                
                                <div class="image-preview-container mt-2" onclick="document.getElementById('imagenInput').click()">
                                    <div class="preview-text" id="previewText">
                                        <i class="fa-regular fa-image fa-2x mb-2"></i><br>
                                        <span>Sin imagen seleccionada</span>
                                    </div>
                                    <img id="imgPreview" src="#" alt="Previsualización">
                                </div>
                                <div class="form-text text-center small mt-1">Formatos: JPG, PNG, GIF. Máx 2MB.</div>
                            </div>

                            <div class="d-flex justify-content-center align-items-center mt-4">
                                <a href="<?= site_url('productos') ?>" class="btn btn-cancel">Cancelar</a>
                                <button type="submit" class="btn btn-save">
                                    <i class="fa-solid fa-check me-2"></i> Guardar Producto
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('imgPreview');
            const previewText = document.getElementById('previewText');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block'; // Mostrar imagen
                    previewText.style.display = 'none'; // Ocultar texto
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
                previewText.style.display = 'block';
            }
        }
    </script>

</body>
</html>