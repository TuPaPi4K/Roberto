<?php
// controllers/AdminController.php

class AdminController {

    public function __construct() {
        // Seguridad: Si no está logueado o no es admin, redirigir
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php");
            exit;
        }
    }

    public function dashboard() {
        // Cargar el modelo de estadísticas
        require_once 'models/Stats.php';
        $statsModel = new Stats();
        
        // Obtener estadísticas desde el modelo
        $visitsToday = $statsModel->getVisitsToday();
        $totalUsers = $statsModel->getTotalUsers();
        $activeServices = $statsModel->getActiveServices();
        $chartData = $statsModel->getVisitsChart(7);

        // Preparar datos para el gráfico (transformación para la vista)
        $labels = []; 
        $data = [];
        foreach ($chartData as $row) {
            $labels[] = date('d/m', strtotime($row['visit_date']));
            $data[] = $row['count'];
        }

        // Cargar la vista
        require_once 'views/admin/dashboard.php';
    }

    // ... (después de la función dashboard) ...

    public function users() {
        require_once 'models/User.php';
        $userModel = new User();

        // Si se envió un formulario para cambiar rol/estado
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['user_id'];
            
            if (isset($_POST['toggle_role'])) {
                $userModel->toggleRole($id, $_POST['current_role']);
            }
            if (isset($_POST['toggle_active'])) {
                $userModel->toggleActive($id, $_POST['current_status']);
            }
            
            // Recargar para ver cambios
            header("Location: index.php?controller=admin&action=users");
            exit;
        }

        // Obtener lista y cargar vista
        $users = $userModel->getAll();
        require_once 'views/admin/users.php';
    }

    public function messages() {
        require_once 'models/Message.php';
        $messageModel = new Message();

        // Procesar acciones POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['mark_read']) && isset($_POST['message_id'])) {
                $messageModel->markAsRead($_POST['message_id']);
                header("Location: index.php?controller=admin&action=messages");
                exit;
            } elseif (isset($_POST['delete_message']) && isset($_POST['message_id'])) {
                $messageModel->delete($_POST['message_id']);
                header("Location: index.php?controller=admin&action=messages");
                exit;
            }
        }

        // Obtener todos los mensajes y contar no leídos
        $messages = $messageModel->getAll();
        $unreadCount = $messageModel->countUnread();

        require_once 'views/admin/messages.php';
    }

    public function reports() {
        // En el futuro aquí podrías cargar modelos de reportes
        require_once 'views/admin/reports.php';
    }
}
?>