<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes - Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="styles.css">
    <style>
        .dashboard-container { display: flex; min-height: 100vh; background-color: #f1f5f9; }
        .main-content { flex: 1; padding: 2rem; }
        
        /* Estilos específicos de reportes */
        .reports-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 2rem; }
        .report-card { background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); transition: transform 0.2s; }
        .report-card:hover { transform: translateY(-2px); }
        .report-card h3 { color: var(--primary-color); margin-bottom: 1rem; border-bottom: 2px solid #f1f5f9; padding-bottom: 0.5rem; }
        .report-desc { color: #64748b; margin-bottom: 1.5rem; font-size: 0.9rem; line-height: 1.5; }
        
        .btn-report { display: inline-block; padding: 0.5rem 1rem; background-color: #f8fafc; color: #475569; text-decoration: none; border-radius: 4px; border: 1px solid #e2e8f0; transition: all 0.2s; font-size: 0.9rem; }
        .btn-report:hover { background-color: var(--primary-color); color: white; border-color: var(--primary-color); }
        
        .placeholder-message {
            background-color: #f0f9ff;
            border-left: 4px solid #0ea5e9;
            padding: 1rem;
            margin-bottom: 2rem;
            color: #0c4a6e;
            border-radius: 4px;
        }
    </style>
    <!-- Incluir estilos del sidebar si no están en styles.css -->
    <style>
        .sidebar { width: 250px; background-color: #1e293b; color: white; padding: 2rem 1rem; display: flex; flex-direction: column; }
        .sidebar h2 { margin-bottom: 2rem; color: var(--secondary-color); font-size: 1.5rem; }
        .nav-link { display: block; padding: 0.75rem 1rem; color: #cbd5e1; text-decoration: none; margin-bottom: 0.5rem; border-radius: 4px; transition: background 0.3s; }
        .nav-link:hover, .nav-link.active { background-color: #334155; color: white; }
    </style>
</head>
<body>
    <main class="dashboard-container">
        <?php require 'views/admin/sidebar.php'; ?>
        
        <section class="main-content">
            <h1 style="color: #0f172a; margin-bottom: 0.5rem;">Reportes y Estadísticas</h1>
            <p style="color: #64748b;">Genera y descarga reportes detallados del sistema.</p>
            
            <!-- Se eliminaron los reportes de usuarios, tráfico y servicios a petición -->

            <div style="margin-top: 3rem;">
                <h2 style="color: #0f172a; margin-bottom: 1.5rem;">Estadísticas: Falta de Automatización</h2>
                
                <style>
                    .admin-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
                    .admin-table th, .admin-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
                    .admin-table th { background-color: #f8fafc; font-weight: 600; color: #475569; }
                    .text-center { text-align: center !important; }
                    .font-bold { font-weight: bold; }
                    .bg-gray-50 { background-color: #f9fafb; }
                </style>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>CATEGORIA</th>
                            <th class="text-center">VALOR ASIGNADO</th>
                            <th class="text-center">FRECUENCIA</th>
                            <th class="text-center">FRECUENCIA RELATIVA</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Opina que la Falta de Automatización es el Principal Limitante (SI)</td>
                            <td class="text-center">1</td>
                            <td class="text-center">14</td>
                            <td class="text-center">70%</td>
                        </tr>
                        <tr>
                            <td>Opina que la Falta de Automatización es el Principal Limitante (NO)</td>
                            <td class="text-center">2</td>
                            <td class="text-center">3</td>
                            <td class="text-center">15%</td>
                        </tr>
                        <tr>
                            <td>Opina que la Falta de Automatización es el principal Limitante (Tal vez)</td>
                            <td class="text-center">3</td>
                            <td class="text-center">3</td>
                            <td class="text-center">15%</td>
                        </tr>
                        <tr class="bg-gray-50 font-bold">
                            <td>Frecuencia Acumulada</td>
                            <td></td>
                            <td class="text-center">20</td>
                            <td class="text-center">100%</td>
                        </tr>
                        <tr>
                            <td colspan="4" style="color: #64748b; font-size: 0.9rem; font-style: italic; border-bottom: none;">
                                Le asignamos un valor a los datos para calcular la media, mediana y moda.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 3rem; background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                <h3 style="color: #0f172a; margin-bottom: 1rem; text-align: center;">RESPUESTA DE LOS ENCUESTADOS</h3>
                <p style="text-align: center; color: #475569; margin-bottom: 0.5rem; font-weight: 500;">
                    Variable de Estudio: ¿La falta de automatización limita más los proyectos de IA que la falta de ideas?
                </p>
                <p style="text-align: center; color: #64748b; margin-bottom: 2rem; font-size: 0.95rem;">
                    La muestra del estudio está compuesta por 20 personas, la cual está compuesta por clientes y colaboradores del Grupo Corporativo MARNA
                </p>
                <div style="height: 400px; position: relative;">
                    <canvas id="automationChart"></canvas>
                </div>

                <div style="margin-top: 2rem; padding: 1.5rem; background-color: #f8fafc; border-radius: 6px; border-left: 4px solid #2563eb;">
                    <h4 style="color: #1e293b; margin-bottom: 1rem; font-size: 1.1rem;">Cálculo de Medidas de Tendencia Central</h4>
                    
                    <div style="margin-bottom: 0.5rem; color: #334155;">
                        <strong>Calculo:</strong> La categoría con la mayor frecuencia absoluta es 14.
                    </div>
                    
                    <div style="margin-bottom: 0.5rem; color: #334155;">
                        <strong>Resultado:</strong> La Moda es la categoría "SI (Falta de Automatización es el principal limitante)".
                    </div>
                    
                    <div style="margin-bottom: 0.5rem; color: #334155;">
                        <strong>Media (Promedio):</strong> La media o promedio de la tabla se usó con la formula x=suma todos los lados/ ni total de datos el cual dio como resultado 1,45.
                    </div>
                    
                    <div style="color: #334155;">
                        <strong>Mediana:</strong> La mediana es el valor que se encuentra en el centro de los datos ordenados, el número total se encuentra entre el valor de la posición N/2+1 que sería la posición 11. La posición 11 cae dentro de la primera categoría (frecuencia acumulada 14), por lo tanto su valor asignado es 1.
                    </div>
                </div>
            </div>
            
            <script>
                const ctx = document.getElementById('automationChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    indexAxis: 'y', // Hace que sea horizontal
                    data: {
                        labels: ['SI', 'NO', 'TAL VEZ'],
                        datasets: [{
                            label: 'Respuestas',
                            data: [14, 3, 3],
                            backgroundColor: [
                                '#3b82f6', // Azul para SI
                                '#f97316', // Naranja para NO
                                '#9ca3af'  // Gris para TAL VEZ
                            ],
                            borderColor: [
                                '#2563eb',
                                '#ea580c',
                                '#6b7280'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.raw + ' encuestados';
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                max: 16,
                                title: {
                                    display: true,
                                    text: 'Categoría de Respuesta',
                                    font: {
                                        weight: 'bold'
                                    }
                                }
                            },
                            y: {
                                title: {
                                    display: true,
                                    text:  'Frecuencia (Cantidad de Respuestas)',
                                    font: {
                                        weight: 'bold'
                                    }
                                }
                            }
                        }
                    }
                });
            </script>


        </section>
    </main>
</body>
</html>
