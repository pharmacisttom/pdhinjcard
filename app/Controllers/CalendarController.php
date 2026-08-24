<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Core\Database;

class CalendarController {
    
    public function index() {
        AuthMiddleware::check();
        
        $title = "ปฏิทินนัดหมาย - PDH Injection Card";
        $activeMenu = "calendar";
        
        ob_start();
        require __DIR__ . '/../../views/calendar/index.php';
        $content = ob_get_clean();
        
        require __DIR__ . '/../../views/layouts/main.php';
    }

    public function eventsApi() {
        AuthMiddleware::check();
        header('Content-Type: application/json');
        
        $start = $_GET['start'] ?? null;
        $end = $_GET['end'] ?? null;
        
        if (!$start || !$end) {
            echo json_encode([]);
            return;
        }

        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare("
            SELECT s.*, c.hn, c.patient_name, c.drug_name
            FROM injection_schedules s
            JOIN injection_cards c ON s.card_id = c.id
            WHERE s.appointment_date BETWEEN :start AND :end
        ");
        $stmt->execute(['start' => $start, 'end' => $end]);
        $schedules = $stmt->fetchAll();

        $events = [];
        foreach ($schedules as $s) {
            $color = '#0d6efd'; // Default blue (APPOINTMENT)
            if ($s['status'] == 'COMPLETED') $color = '#198754';
            if ($s['status'] == 'RESCHEDULED') $color = '#ffc107';
            if ($s['status'] == 'NO_SHOW') $color = '#dc3545';
            if ($s['status'] == 'CANCELLED') $color = '#6c757d';

            $events[] = [
                'id' => $s['id'],
                'title' => substr($s['appointment_time'] ?? '08:00:00', 0, 5) . ' ' . $s['drug_name'] . ' - ' . $s['patient_name'],
                'start' => $s['appointment_date'] . 'T' . ($s['appointment_time'] ?? '08:00:00'),
                'backgroundColor' => $color,
                'borderColor' => $color,
                'extendedProps' => [
                    'hn' => $s['hn'],
                    'patient_name' => $s['patient_name'],
                    'drug_name' => $s['drug_name'],
                    'status' => $s['status'],
                    'planned_dose' => $s['planned_dose'] . ' ' . $s['dose_unit'] . ' (' . $s['route'] . ')',
                ]
            ];
        }

        echo json_encode($events);
    }
}
