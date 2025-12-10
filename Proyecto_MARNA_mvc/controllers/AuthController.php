<?php
require_once 'models/User.php';

class AuthController {
    
    // Procesa Login y Registro (Recibe peticiones AJAX)
    public function api() {
        header('Content-Type: application/json');
        
        $action = $_POST['action'] ?? '';
        $userModel = new User();

        if ($action === 'login') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            echo json_encode($userModel->login($email, $password));
            exit;
        }

        if ($action === 'register') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            echo json_encode($userModel->register($name, $email, $password));
            exit;
        }
    }

    // Cierra sesión
    public function logout() {
        session_destroy();
        header("Location: index.php"); // Redirige al home
        exit;
    }
}