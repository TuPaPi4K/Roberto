<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - MARNA</title>
    <link rel="stylesheet" href="styles.css"> <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Estilos específicos del dashboard */
        .dashboard-container { display: flex; min-height: 100vh; background-color: #f1f5f9; }
        .sidebar { width: 250px; background-color: #1e293b; color: white; padding: 2rem 1rem; display: flex; flex-direction: column; }
        .sidebar h2 { margin-bottom: 2rem; color: var(--secondary-color); font-size: 1.5rem; }
        .nav-link { display: block; padding: 0.75rem 1rem; color: #cbd5e1; text-decoration: none; margin-bottom: 0.5rem; border-radius: 4px; transition: background 0.3s; }
        .nav-link:hover, .nav-link.active { background-color: #334155; color: white; }
        .main-content { flex: 1; padding: 2rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .stat-card h3 { color: #64748b; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem; }
        .stat-card .value { font-size: 2rem; font-weight: bold; color: #0f172a; }
    </style>
</head>
<body>
    <main class="dashboard-container">
        <?php require 'views/admin/sidebar.php'; ?>
        
        <section class="main-content">
            <h1 style="margin-bottom: 1.5rem; color: #0f172a;">Dashboard</h1>
            
            <div class="stats-grid">
                <article class="stat-card">
                    <h3>Visitas Hoy</h3>
                    <p class="value"><?php echo $visitsToday; ?></p>
                </article>
                <article class="stat-card">
                    <h3>Usuarios Totales</h3>
                    <p class="value"><?php echo $totalUsers; ?></p>
                </article>
                <article class="stat-card">
                    <h3>Servicios Activos</h3>
                    <p class="value"><?php echo $activeServices; ?></p>
                </article>
            </div>

            <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                <h3 style="margin-bottom: 1rem; color: #0f172a;">Tráfico (Últimos 7 días)</h3>
                <canvas id="visitsChart" style="max-height: 400px;"></canvas>
            </div>
        </section>
    </main>

    <script>
        // Datos inyectados desde PHP
        const ctx = document.getElementById('visitsChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    label: 'Visitas',
                    data: <?php echo json_encode($data); ?>,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });
    </script>
</body>
</html>