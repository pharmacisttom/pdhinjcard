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
        
        $title = "ทะเบียนยาฉีด (Master) - PDH Injection Card";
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
            echo json_encode(['success' => false, 'message' => 'กรุณาระบุชื่อสามัญทางยา (Generic Name)']);
            return;
        }

        $pdo = Database::getInstance()->getConnection();
        
        try {
            $pdo->beginTransaction();

            $status = in_array($data['status'] ?? '', ['ACTIVE', 'INACTIVE']) ? $data['status'] : 'ACTIVE';

            if (!empty($data['id'])) {
                // Update
                $stmt = $pdo->prepare("
                    UPDATE drug_injection_master SET 
                    drug_code = :code, generic_name = :gname, trade_name = :tname, strength = :str, route = :route,
                    storage_instruction = :storage, warning_instruction = :warning, patient_instruction = :patient,
                    reference_link = :ref_link, status = :status, updated_at = NOW()
                    WHERE id = :id
                ");
                $stmt->execute([
                    'code' => !empty($data['drug_code']) ? $data['drug_code'] : null,
                    'gname' => $data['generic_name'],
                    'tname' => !empty($data['trade_name']) ? $data['trade_name'] : null,
                    'str' => !empty($data['strength']) ? $data['strength'] : null,
                    'route' => !empty($data['route']) ? $data['route'] : null,
                    'storage' => !empty($data['storage_instruction']) ? $data['storage_instruction'] : null,
                    'warning' => !empty($data['warning_instruction']) ? $data['warning_instruction'] : null,
                    'patient' => !empty($data['patient_instruction']) ? $data['patient_instruction'] : null,
                    'ref_link' => !empty($data['reference_link']) ? $data['reference_link'] : null,
                    'status' => $status,
                    'id' => $data['id']
                ]);
                
                $action = 'UPDATE_DRUG_MASTER';
                $recordId = $data['id'];
            } else {
                // Insert
                $stmt = $pdo->prepare("
                    INSERT INTO drug_injection_master 
                    (drug_code, generic_name, trade_name, strength, route, storage_instruction, warning_instruction, patient_instruction, reference_link, status, approved_by, approved_date, created_at)
                    VALUES 
                    (:code, :gname, :tname, :str, :route, :storage, :warning, :patient, :ref_link, :status, :uid, NOW(), NOW())
                ");
                $stmt->execute([
                    'code' => !empty($data['drug_code']) ? $data['drug_code'] : null,
                    'gname' => $data['generic_name'],
                    'tname' => !empty($data['trade_name']) ? $data['trade_name'] : null,
                    'str' => !empty($data['strength']) ? $data['strength'] : null,
                    'route' => !empty($data['route']) ? $data['route'] : null,
                    'storage' => !empty($data['storage_instruction']) ? $data['storage_instruction'] : null,
                    'warning' => !empty($data['warning_instruction']) ? $data['warning_instruction'] : null,
                    'patient' => !empty($data['patient_instruction']) ? $data['patient_instruction'] : null,
                    'ref_link' => !empty($data['reference_link']) ? $data['reference_link'] : null,
                    'status' => $status,
                    'uid' => $_SESSION['user_id'] ?? 1
                ]);
                $action = 'CREATE_DRUG_MASTER';
                $recordId = $pdo->lastInsertId();
            }

            // Audit Log
            $stmtAudit = $pdo->prepare("
                INSERT INTO audit_logs (user_id, username, action, module, record_id, ip_address, user_agent) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmtAudit->execute([
                $_SESSION['user_id'] ?? 1, 
                $_SESSION['username'] ?? 'admin', 
                $action, 
                'DRUG_MASTER', 
                $recordId, 
                $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                $_SERVER['HTTP_USER_AGENT'] ?? null
            ]);

            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'บันทึกข้อมูลยาฉีดเรียบร้อยแล้ว']);

        } catch (\Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'เกิดข้อผิดพลาดในการบันทึกข้อมูล: ' . $e->getMessage()]);
        }
    }

    public function searchHisApi() {
        AuthMiddleware::checkRole(['Super Admin', 'Pharmacist', 'Doctor', 'Nurse']);
        header('Content-Type: application/json');
        
        $q = $_GET['q'] ?? '';
        
        if (empty($q)) {
            echo json_encode(['results' => []]);
            return;
        }

        try {
            $adapter = new \App\Services\HimproAdapter();
            $results = $adapter->searchDrugFromHIS($q);
            echo json_encode(['results' => $results]);
        } catch (\Exception $e) {
            echo json_encode(['results' => []]);
        }
    }

    public function deleteApi() {
        AuthMiddleware::checkRole(['Super Admin']);
        header('Content-Type: application/json');

        $data = json_decode(file_get_contents('php://input'), true);
        $drugId = (int)($data['id'] ?? 0);

        if (!$drugId) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ไม่พบรหัสรายการยา']);
            return;
        }

        $pdo = Database::getInstance()->getConnection();

        try {
            // Check if drug is currently used in any injection cards
            $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM injection_cards WHERE drug_id = :id");
            $stmtCheck->execute(['id' => $drugId]);
            $usedCount = (int)$stmtCheck->fetchColumn();

            if ($usedCount > 0) {
                // If in use, deactivate instead of hard delete to preserve foreign keys
                $stmtUpdate = $pdo->prepare("UPDATE drug_injection_master SET status = 'INACTIVE', updated_at = NOW() WHERE id = :id");
                $stmtUpdate->execute(['id' => $drugId]);

                $this->logAudit($_SESSION['user_id'], $_SESSION['username'], 'DEACTIVATE_DRUG_MASTER', 'DRUG_MASTER', $drugId);
                echo json_encode(['success' => true, 'message' => 'เนื่องจากยานี้มีประวัติการออกบัตรฉีดยาในระบบ จึงเปลี่ยนสถานะเป็น INACTIVE']);
            } else {
                // Hard delete
                $stmtDel = $pdo->prepare("DELETE FROM drug_injection_master WHERE id = :id");
                $stmtDel->execute(['id' => $drugId]);

                $this->logAudit($_SESSION['user_id'], $_SESSION['username'], 'DELETE_DRUG_MASTER', 'DRUG_MASTER', $drugId);
                echo json_encode(['success' => true, 'message' => 'ลบรายการยาฉีดเรียบร้อยแล้ว']);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'เกิดข้อผิดพลาดในการลบข้อมูล: ' . $e->getMessage()]);
        }
    }

    private function logAudit($userId, $username, $action, $module, $recordId = null) {
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO audit_logs (user_id, username, action, module, record_id, ip_address, user_agent) 
            VALUES (:uid, :uname, :action, :module, :rec_id, :ip, :ua)
        ");
        $stmt->execute([
            'uid' => $userId,
            'uname' => $username,
            'action' => $action,
            'module' => $module,
            'rec_id' => $recordId,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            'ua' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    }
}
