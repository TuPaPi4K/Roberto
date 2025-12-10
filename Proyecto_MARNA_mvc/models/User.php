<?php
// IMPORTANTE: Esta línea conecta con tu configuración
require_once __DIR__ . '/../config/db.php';

class User {
    private $db;

    public function __construct() {
        // Conectar a la BD usando tu clase Database
        $this->db = (new Database())->connect();
    }

    public function login($email, $password) {
        try {
            $stmt = $this->db->prepare("SELECT id, name, password, role, is_active FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                if (!$user['is_active']) {
                    return ['success' => false, 'message' => 'Cuenta desactivada.'];
                }
                // Iniciar sesión
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                return ['success' => true, 'message' => 'Bienvenido ' . $user['name']];
            }
            return ['success' => false, 'message' => 'Credenciales incorrectas.'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error de servidor.'];
        }
    }

    public function register($name, $email, $password) {
        try {
            // 1. Verificar si el email ya existe
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                return ['success' => false, 'message' => 'El email ya está registrado.'];
            }

            // 2. Crear usuario
            $hash = password_hash($password, PASSWORD_DEFAULT);
            // Asegúrate de que tu tabla tenga la columna 'role' y 'is_active'
            // Si tu base de datos vieja no tiene 'role', borra ", role" y ", 'user'"
            $stmt = $this->db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
            
            if ($stmt->execute([$name, $email, $hash])) {
                return ['success' => true, 'message' => 'Registro exitoso. Ahora inicia sesión.'];
            } else {
                return ['success' => false, 'message' => 'No se pudo guardar el usuario.'];
            }
        } catch (Exception $e) {
            // Esto nos ayudará a ver si hay error SQL
            return ['success' => false, 'message' => 'Error SQL: ' . $e->getMessage()];
        }
    }

    // ... (después de la función register) ...

    public function getAll() {
        $stmt = $this->db->query("SELECT id, name, email, role, is_active, created_at FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function toggleRole($id, $currentRole) {
        $newRole = ($currentRole === 'admin') ? 'user' : 'admin';
        $stmt = $this->db->prepare("UPDATE users SET role = ? WHERE id = ?");
        return $stmt->execute([$newRole, $id]);
    }

    public function toggleActive($id, $currentStatus) {
        $newStatus = $currentStatus ? 0 : 1;
        $stmt = $this->db->prepare("UPDATE users SET is_active = ? WHERE id = ?");
        return $stmt->execute([$newStatus, $id]);
    }
}
?>