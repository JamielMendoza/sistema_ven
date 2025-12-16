<?= $this->extend('layout/main') ?>

<?= $this->section('contenido') ?>

<style>
    /* Tarjetas de Estadísticas */
    .card-stat {
        border: none;
        border-radius: 15px;
        background: white;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
        height: 100%;
        display: flex;
        align-items: center;
    }
    .card-stat:hover { transform: translateY(-5px); }

    .icon-box {
        width: 60px; height: 60px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 24px; color: white;
        margin-right: 20px; flex-shrink: 0;
    }

    /* Degradados Premium */
    .bg-gradient-blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .bg-gradient-green { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
    .bg-gradient-orange { background: linear-gradient(135deg, #fc4a1a 0%, #f7b733 100%); }

    .stat-title { color: #888; font-size: 0.9rem; font-weight: 500; margin-bottom: 5px; }
    .stat-value { color: #333; font-size: 1.8rem; font-weight: 600; line-height: 1.2; }

    /* Contenedor del Gráfico */
    .card-chart {
        border: none; border-radius: 20px;
        background: white;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        padding: 25px;
    }
</style>

<div class="d-flex justify-content-between align-items-end mb-4">
    <div>
        <h2 class="fw-bold text-dark m-0">¡Hola, <?= esc($nombre) ?>! 👋</h2>
        <p class="text-muted m-0">Resumen general de tu sistema.</p>
    </div>
    <div class="text-end d-none d-md-block">
        <span class="badge bg-white text-dark border p-2 rounded-pill shadow-sm">
            <i class="fa-regular fa-calendar me-2"></i> <?= date('d F, Y') ?>
        </span>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card-stat">
            <div class="icon-box bg-gradient-blue shadow-sm">
                <i class="fa-solid fa-dollar-sign"></i>
            </div>
            <div>
                <div class="stat-title">Ventas Totales</div>
                <div class="stat-value"><?= $totalVentas ?></div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-stat">
            <div class="icon-box bg-gradient-green shadow-sm">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <div class="stat-title">Clientes Activos</div>
                <div class="stat-value"><?= $totalClientes ?></div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-stat">
            <div class="icon-box bg-gradient-orange shadow-sm">
                <i class="fa-solid fa-box-open"></i>
            </div>
            <div>
                <div class="stat-title">Productos Disponibles</div>
                <div class="stat-value"><?= $totalProductos ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card-chart">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0"><i class="fa-solid fa-chart-line me-2 text-primary"></i>Tendencia de Ventas</h5>
            </div>
            
            <div style="height: 350px; width: 100%;">
                <canvas id="graficoDashboard"></canvas>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('graficoDashboard').getContext('2d');
    
    // Degradado suave para el gráfico
    let gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(102, 126, 234, 0.4)');
    gradient.addColorStop(1, 'rgba(102, 126, 234, 0.0)');

    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'], // Puedes hacer esto dinámico luego
            datasets: [{
                label: 'Ventas Mensuales',
                data: [12, 19, 3, 5, 2, 3], // Aquí irán tus datos reales luego
                borderColor: '#667eea',
                backgroundColor: gradient,
                borderWidth: 3,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#667eea',
                pointRadius: 5,
                pointHoverRadius: 7,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    padding: 10,
                    cornerRadius: 8,
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [5, 5], color: '#eee' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>
<?= $this->endSection() ?>