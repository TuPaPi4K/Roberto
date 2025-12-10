<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marna</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@n8n/chat/dist/style.css" />
    <link rel="stylesheet" href="styles.css">
    <script src="script.js"></script>
</head>

<body <?php echo $isAdmin ? 'data-admin="true"' : ''; ?>>
    <header class="header">
        <nav class="nav">
            <a href="index.php?controller=home&action=index" class="logo-link">
                <img src="imagenes/logo marna.png" alt="Logo Marna" class="logo-img">
            </a>

            <button class="nav-toggle" id="navToggle" aria-label="Abrir menú">
                <svg class="nav-toggle-icon" viewBox="0 0 24 24" width="24" height="24">
                    <path fill="currentColor" d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z" />
                </svg>
            </button>

            <ul class="nav-list" id="navList">
                <li><a href="#inicio" class="nav-link active">Inicio</a></li>
                <li><a href="#servicios" class="nav-link">Servicios</a></li>
                <li><a href="#funcionamiento" class="nav-link">Funcionamiento</a></li>
                <li><a href="#equipo" class="nav-link">Equipo</a></li>
                <li><a href="#empresa" class="nav-link">Empresa</a></li>
            </ul>
            
            <nav class="auth-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span style="margin-right: 1rem; font-weight: bold;">Hola, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="index.php?controller=admin&action=dashboard" class="auth-button" style="background-color: var(--primary-color); color: white; text-decoration: none;">Panel Admin</a>
                    <?php endif; ?>
                    
                    <a href="index.php?controller=auth&action=logout" class="auth-button">Cerrar Sesión</a>
                <?php else: ?>
                    <button id="btnOpenLogin" class="auth-button">Iniciar sesión</button>
                    <button id="btnOpenRegister" class="auth-button">Registrarse</button>
                <?php endif; ?>
            </nav>
        </nav>
    </header>