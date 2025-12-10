<?php
// IMPORTANTE: Esta línea es la que soluciona tu error
require_once __DIR__ . '/../config/db.php'; 

class Service {
    private $db;

    public function __construct() {
        // Ahora sí encontrará la clase Database
        $this->db = (new Database())->connect();
    }

    public function getAllActive() {
        try {
            $stmt = $this->db->query("SELECT * FROM services WHERE is_active = 1");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
}
?>