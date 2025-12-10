<?php
// index.php - EL ENRUTADOR PRINCIPAL
session_start();

// Cargar configuración de base de datos
require_once 'config/db.php';

// Definir controlador y acción por defecto
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Formatear nombre (ej: home -> HomeController)
$controllerName = ucfirst($controller) . 'Controller';
$controllerFile = 'controllers/' . $controllerName . '.php';

// Verificar si existe el controlador
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    if (class_exists($controllerName)) {
        $controllerInstance = new $controllerName();
        
        if (method_exists($controllerInstance, $action)) {
            // Llamar a la acción
            $controllerInstance->$action();
        } else {
            echo "Error 404: La acción '$action' no existe.";
        }
    } else {
        echo "Error 500: La clase '$controllerName' no se encuentra.";
    }
} else {
    // Si no encuentra el controlador, redirigir a Home o mostrar error
    header("Location: index.php?controller=home&action=index");
    exit;
}
?>