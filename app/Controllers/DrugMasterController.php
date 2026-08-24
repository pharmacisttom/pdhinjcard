<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Core\Database;
use PDO;

class DrugMasterController {
    
    public function index() {
        AuthMiddleware::checkRole(['Super Admin', 'Pharmacist']);
        
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->query("
            SELECT d.*, u.fullname as approver_name 
            FROM drug_injection_master d
            LEFT JOIN users u ON d.approved_by = u.id
            ORDER BY d.generic_name ASC
        ");
        $drugs = $stmt->fetchAll();
        
        $title = "Drug Injection Master - PDH Injection Card";
        $activeMenu = "drug_master";
        
        ob_start();
        require __DIR__ . '/../../views/drug_master/index.php';
        $content = ob_get_clean();
        
        require __DIR__ . '/../../views/layouts/main.php';
    }

    public function saveApi() {
        AuthMiddleware::checkRole(['Super Admin', 'Pharmacist']);
        header('Content-Type: application/json');
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['generic_name'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Missing generic name']);
            return;
        }

        $pdo = Database::getInstance()->getConnection();
        
        try {
            $pdo->beginTransaction();

            if (!empty($data['id'])) {
                // Update
                $stmt = $pdo->prepare("
                    UPDATE drug_injection_master SET 
                    drug_code = :code, generic_name = :gname, trade_name = :tname, strength = :str, route = :route,
                    storage_instruction = :storage, patient_instruction = :patient, reference_link = :ref_link, status = :status
                    WHERE id = :id
                ");
                $stmt->execute([
                    'code' => $data['drug_code'] ?: null,
                    'gname' => $data['generic_name'],
                    'tname' => $data['trade_name'] ?: null,
                    'str' => $data['strength'] ?: null,
                    'route' => $data['route'] ?: null,
                    'storage' => $data['storage_instruction'] ?: null,
                    'patient' => $data['patient_instruction'] ?: null,
                    'ref_link' => $data['reference_link'] ?: null,
                    'status' => $data['status'],
                    'id' => $data['id']
                ]);
                
                $action = 'UPDATE_DRUG_MASTER';
                $recordId = $data['id'];
            } else {
                // Insert
                $stmt = $pdo->prepare("
                    INSERT INTO drug_injection_master 
                    (drug_code, generic_name, trade_name, strength, route, storage_instruction, patient_instruction, reference_link, status, approved_by, approved_date)
                    VALUES 
                    (:code, :gname, :tname, :str, :route, :storage, :patient, :ref_link, :status, :uid, NOW())
                ");
                $stmt->execute([
                    'code' => $data['drug_code'] ?: null,
                    'gname' => $data['generic_name'],
                    'tname' => $data['trade_name'] ?: null,
                    'str' => $data['strength'] ?: null,
                    'route' => $data['route'] ?: null,
                    'storage' => $data['storage_instruction'] ?: null,
                    'patient' => $data['patient_instruction'] ?: null,
                    'ref_link' => $data['reference_link'] ?: null,
                    'status' => $data['status'],
                    'uid' => $_SESSION['user_id']
                ]);
                $action = 'CREATE_DRUG_MASTER';
                $recordId = $pdo->lastInsertId();
            }

            // Audit
            $stmtAudit = $pdo->prepare("INSERT INTO audit_logs (user_id, username, action, module, record_id, ip_address) VALUES (?, ?, ?, ?, ?, ?)");
            $stmtAudit->execute([$_SESSION['user_id'], $_SESSION['username'], $action, 'DRUG_MASTER', $recordId, $_SERVER['REMOTE_ADDR']]);

            $pdo->commit();
            echo json_encode(['success' => true]);

        } catch (\Exception $e) {
            $pdo->rollBack();
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function searchHisApi() {
        AuthMiddleware::checkRole(['Super Admin', 'Pharmacist', 'Doctor', 'Nurse']);
        header('Content-Type: application/json');
        
        $q = $_GET['q'] ?? '';
        
        if (strlen($q) < 2) {
            echo json_encode(['results' => []]);
            return;
        }

        $himpro = new \App\Services\HimproAdapter();
        $results = $himpro->searchDrugFromHIS($q);
        
        echo json_encode(['results' => $results]);
    }
}
