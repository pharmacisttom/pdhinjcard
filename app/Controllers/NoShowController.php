<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Core\Database;
use PDO;

class NoShowController {
    
    public function index() {
        AuthMiddleware::checkRole(['Super Admin', 'Pharmacist', 'Nurse']);
        
        $pdo = Database::getInstance()->getConnection();
        
        // Auto-update APPOINTMENT to NO_SHOW if date is past today
        $stmtUpdate = $pdo->query("
            UPDATE injection_schedules 
            SET status = 'NO_SHOW' 
            WHERE status = 'APPOINTMENT' AND appointment_date < CURDATE()
        ");
        
        // Get NO_SHOW list
        $stmt = $pdo->query("
            SELECT s.*, c.hn, c.patient_name, c.drug_name, 
                   DATEDIFF(CURDATE(), s.appointment_date) as days_overdue
            FROM injection_schedules s
            JOIN injection_cards c ON s.card_id = c.id
            WHERE s.status = 'NO_SHOW'
            ORDER BY s.appointment_date ASC
        ");
        $noShows = $stmt->fetchAll();
        
        $title = "ผู้ป่วยขาดนัด - PDH Injection Card";
        $activeMenu = "noshow";
        
        ob_start();
        require __DIR__ . '/../../views/noshow/index.php';
        $content = ob_get_clean();
        
        require __DIR__ . '/../../views/layouts/main.php';
    }

    public function updateApi() {
        AuthMiddleware::checkRole(['Super Admin', 'Pharmacist', 'Nurse']);
        header('Content-Type: application/json');
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['schedule_id']) || empty($data['action'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            return;
        }

        $pdo = Database::getInstance()->getConnection();
        
        try {
            $pdo->beginTransaction();

            $status = '';
            if ($data['action'] == 'reschedule') {
                $status = 'RESCHEDULED';
            } else if ($data['action'] == 'cancel') {
                $status = 'CANCELLED';
            } else if ($data['action'] == 'hold') {
                $status = 'HOLD';
            }

            $stmt = $pdo->prepare("
                UPDATE injection_schedules 
                SET status = :status, note = :note
                WHERE id = :id
            ");
            $stmt->execute([
                'status' => $status,
                'note' => $data['reason'] ?? null,
                'id' => $data['schedule_id']
            ]);

            // If rescheduled, create a new schedule entry
            if ($data['action'] == 'reschedule' && !empty($data['new_date'])) {
                // Get original schedule info
                $stmtOrig = $pdo->prepare("SELECT * FROM injection_schedules WHERE id = ?");
                $stmtOrig->execute([$data['schedule_id']]);
                $orig = $stmtOrig->fetch();

                if ($orig) {
                    $stmtNew = $pdo->prepare("
                        INSERT INTO injection_schedules 
                        (card_id, sequence_no, appointment_date, appointment_time, planned_dose, dose_unit, route, status, note)
                        VALUES (?, ?, ?, ?, ?, ?, ?, 'APPOINTMENT', ?)
                    ");
                    $stmtNew->execute([
                        $orig['card_id'],
                        $orig['sequence_no'] . '.1', // Indicate sub-sequence for reschedule
                        $data['new_date'],
                        $data['new_time'] ?: $orig['appointment_time'],
                        $orig['planned_dose'],
                        $orig['dose_unit'],
                        $orig['route'],
                        'Rescheduled from ' . $orig['appointment_date']
                    ]);
                }
            }

            // Audit
            $stmtAudit = $pdo->prepare("INSERT INTO audit_logs (user_id, username, action, module, record_id, ip_address) VALUES (?, ?, ?, ?, ?, ?)");
            $stmtAudit->execute([$_SESSION['user_id'], $_SESSION['username'], 'NO_SHOW_ACTION_' . strtoupper($data['action']), 'NO_SHOW', $data['schedule_id'], $_SERVER['REMOTE_ADDR']]);

            $pdo->commit();
            echo json_encode(['success' => true]);

        } catch (\Exception $e) {
            $pdo->rollBack();
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
