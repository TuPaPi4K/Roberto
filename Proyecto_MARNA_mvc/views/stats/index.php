<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estadísticas</title>
    <!-- Incluir CSS principal si existe (ajusta la ruta según tu estructura) -->
    <link rel="stylesheet" href="styles.css"> 
    <style>
        .stats-container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        .stats-header {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 40px;
        }
        @media (min-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
        .table-container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            color: #333;
        }
        .chart-container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>

<div class="stats-container">
    <a href="index.php" class="back-link">← Volver al Inicio</a>
    
    <h1 class="stats-header">Panel de Estadísticas</h1>

    <div class="stats-grid">
        <!-- Tabla de Datos -->
        <div class="table-container">
            <h2>Resumen Semestral</h2>
            <table>
                <thead>
                    <tr>
                        <th>Mes</th>
                        <th>Ventas ($)</th>
                        <th>Visitas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($statsData as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['mes']); ?></td>
                        <td><?php echo number_format($row['ventas']); ?></td>
                        <td><?php echo number_format($row['visitas']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Gráfica -->
        <div class="chart-container">
            <h2>Tendencia de Ventas</h2>
            <canvas id="salesChart"></canvas>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Preparar datos para JS
    const labels = <?php echo json_encode(array_column($statsData, 'mes')); ?>;
    const salesData = <?php echo json_encode(array_column($statsData, 'ventas')); ?>;
    const visitsData = <?php echo json_encode(array_column($statsData, 'visitas')); ?>;

    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'bar', // Tipo de gráfica: bar, line, pie, etc.
        data: {
            labels: labels,
            datasets: [{
                label: 'Ventas ($)',
                data: salesData,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            },
            {
                label: 'Visitas',
                data: visitsData,
                backgroundColor: 'rgba(255, 99, 132, 0.6)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 1,
                type: 'line', // Mezclar tipos de gráfica
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    position: 'left',
                },
                y1: {
                    beginAtZero: true,
                    position: 'right',
                    grid: {
                        drawOnChartArea: false // Evitar líneas de grid duplicadas
                    }
                }
            }
        }
    });
</script>

</body>
</html>
