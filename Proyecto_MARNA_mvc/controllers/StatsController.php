<?php

class StatsController {
    public function index() {
        // Datos simulados (mock data)
        // Puedes reemplazar esto con llamadas a models reales en el futuro
        $statsData = [
            ['mes' => 'Enero', 'ventas' => 1500, 'visitas' => 3200],
            ['mes' => 'Febrero', 'ventas' => 2100, 'visitas' => 4100],
            ['mes' => 'Marzo', 'ventas' => 1800, 'visitas' => 3800],
            ['mes' => 'Abril', 'ventas' => 2400, 'visitas' => 4500],
            ['mes' => 'Mayo', 'ventas' => 2800, 'visitas' => 5100],
            ['mes' => 'Junio', 'ventas' => 3200, 'visitas' => 5800],
        ];

        // Pasar datos a la vista
        require_once 'views/stats/index.php';
    }
}
?>
