<?php
// controllers/ContentController.php
require_once 'config/db.php';

class ContentController {
    private $db;

    public function __construct() {
        // Validación de sesión simple
        // session_start(); // Ojo: Si ya iniciaste sesión en index.php, esto puede sobrar. Si te da error, coméntalo.
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header('HTTP/1.1 403 Forbidden');
            echo json_encode(['success' => false, 'message' => 'No autorizado']);
            exit;
        }
        $this->db = (new Database())->connect();
    }

    // Función auxiliar para subir imágenes
    private function uploadImage($file) {
        $target_dir = "imagenes/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        
        $filename = uniqid() . "_" . basename($file["name"]);
        $target_file = $target_dir . $filename;
        
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            return $target_file;
        }
        return '';
    }

    public function update() {
        header('Content-Type: application/json');
        
        $type = $_POST['type'] ?? '';
        $action = $_POST['action'] ?? '';
        $id = $_POST['id'] ?? null;

        try {
            // --- 1. SERVICIOS ---
            if ($type === 'service') {
                $image_url = $_POST['current_image'] ?? '';
                if (!empty($_FILES['image']['name'])) {
                    $image_url = $this->uploadImage($_FILES['image']);
                }

                if ($action === 'create') {
                    $stmt = $this->db->prepare("INSERT INTO services (title, description, image_url) VALUES (?, ?, ?)");
                    $stmt->execute([$_POST['title'], $_POST['description'], $image_url]);
                    echo json_encode(['success' => true, 'message' => 'Servicio creado']);
                } elseif ($action === 'update') {
                    $stmt = $this->db->prepare("UPDATE services SET title = ?, description = ?, image_url = ? WHERE id = ?");
                    $stmt->execute([$_POST['title'], $_POST['description'], $image_url, $id]);
                    echo json_encode(['success' => true, 'message' => 'Servicio actualizado']);
                } elseif ($action === 'delete') {
                    $stmt = $this->db->prepare("DELETE FROM services WHERE id = ?");
                    $stmt->execute([$id]);
                    echo json_encode(['success' => true, 'message' => 'Servicio eliminado']);
                }
            }

            // --- 2. EQUIPO (Participantes) ---
            elseif ($type === 'developer') {
                $image_url = $_POST['current_image'] ?? '';
                if (!empty($_FILES['image']['name'])) {
                    $image_url = $this->uploadImage($_FILES['image']);
                }

                if ($action === 'create') {
                    $stmt = $this->db->prepare("INSERT INTO developers (name, role, bio, image_url) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$_POST['name'], $_POST['role'], $_POST['bio'], $image_url]);
                    echo json_encode(['success' => true, 'message' => 'Miembro agregado']);
                } elseif ($action === 'update') {
                    $stmt = $this->db->prepare("UPDATE developers SET name = ?, role = ?, bio = ?, image_url = ? WHERE id = ?");
                    $stmt->execute([$_POST['name'], $_POST['role'], $_POST['bio'], $image_url, $id]);
                    echo json_encode(['success' => true, 'message' => 'Miembro actualizado']);
                } elseif ($action === 'delete') {
                    $stmt = $this->db->prepare("DELETE FROM developers WHERE id = ?");
                    $stmt->execute([$id]);
                    echo json_encode(['success' => true, 'message' => 'Miembro eliminado']);
                }
            }

            // --- 3. FAQs (Preguntas) ---
            elseif ($type === 'faq') {
                if ($action === 'create') {
                    $stmt = $this->db->prepare("INSERT INTO faqs (question, answer) VALUES (?, ?)");
                    $stmt->execute([$_POST['question'], $_POST['answer']]);
                    echo json_encode(['success' => true, 'message' => 'FAQ creada']);
                } elseif ($action === 'update') {
                    $stmt = $this->db->prepare("UPDATE faqs SET question = ?, answer = ? WHERE id = ?");
                    $stmt->execute([$_POST['question'], $_POST['answer'], $id]);
                    echo json_encode(['success' => true, 'message' => 'FAQ actualizada']);
                } elseif ($action === 'delete') {
                    $stmt = $this->db->prepare("DELETE FROM faqs WHERE id = ?");
                    $stmt->execute([$id]);
                    echo json_encode(['success' => true, 'message' => 'FAQ eliminada']);
                }
            }

            // --- 4. CONTENIDO GENERAL ---
            elseif ($type === 'general') {
                if ($action === 'update') {
                    $section_key = $_POST['section_key'];
                    $content = '';
                    
                    // Si hay un archivo de imagen subido
                    if (isset($_FILES['content']) && $_FILES['content']['error'] === UPLOAD_ERR_OK) {
                        $content = $this->uploadImage($_FILES['content']);
                        if (empty($content)) {
                            echo json_encode(['success' => false, 'message' => 'Error al subir imagen']);
                            exit;
                        }
                    } else {
                        // Si no hay archivo, usar el contenido del POST
                        $content = $_POST['content'] ?? '';
                    }
                    
                    // Actualizar o insertar en la base de datos
                    $stmt = $this->db->prepare("INSERT INTO general_content (section_key, content) VALUES (?, ?) ON DUPLICATE KEY UPDATE content = ?");
                    $stmt->execute([$section_key, $content, $content]);
                    echo json_encode(['success' => true, 'message' => 'Contenido guardado']);
                }
            }

        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error SQL: ' . $e->getMessage()]);
        }
    }
}
?>