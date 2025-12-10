<aside class="sidebar">
    <h2>Panel Admin</h2>
    <nav>
        <a href="index.php?controller=admin&action=dashboard" class="nav-link <?php echo (!isset($_GET['action']) || $_GET['action'] === 'dashboard') ? 'active' : ''; ?>">Resumen</a>
        <a href="index.php?controller=admin&action=users" class="nav-link <?php echo (isset($_GET['action']) && $_GET['action'] === 'users') ? 'active' : ''; ?>">Usuarios</a>
        <a href="index.php?controller=admin&action=messages" class="nav-link <?php echo (isset($_GET['action']) && $_GET['action'] === 'messages') ? 'active' : ''; ?>">Mensajes</a>
        <a href="index.php?controller=admin&action=reports" class="nav-link <?php echo (isset($_GET['action']) && $_GET['action'] === 'reports') ? 'active' : ''; ?>">Reportes</a>
        
        <div style="margin-top: auto;">
            <a href="index.php" class="nav-link">← Volver al Sitio</a>
            <a href="index.php?controller=auth&action=logout" class="nav-link" style="color: #fca5a5;">Cerrar Sesión</a>
        </div>
    </nav>
</aside>
