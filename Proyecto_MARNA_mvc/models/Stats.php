<?php
// models/Stats.php
require_once __DIR__ . '/../config/db.php';

class Stats {
    private $db;

    public function __construct() {
        // Conectar a la BD usando la clase Database
        $this->db = (new Database())->connect();
    }

    /**
     * Obtiene el número de visitas del día actual
     * @return int Número de visitas hoy
     */
    public function getVisitsToday() {
        try {
            $stmt = $this->db->query("SELECT COUNT(*) FROM visits WHERE visit_date = CURDATE()");
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }

    /**
     * Obtiene el número total de usuarios registrados
     * @return int Total de usuarios
     */
    public function getTotalUsers() {
        try {
            $stmt = $this->db->query("SELECT COUNT(*) FROM users");
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }

    /**
     * Obtiene el número de servicios activos
     * @return int Servicios activos
     */
    public function getActiveServices() {
        try {
            $stmt = $this->db->query("SELECT COUNT(*) FROM services WHERE is_active = 1");
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }

    /**
     * Obtiene datos de visitas para gráfico de los últimos N días
     * @param int $days Número de días a consultar (por defecto 7)
     * @return array Array con visit_date y count
     */
    public function getVisitsChart($days = 7) {
        try {
            $stmt = $this->db->prepare("
                SELECT visit_date, COUNT(*) as count 
                FROM visits 
                WHERE visit_date >= DATE(NOW()) - INTERVAL :days DAY 
                GROUP BY visit_date 
                ORDER BY visit_date ASC
            ");
            $stmt->execute(['days' => $days]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Obtiene el número total de desarrolladores activos
     * @return int Total de desarrolladores
     */
    public function getTotalDevelopers() {
        try {
            $stmt = $this->db->query("SELECT COUNT(*) FROM developers WHERE is_active = 1");
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }

    /**
     * Obtiene el número total de FAQs activas
     * @return int Total de FAQs
     */
    public function getTotalFaqs() {
        try {
            $stmt = $this->db->query("SELECT COUNT(*) FROM faqs WHERE is_active = 1");
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }

    /**
     * Obtiene estadísticas generales del dashboard
     * @return array Array asociativo con todas las estadísticas
     */
    public function getDashboardStats() {
        return [
            'visits_today' => $this->getVisitsToday(),
            'total_users' => $this->getTotalUsers(),
            'active_services' => $this->getActiveServices(),
            'total_developers' => $this->getTotalDevelopers(),
            'total_faqs' => $this->getTotalFaqs()
        ];
    }
}
?>
