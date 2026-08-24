<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Core\Database;

class ReportController {
    
    public function index() {
        AuthMiddleware::checkRole(['Super Admin', 'Pharmacist', 'Nurse']);
        
        $month = $_GET['month'] ?? date('m');
        $year = $_GET['year'] ?? date('Y');
        $drugId = $_GET['drug_id'] ?? '';

        $pdo = Database::getInstance()->getConnection();
        
        // Get Drugs for Filter
        $drugs = $pdo->query("SELECT id, generic_name FROM drug_injection_master ORDER BY generic_name ASC")->fetchAll();
        
        // Report 1: Injection Completion Rate
        $sqlRate = "
            SELECT 
                COUNT(*) as total_appointments,
                SUM(CASE WHEN status = 'COMPLETED' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN status = 'NO_SHOW' THEN 1 ELSE 0 END) as no_show
            FROM injection_schedules
            WHERE MONTH(appointment_date) = :m AND YEAR(appointment_date) = :y
        ";
        
        if ($drugId) {
            $sqlRate .= " AND card_id IN (SELECT id FROM injection_cards WHERE drug_id = :d)";
        }
        
        $stmtRate = $pdo->prepare($sqlRate);
        $paramsRate = ['m' => $month, 'y' => $year];
        if ($drugId) $paramsRate['d'] = $drugId;
        $stmtRate->execute($paramsRate);
        $rateData = $stmtRate->fetch();

        // Report 2: Adverse Reactions
        $sqlAdv = "
            SELECT r.adverse_reaction, COUNT(*) as count
            FROM injection_records r
            JOIN injection_schedules s ON r.schedule_id = s.id
            WHERE MONTH(s.appointment_date) = :m AND YEAR(s.appointment_date) = :y
              AND r.adverse_reaction != 'ไม่มี'
        ";
        if ($drugId) {
            $sqlAdv .= " AND s.card_id IN (SELECT id FROM injection_cards WHERE drug_id = :d)";
        }
        $sqlAdv .= " GROUP BY r.adverse_reaction ORDER BY count DESC";
        
        $stmtAdv = $pdo->prepare($sqlAdv);
        $stmtAdv->execute($paramsRate);
        $advData = $stmtAdv->fetchAll();
        
        $title = "รายงานสรุปผล - PDH Injection Card";
        $activeMenu = "reports";
        
        ob_start();
        require __DIR__ . '/../../views/reports/index.php';
        $content = ob_get_clean();
        
        require __DIR__ . '/../../views/layouts/main.php';
    }
}
