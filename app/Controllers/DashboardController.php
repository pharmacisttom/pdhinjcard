<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Core\Database;

class DashboardController {
    public function index() {
        AuthMiddleware::check();
        
        $pdo = Database::getInstance()->getConnection();
        
        // Real Statistics from Database
        
        // Today Appointments
        $stmtToday = $pdo->query("SELECT COUNT(*) FROM injection_schedules WHERE appointment_date = CURDATE()");
        $todayAppointments = $stmtToday->fetchColumn();
        
        // Today Completed
        $stmtCompleted = $pdo->query("SELECT COUNT(*) FROM injection_schedules WHERE appointment_date = CURDATE() AND status = 'COMPLETED'");
        $todayCompleted = $stmtCompleted->fetchColumn();
        
        // Waiting (Appointments that are not completed yet today)
        $stmtWaiting = $pdo->query("SELECT COUNT(*) FROM injection_schedules WHERE appointment_date = CURDATE() AND status = 'APPOINTMENT'");
        $waiting = $stmtWaiting->fetchColumn();
        
        // No Show (Cumulative)
        $stmtNoShow = $pdo->query("SELECT COUNT(*) FROM injection_schedules WHERE status = 'NO_SHOW'");
        $noShow = $stmtNoShow->fetchColumn();
        
        // Active Patients
        $stmtActive = $pdo->query("SELECT COUNT(DISTINCT hn) FROM injection_cards WHERE status = 'ACTIVE'");
        $activePatients = $stmtActive->fetchColumn();
        
        // Next 7 Days
        $stmtNext7 = $pdo->query("SELECT COUNT(*) FROM injection_schedules WHERE appointment_date > CURDATE() AND appointment_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY)");
        $next7Days = $stmtNext7->fetchColumn();

        $stats = [
            'today_appointments' => $todayAppointments,
            'today_completed' => $todayCompleted,
            'waiting' => $waiting,
            'no_show' => $noShow,
            'active_patients' => $activePatients,
            'next_7_days' => $next7Days
        ];

        // Drug proportion for Chart (Top 5 drugs)
        $stmtChart = $pdo->query("
            SELECT c.drug_name, COUNT(*) as total
            FROM injection_cards c
            GROUP BY c.drug_name
            ORDER BY total DESC
            LIMIT 5
        ");
        $chartData = $stmtChart->fetchAll();
        
        $chartLabels = [];
        $chartValues = [];
        foreach($chartData as $row) {
            // Simplify name for chart
            $name = explode(' ', $row['drug_name'])[0];
            $chartLabels[] = $name;
            $chartValues[] = $row['total'];
        }
        
        // Pass JSON encoded chart data to view
        $chartLabelsJson = json_encode($chartLabels);
        $chartValuesJson = json_encode($chartValues);

        // Appointments for today
        $stmt = $pdo->query("
            SELECT s.*, c.hn, c.patient_name, c.drug_name
            FROM injection_schedules s
            JOIN injection_cards c ON s.card_id = c.id
            WHERE s.appointment_date = CURDATE()
            ORDER BY s.appointment_time ASC
        ");
        $todayList = $stmt->fetchAll();

        // Pass variables to view
        $title = "Dashboard - PDH Injection Card";
        $activeMenu = "dashboard";
        
        // Capture view content
        ob_start();
        require __DIR__ . '/../../views/dashboard/index.php';
        $content = ob_get_clean();
        
        // Render layout
        require __DIR__ . '/../../views/layouts/main.php';
    }
}
