<?php
// models/Message.php
require_once __DIR__ . '/../config/db.php';

class Message {
    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    /**
     * Crear un nuevo mensaje
     * @param int $userId ID del usuario
     * @param string $userName Nombre del usuario
     * @param string $userEmail Email del usuario
     * @param string $subject Asunto del mensaje
     * @param string $message Contenido del mensaje
     * @return bool
     */
    public function create($userId, $userName, $userEmail, $subject, $message) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO messages (user_id, user_name, user_email, subject, message) 
                VALUES (?, ?, ?, ?, ?)
            ");
            return $stmt->execute([$userId, $userName, $userEmail, $subject, $message]);
        } catch (PDOException $e) {
            error_log("Error creating message: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener todos los mensajes ordenados por fecha (más recientes primero)
     * @return array
     */
    public function getAll() {
        try {
            $stmt = $this->db->query("
                SELECT * FROM messages 
                ORDER BY created_at DESC
            ");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting messages: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener solo mensajes no leídos
     * @return array
     */
    public function getUnread() {
        try {
            $stmt = $this->db->query("
                SELECT * FROM messages 
                WHERE is_read = 0 
                ORDER BY created_at DESC
            ");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting unread messages: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Marcar un mensaje como leído
     * @param int $id ID del mensaje
     * @return bool
     */
    public function markAsRead($id) {
        try {
            $stmt = $this->db->prepare("UPDATE messages SET is_read = 1 WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Error marking message as read: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar un mensaje
     * @param int $id ID del mensaje
     * @return bool
     */
    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM messages WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Error deleting message: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Contar mensajes no leídos
     * @return int
     */
    public function countUnread() {
        try {
            $stmt = $this->db->query("SELECT COUNT(*) FROM messages WHERE is_read = 0");
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Error counting unread messages: " . $e->getMessage());
            return 0;
        }
    }
}
?>
