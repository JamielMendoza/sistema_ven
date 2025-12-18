<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Ventas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ===== WRAPPER ===== */
        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        /* ===== SIDEBAR ===== */
        #sidebar {
            min-width: 260px;
            max-width: 260px;
            background: linear-gradient(180deg, #004e92 0%, #000428 100%);
            color: #fff;
            min-height: 100vh;
            position: relative;
            transition: all 0.3s;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background: rgba(0,0,0,0.2);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        #sidebar ul.components {
            padding: 20px 0;
        }

        #sidebar ul li a {
            padding: 15px 25px;
            display: block;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        #sidebar ul li a:hover,
        #sidebar ul li a.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
            border-left: 4px solid #38ef7d;
        }

        #sidebar ul li a i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }

        /* ===== LOGOUT ===== */
        .logout-container {
            position: absolute;
            bottom: 20px;
            width: 100%;
            padding: 0 20px;
        }

        .btn-logout-sidebar {
            width: 100%;
            background: rgba(255,100,100,0.15);
            color: #ffcccc;
            border: 1px solid rgba(255,100,100,0.3);
            padding: 10px;
            border-radius: 8px;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-logout-sidebar:hover {
            background: #ef4444;
            color: #fff;
        }

        /* ===== CONTENT ===== */
        #content {
            width: 100%;
            min-height: 100vh;
        }

        /* ===== TOPBAR ===== */
        .navbar-top {
            height: 70px;
            background: linear-gradient(90deg, #004e92 0%, #000428 100%);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            padding: 0 25px;
        }

        /* ===== MOBILE ===== */
        @media (max-width: 768px) {
            #sidebar { margin-left: -260px; }
            #sidebar.active { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="wrapper">

    <nav id="sidebar">
        <div class="sidebar-header d-flex align-items-center">
            <i class="fa-solid fa-store fa-2x me-2"></i>
            <h4 class="fw-bold m-0">Mi Sistema</h4>
        </div>

        <?php 
            $uri = service('uri'); 
            $seg = $uri->getSegment(1); 
        ?>

        <ul class="list-unstyled components">
            <li>
                <a href="<?= site_url('dashboard') ?>" class="<?= ($seg=='dashboard')?'active':'' ?>">
                    <i class="fa-solid fa-house"></i> Inicio
                </a>
            </li>
            <li>
                <a href="<?= site_url('usuarios') ?>" class="<?= ($seg=='usuarios')?'active':'' ?>">
                    <i class="fa-solid fa-users"></i> Usuarios
                </a>
            </li>
            <li>
                <a href="<?= site_url('clientes') ?>" class="<?= ($seg=='clientes')?'active':'' ?>">
                    <i class="fa-solid fa-address-book"></i> Clientes
                </a>
            </li>
            <li>
                <a href="<?= site_url('productos') ?>" class="<?= ($seg=='productos')?'active':'' ?>">
                    <i class="fa-solid fa-box-open"></i> Productos
                </a>
            </li>
            <li>
                <a href="<?= site_url('ventas/listado') ?>" class="<?= ($seg=='ventas')?'active':'' ?>">
                    <i class="fa-solid fa-cart-shopping"></i> Ventas
                </a>
            </li>
            <li>
                <a href="<?= site_url('reportes') ?>" class="<?= ($seg=='reportes')?'active':'' ?>">
                    <i class="fa-solid fa-chart-pie"></i> Reportes
                </a>
            </li>
        </ul>

        <div class="logout-container">
            <a href="<?= site_url('logout') ?>" class="btn-logout-sidebar">
                <i class="fa-solid fa-power-off me-2"></i> Cerrar Sesión
            </a>
        </div>
    </nav>

    <div id="content">

        <nav class="navbar navbar-dark navbar-top">
            <button id="sidebarCollapse" class="btn btn-outline-light d-lg-none">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="ms-auto d-flex align-items-center text-white">
                <div class="text-end me-3 d-none d-md-block">
                    <small>Hola,</small><br>
                    <strong><?= session()->get('nombre') ?? 'Usuario' ?></strong>
                </div>
                <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:42px;height:42px;">
                    <i class="fa-solid fa-user"></i>
                </div>
            </div>
        </nav>

        <div class="p-4">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-exclamation-triangle me-2"></i> <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('contenido') ?>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#sidebarCollapse').on('click', function () {
            $('#sidebar').toggleClass('active');
        });
    });
</script>

<?= $this->renderSection('scripts') ?>

</body>
</html>