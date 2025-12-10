<?php
// controllers/MessageController.php
require_once 'models/Message.php';

class MessageController {
    private $messageModel;

    public function __construct() {
        $this->messageModel = new Message();
    }

    /**
     * API para enviar mensaje (requiere login)
     */
    public function send() {
        header('Content-Type: application/json');

        // Verificar que el usuario esté logueado
        if (!isset($_SESSION['user_id'])) {
            echo json_encode([
                'success' => false, 
                'message' => 'Debes iniciar sesión para enviar un mensaje'
            ]);
            exit;
        }

        // Validar que el método sea POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                'success' => false, 
                'message' => 'Método no permitido'
            ]);
            exit;
        }

        // Obtener y validar datos
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        // Validar que el mensaje no esté vacío
        if (empty($message)) {
            echo json_encode([
                'success' => false, 
                'message' => 'El mensaje no puede estar vacío'
            ]);
            exit;
        }

        // Validar longitud del mensaje
        if (strlen($message) > 5000) {
            echo json_encode([
                'success' => false, 
                'message' => 'El mensaje es demasiado largo (máximo 5000 caracteres)'
            ]);
            exit;
        }

        // Crear mensaje
        $result = $this->messageModel->create(
            $_SESSION['user_id'],
            $_SESSION['user_name'] ?? 'Usuario',
            $_SESSION['user_email'] ?? '',
            $subject,
            $message
        );

        if ($result) {
            echo json_encode([
                'success' => true, 
                'message' => 'Mensaje enviado correctamente. Te responderemos a tu correo electrónico.'
            ]);
        } else {
            echo json_encode([
                'success' => false, 
                'message' => 'Error al enviar el mensaje. Por favor, intenta de nuevo.'
            ]);
        }
    }
}
?>
