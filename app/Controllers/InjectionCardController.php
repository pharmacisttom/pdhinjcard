<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Core\Database;
use App\Services\HimproAdapter;
use PDO;

class InjectionCardController {
    
    public function createPage() {
        AuthMiddleware::checkRole(['Super Admin', 'Pharmacist', 'Nurse', 'Doctor']);
        
        $hn = $_GET['hn'] ?? '';
        $patient = null;
        $allergies = [];

        if ($hn) {
            $himpro = new HimproAdapter();
            $patient = $himpro->getPatientByHN($hn);
            $allergies = $himpro->getDrugAllergy($hn);
        }

        // Get Drugs from Master
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->query("SELECT * FROM drug_injection_master WHERE status = 'ACTIVE' ORDER BY generic_name ASC");
        $drugs = $stmt->fetchAll();

        // Get Departments
        $stmt = $pdo->query("SELECT * FROM departments");
        $departments = $stmt->fetchAll();

        $title = "สร้างบัตรฉีดยา - PDH Injection Card";
        $activeMenu = "create_card";
        
        ob_start();
        require __DIR__ . '/../../views/injection/create.php';
        $content = ob_get_clean();
        
        require __DIR__ . '/../../views/layouts/main.php';
    }

    public function previewScheduleApi() {
        AuthMiddleware::check();
        header('Content-Type: application/json');
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $startDateRaw = $data['start_date'] ?? date('d/m/Y');
        // Convert dd/mm/yyyy to Y-m-d
        if (strpos($startDateRaw, '/') !== false) {
            $parts = explode('/', $startDateRaw);
            $startDate = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
        } else {
            $startDate = $startDateRaw;
        }

        $frequencyType = $data['frequency_type'] ?? 'daily';
        $frequencyValue = (int)($data['frequency_value'] ?? 1);
        $totalDoses = (int)($data['total_doses'] ?? 1);
        
        if ($totalDoses < 1) $totalDoses = 1;
        if ($totalDoses > 100) $totalDoses = 100; // limit
        
        $dates = [];
        $currentDate = new \DateTime($startDate);
        
        for ($i = 0; $i < $totalDoses; $i++) {
            $dates[] = [
                'sequence' => $i + 1,
                'date' => $currentDate->format('Y-m-d'),
                'date_thai' => $this->toThaiDate($currentDate->format('Y-m-d'))
            ];
            
            // Calculate next date
            if ($frequencyType == 'daily') {
                $currentDate->modify('+1 day');
            } else if ($frequencyType == 'every_x_days') {
                $currentDate->modify('+' . $frequencyValue . ' days');
            } else if ($frequencyType == 'weekly') {
                $currentDate->modify('+7 days');
            } else if ($frequencyType == 'every_x_weeks') {
                $currentDate->modify('+' . ($frequencyValue * 7) . ' days');
            } else if ($frequencyType == 'monthly') {
                $currentDate->modify('+1 month');
            }
        }
        
        echo json_encode(['schedules' => $dates]);
    }

