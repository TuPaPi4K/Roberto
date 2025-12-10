<?php
require_once __DIR__ . '/../models/Service.php';
require_once __DIR__ . '/../models/Content.php'; // CAMBIO: Usamos Content.php que es el que creaste

class HomeController {
    public function index() {
        // 1. Instanciar modelos
        $serviceModel = new Service();
        $contentModel = new Content();
        
        // 2. Obtener datos
        $services = $serviceModel->getAllActive();
        
        // CAMBIO: Obtener el resto de datos que necesita la vista (hero, equipo, faqs)
        // Usamos los métodos que tienes en tu archivo Content.php
        $general_content = $contentModel->getGeneralContent();
        $faqs = $contentModel->getFaqs();
        $developers = $contentModel->getTeam(); // En tu captura la función se llamaba getTeam

        // 3. Variables de sesión - IMPORTANTE: Definir antes de cargar vistas
        $isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

        // 4. Cargar la vista
        // Ahora la vista recibirá $services, $general_content, $faqs y $developers
        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/home/index.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }
}