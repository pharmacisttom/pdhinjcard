<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Core\Database;

class AuditLogController {
    
    public function index() {
        AuthMiddleware::checkRole(['Super Admin']);
        
        $pdo = Database::getInstance()->getConnection();
        
        $stmt = $pdo->query("
            SELECT * FROM audit_logs 
            ORDER BY created_at DESC 
            LIMIT 500
        ");
        $logs = $stmt->fetchAll();
        
        $title = "Audit Log - PDH Injection Card";
        $activeMenu = "audit_log";
        
        ob_start();
        require __DIR__ . '/../../views/audit_log/index.php';
        $content = ob_get_clean();
        
        require __DIR__ . '/../../views/layouts/main.php';
    }
}