    public function createCardApi() {
        AuthMiddleware::checkRole(['Super Admin', 'Pharmacist', 'Nurse', 'Doctor']);
        header('Content-Type: application/json');
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        // Basic validation
        if (empty($data['hn']) || empty($data['drug_id']) || empty($data['start_date']) || empty($data['total_doses']) || empty($data['schedules'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            return;
        }

        $pdo = Database::getInstance()->getConnection();
        
        try {
            $pdo->beginTransaction();

            // 1. Generate Card No
            $year = date('y') + 43; // Thai year e.g. 69
            $prefix = 'INJ' . $year . date('m');
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM injection_cards WHERE card_no LIKE :prefix");
            $stmt->execute(['prefix' => $prefix . '%']);
            $count = $stmt->fetchColumn() + 1;
            $cardNo = $prefix . str_pad($count, 4, '0', STR_PAD_LEFT);

            // Convert dd/mm/yyyy to Y-m-d for database
            $startDateRaw = $data['start_date'];
            if (strpos($startDateRaw, '/') !== false) {
                $parts = explode('/', $startDateRaw);
                $startDate = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            } else {
                $startDate = $startDateRaw;
            }

            // 2. Insert Card
            $stmt = $pdo->prepare("
                INSERT INTO injection_cards 
                (card_no, hn, vn, patient_name, drug_id, drug_name, strength, dose, dose_unit, route, frequency_type, frequency_value, start_date, total_doses, doctor_name, department_id, note, status, created_by)
                VALUES 
                (:card_no, :hn, :vn, :patient_name, :drug_id, :drug_name, :strength, :dose, :dose_unit, :route, :freq_type, :freq_val, :start_date, :total, :doctor, :dept, :note, 'ACTIVE', :created_by)
            ");
            
            $stmt->execute([
                'card_no' => $cardNo,
                'hn' => $data['hn'],
                'vn' => $data['vn'] ?? null,
                'patient_name' => $data['patient_name'],
                'drug_id' => $data['drug_id'],
                'drug_name' => $data['drug_name'],
                'strength' => $data['strength'],
                'dose' => $data['dose'],
                'dose_unit' => $data['dose_unit'],
                'route' => $data['route'],
                'freq_type' => $data['frequency_type'],
                'freq_val' => $data['frequency_value'] ?? null,
                'start_date' => $startDate,
                'total' => $data['total_doses'],
                'doctor' => $data['doctor_name'],
                'dept' => $data['department_id'] ?: null,
                'note' => $data['note'] ?? null,
                'created_by' => $_SESSION['user_id']
            ]);
            
            $cardId = $pdo->lastInsertId();

            // 3. Insert Schedules
            $stmtSched = $pdo->prepare("
                INSERT INTO injection_schedules 
                (card_id, sequence_no, appointment_date, appointment_time, planned_dose, dose_unit, route, status)
                VALUES 
                (:card_id, :seq, :date, :time, :dose, :unit, :route, 'APPOINTMENT')
            ");

            foreach ($data['schedules'] as $index => $schedDate) {
                $stmtSched->execute([
                    'card_id' => $cardId,
                    'seq' => $index + 1,
                    'date' => $schedDate,
                    'time' => $data['appointment_time'] ?: '08:00:00', // Default time
                    'dose' => $data['dose'],
                    'unit' => $data['dose_unit'],
                    'route' => $data['route']
                ]);
            }

            // 4. Audit Log
            $stmtAudit = $pdo->prepare("INSERT INTO audit_logs (user_id, username, action, module, record_id, hn, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmtAudit->execute([$_SESSION['user_id'], $_SESSION['username'], 'CREATE_CARD', 'INJECTION_CARD', $cardId, $data['hn'], $_SERVER['REMOTE_ADDR']]);

            $pdo->commit();
            
            echo json_encode(['success' => true, 'card_id' => $cardId, 'card_no' => $cardNo]);
            
        } catch (\Exception $e) {
            $pdo->rollBack();
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function recordPage() {
        AuthMiddleware::checkRole(['Super Admin', 'Nurse']);
        
        $scheduleId = $_GET['schedule_id'] ?? null;
        $schedule = null;
        
        if ($scheduleId) {
            $pdo = Database::getInstance()->getConnection();
            $stmt = $pdo->prepare("
                SELECT s.*, c.hn, c.patient_name, c.drug_name, c.strength, c.card_no
                FROM injection_schedules s
                JOIN injection_cards c ON s.card_id = c.id
                WHERE s.id = :id
            ");
            $stmt->execute(['id' => $scheduleId]);
            $schedule = $stmt->fetch();
        }
        
        $title = "บันทึกการฉีด - PDH Injection Card";
        $activeMenu = "record";
        
        ob_start();
        require __DIR__ . '/../../views/injection/record.php';
        $content = ob_get_clean();
        
        require __DIR__ . '/../../views/layouts/main.php';
    }

    public function recordApi() {
        AuthMiddleware::checkRole(['Super Admin', 'Nurse']);
        header('Content-Type: application/json');
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['schedule_id']) || empty($data['actual_date']) || empty($data['actual_time']) || empty($data['dose_administered'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing required fields']);
            return;
        }

        $pdo = Database::getInstance()->getConnection();
        
        try {
            $pdo->beginTransaction();

            // Insert Record
            $stmt = $pdo->prepare("
                INSERT INTO injection_records 
                (schedule_id, actual_date, actual_time, dose_administered, route, lot_no, expiry_date, injection_site, injector_id, adverse_reaction, adverse_reaction_note, note)
                VALUES 
                (:sid, :date, :time, :dose, :route, :lot, :exp, :site, :uid, :adv_rx, :adv_note, :note)
            ");
            $stmt->execute([
                'sid' => $data['schedule_id'],
                'date' => $data['actual_date'],
                'time' => $data['actual_time'],
                'dose' => $data['dose_administered'],
                'route' => $data['route'],
                'lot' => $data['lot_no'] ?: null,
                'exp' => $data['expiry_date'] ?: null,
                'site' => $data['injection_site'] ?: null,
                'uid' => $_SESSION['user_id'],
                'adv_rx' => $data['adverse_reaction'] ?: 'ไม่มี',
                'adv_note' => $data['adverse_reaction_note'] ?: null,
                'note' => $data['note'] ?: null
            ]);

            // Update Schedule Status
            $stmtUp = $pdo->prepare("
                UPDATE injection_schedules 
                SET status = 'COMPLETED', actual_datetime = :adt, injector_id = :uid, lot_no = :lot
                WHERE id = :sid
            ");
            $stmtUp->execute([
                'adt' => $data['actual_date'] . ' ' . $data['actual_time'],
                'uid' => $_SESSION['user_id'],
                'lot' => $data['lot_no'] ?: null,
                'sid' => $data['schedule_id']
            ]);

            // Check if all schedules are completed, if so, update card status
            $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM injection_schedules WHERE card_id = (SELECT card_id FROM injection_schedules WHERE id = ?) AND status != 'COMPLETED'");
            $stmtCheck->execute([$data['schedule_id']]);
            if ($stmtCheck->fetchColumn() == 0) {
                $stmtUpdateCard = $pdo->prepare("UPDATE injection_cards SET status = 'COMPLETED' WHERE id = (SELECT card_id FROM injection_schedules WHERE id = ?)");
                $stmtUpdateCard->execute([$data['schedule_id']]);
            }

            // Audit
            $stmtAudit = $pdo->prepare("INSERT INTO audit_logs (user_id, username, action, module, record_id, hn, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmtAudit->execute([$_SESSION['user_id'], $_SESSION['username'], 'COMPLETE_INJECTION', 'INJECTION_RECORD', $data['schedule_id'], $data['hn'] ?? 'N/A', $_SERVER['REMOTE_ADDR']]);

            $pdo->commit();
            echo json_encode(['success' => true]);

        } catch (\Exception $e) {
            $pdo->rollBack();
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    private function toThaiDate($dateString) {
        if (!$dateString) return '';
        $date = new \DateTime($dateString);
        $year = $date->format('Y') + 543;
        return $date->format('d/m/') . $year;
    }
}
