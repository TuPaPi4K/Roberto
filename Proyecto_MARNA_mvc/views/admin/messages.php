<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mensajes - Admin</title>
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
        
        /* Mensajes */
        .message-card {
            background: white;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        .message-card.unread {
            border-left: 4px solid #ef4444;
            background: #fef2f2;
        }
        .message-card.read {
            border-left: 4px solid #10b981;
        }
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #e5e7eb;
        }
        .message-user-info h3 {
            margin: 0;
            font-size: 1.1rem;
            color: #111827;
        }
        .message-user-info p {
            margin: 0.25rem 0;
            color: #6b7280;
            font-size: 0.9rem;
        }
        .message-subject {
            font-weight: 600;
            color: #374151;
        }
        .message-meta {
            text-align: right;
        }
        .message-date {
            font-size: 0.85rem;
            color: #9ca3af;
        }
        .message-badge {
            display: inline-block;
            margin-top: 0.5rem;
            padding: 0.25rem 0.75rem;
            background: #ef4444;
            color: white;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .message-content {
            padding: 1rem;
            background: #f9fafb;
            border-radius: 6px;
            margin-bottom: 1rem;
        }
        .message-content p {
            margin: 0;
            white-space: pre-wrap;
            line-height: 1.6;
            color: #374151;
        }
        .message-actions {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .message-actions button,
        .message-actions a {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-mark-read {
            background: #10b981;
            color: white;
        }
        .btn-mark-read:hover {
            background: #059669;
        }
        .btn-reply {
            background: #3b82f6;
            color: white;
        }
        .btn-reply:hover {
            background: #2563eb;
        }
        .btn-delete {
            background: #ef4444;
            color: white;
        }
        .btn-delete:hover {
            background: #dc2626;
        }
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: #9ca3af;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        .empty-state svg {
            width: 64px;
            height: 64px;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <main class="dashboard-container">
        <?php require 'views/admin/sidebar.php'; ?>
        
        <section class="main-content">
            <h1 style="margin-bottom: 1.5rem; color: #0f172a;">Mensajes de Contacto</h1>
            
            <div class="stats-grid">
                <article class="stat-card">
                    <h3>Total Mensajes</h3>
                    <p class="value"><?php echo count($messages); ?></p>
                </article>
                <article class="stat-card">
                    <h3>No Leídos</h3>
                    <p class="value" style="color: #ef4444;"><?php echo $unreadCount; ?></p>
                </article>
                <article class="stat-card">
                    <h3>Leídos</h3>
                    <p class="value" style="color: #10b981;"><?php echo count($messages) - $unreadCount; ?></p>
                </article>
            </div>

            <?php if (count($messages) > 0): ?>
                <section class="messages-list">
                    <?php foreach ($messages as $msg): ?>
                        <article class="message-card <?php echo $msg['is_read'] ? 'read' : 'unread'; ?>">
                            <header class="message-header">
                                <section class="message-user-info">
                                    <h3><?php echo htmlspecialchars($msg['user_name']); ?></h3>
                                    <p><?php echo htmlspecialchars($msg['user_email']); ?></p>
                                    <?php if (!empty($msg['subject'])): ?>
                                        <p class="message-subject">Asunto: <?php echo htmlspecialchars($msg['subject']); ?></p>
                                    <?php endif; ?>
                                </section>
                                <section class="message-meta">
                                    <p class="message-date">
                                        <?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?>
                                    </p>
                                    <?php if (!$msg['is_read']): ?>
                                        <span class="message-badge">NUEVO</span>
                                    <?php endif; ?>
                                </section>
                            </header>
                            
                            <section class="message-content">
                                <p><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                            </section>
                            
                            <footer class="message-actions">
                                <?php if (!$msg['is_read']): ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                        <button type="submit" name="mark_read" class="btn-mark-read">Marcar como leído</button>
                                    </form>
                                <?php endif; ?>
                                
                                <a href="mailto:<?php echo htmlspecialchars($msg['user_email']); ?>?subject=Re: <?php echo urlencode($msg['subject'] ?? 'Tu mensaje'); ?>" class="btn-reply">
                                    Responder por Email
                                </a>
                                
                                <form method="POST" style="display: inline;" onsubmit="return confirm('¿Estás seguro de eliminar este mensaje?');">
                                    <input type="hidden" name="message_id" value="<?php echo $msg['id']; ?>">
                                    <button type="submit" name="delete_message" class="btn-delete">Eliminar</button>
                                </form>
                            </footer>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php else: ?>
                <section class="empty-state">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <h3>No hay mensajes aún</h3>
                    <p>Los mensajes de contacto aparecerán aquí</p>
                </section>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
