<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Core\Database;
use PDO;

class SystemSettingsController {
    
    public function saveApi() {
        AuthMiddleware::checkRole(['Super Admin']); // Only Super Admin can change settings
        header('Content-Type: application/json');
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        $pdo = Database::getInstance()->getConnection();
        
        try {
            $pdo->beginTransaction();
            
            $stmt = $pdo->prepare("
                INSERT INTO system_settings (setting_key, setting_value, description) 
                VALUES (:key, :val, :desc)
                ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
            ");
            
            if (isset($data['system_version'])) {
                $stmt->execute([
                    'key' => 'system_version',
                    'val' => $data['system_version'],
                    'desc' => 'System Version Number'
                ]);
            }
            
            if (isset($data['developer_name'])) {
                $stmt->execute([
                    'key' => 'developer_name',
                    'val' => $data['developer_name'],
                    'desc' => 'Developer or IT Team Name'
                ]);
            }

            // Audit Log
            $stmtAudit = $pdo->prepare("INSERT INTO audit_logs (user_id, username, action, module, ip_address) VALUES (?, ?, ?, ?, ?)");
            $stmtAudit->execute([$_SESSION['user_id'], $_SESSION['username'], 'UPDATE_SETTINGS', 'SYSTEM', $_SERVER['REMOTE_ADDR']]);

            $pdo->commit();
            echo json_encode(['success' => true]);

        } catch (\Exception $e) {
            $pdo->rollBack();
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
