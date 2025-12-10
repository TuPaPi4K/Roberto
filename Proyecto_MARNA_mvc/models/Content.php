<?php
// models/Content.php
require_once __DIR__ . '/../config/db.php';

class Content {
    private $db;

    public function __construct() {
        // Conectamos a la BD automáticamente al crear el modelo
        $this->db = (new Database())->connect();
    }

    // Esta es la función que te faltaba completar en la foto
    public function getGeneralContent() {
        $content = [];
        try {
            $stmt = $this->db->query("SELECT * FROM general_content");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $content[$row['section_key']] = $row['content'];
            }
        } catch (PDOException $e) {
            // Fallback empty
        }
        
        // Sobreescribir con el texto solicitado por el usuario (sin afectar BD directamente)
        $content['mission_text'] = "Ser proveedores de SOLUCIONES Tecnológicas y Sistemas de Gestión basados en la normas ISO. Orientadas a incrementar la competitividad y rentabilidad de sus clientes así como aumentar el patrimonio de nuestros accionistas y garantizar el bienestar de nuestra gente. Nuestra visión comienza después de 28 años consecutivos de labor en la región Centroccidental, realizar un proceso de transformación en su visión de negocios con miras a posicionarse como una empresa de prestigio en Integración de Negocios a nivel Nacional.";

        return $content;
    }

    // (Opcional) Si quieres manejar las FAQs aquí también, está bien:
    public function getFaqs() {
        $dbFaqs = [];
        try {
            $stmt = $this->db->query("SELECT * FROM faqs WHERE is_active = 1 ORDER BY created_at ASC");
            $dbFaqs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Si falla la BD, continuamos con las por defecto
        }

        // Preguntas por defecto sobre el Agente de IA
        $defaultFaqs = [
            [
                'id' => 'def_1',
                'question' => '¿Qué es el agente de IA?',
                'answer' => 'Es un sistema inteligente diseñado para asistir en la gestión y automatización de procesos empresariales, optimizando la comunicación y el flujo de trabajo.'
            ],
            [
                'id' => 'def_2',
                'question' => '¿Cómo beneficia a mi empresa?',
                'answer' => 'Mejora la eficiencia operativa significativamente, reduce los tiempos de respuesta a clientes y permite una atención continua 24/7 sin interrupciones.'
            ],
            [
                'id' => 'def_3',
                'question' => '¿Es personalizable?',
                'answer' => 'Sí, totalmente. El agente se adapta a las necesidades específicas de tu negocio, aprendiendo de tus datos y ajustándose al tono de comunicación de tu marca.'
            ],
             [
                'id' => 'def_4',
                'question' => '¿Qué seguridad ofrece?',
                'answer' => 'Implementamos los más altos estándares de encriptación y seguridad de datos para garantizar que toda la información de tu empresa y clientes esté protegida.'
            ]
        ];

        // Combinar: primero las de la BD (o al revés, según preferencia), aquí ponemos las default primero para destacar
        return array_merge($defaultFaqs, $dbFaqs);
    }
    
    // (Opcional) Lo mismo para el equipo:
    public function getTeam() {
        try {
            $stmt = $this->db->query("SELECT * FROM developers WHERE is_active = 1 ORDER BY created_at ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
}
?>