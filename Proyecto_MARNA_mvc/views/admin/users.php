<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios - Admin</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Estilos del dashboard */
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
        
        /* Tabla de usuarios */
        .admin-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .admin-table th, .admin-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        .admin-table th { background-color: #f8fafc; font-weight: 600; color: #475569; }
        
        .badge { padding: 0.25rem 0.75rem; border-radius: 99px; font-size: 0.85rem; font-weight: 600; }
        .badge-admin { background: #dbeafe; color: #1e40af; }
        .badge-user { background: #f1f5f9; color: #475569; }
        .badge-active { background: #dcfce7; color: #166534; }
        .badge-inactive { background: #fee2e2; color: #991b1b; }
        
        .btn-mini { padding: 0.4rem 0.8rem; border: none; border-radius: 4px; cursor: pointer; font-size: 0.85rem; margin-right: 5px; transition: opacity 0.2s; }
        .btn-mini:hover { opacity: 0.8; }
        .btn-blue { background: #2563eb; color: white; }
        .btn-gray { background: #64748b; color: white; }
    </style>
</head>
<body>
    <main class="dashboard-container">
        <?php require 'views/admin/sidebar.php'; ?>
        
        <section class="main-content">
            <h1 style="margin-bottom: 1.5rem; color: #0f172a;">Gestión de Usuarios</h1>
            
            <div class="stats-grid">
                <article class="stat-card">
                    <h3>Total Usuarios</h3>
                    <p class="value"><?php echo count($users); ?></p>
                </article>
                <article class="stat-card">
                    <h3>Usuarios Activos</h3>
                    <p class="value"><?php echo count(array_filter($users, fn($u) => $u['is_active'])); ?></p>
                </article>
                <article class="stat-card">
                    <h3>Administradores</h3>
                    <p class="value"><?php echo count(array_filter($users, fn($u) => $u['role'] === 'admin')); ?></p>
                </article>
            </div>
            
            <table class="admin-table" style="margin-top: 2rem;">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <span class="badge <?php echo $user['role'] === 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                                <?php echo strtoupper($user['role']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge <?php echo $user['is_active'] ? 'badge-active' : 'badge-inactive'; ?>">
                                <?php echo $user['is_active'] ? 'Activo' : 'Inactivo'; ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <input type="hidden" name="current_role" value="<?php echo $user['role']; ?>">
                                <input type="hidden" name="toggle_role" value="1">
                                <button class="btn-mini btn-blue" title="Cambiar Rol">
                                    Rol
                                </button>
                            </form>

                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <input type="hidden" name="current_status" value="<?php echo $user['is_active']; ?>">
                                <input type="hidden" name="toggle_active" value="1">
                                <button class="btn-mini btn-gray">
                                    <?php echo $user['is_active'] ? 'Desactivar' : 'Activar'; ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>