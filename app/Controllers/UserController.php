<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Core\Database;

class UserController {
    
    public function index() {
        AuthMiddleware::checkRole(['Super Admin']);
        
        $pdo = Database::getInstance()->getConnection();
        
        $stmt = $pdo->query("
            SELECT u.*, r.name as role_name, d.name as department_name
            FROM users u
            JOIN roles r ON u.role_id = r.id
            LEFT JOIN departments d ON u.department_id = d.id
            ORDER BY u.id ASC
        ");
        $users = $stmt->fetchAll();
        
        $title = "ผู้ใช้งานระบบ - PDH Injection Card";
        $activeMenu = "users";
        
        ob_start();
        require __DIR__ . '/../../views/users/index.php';
        $content = ob_get_clean();
        
        require __DIR__ . '/../../views/layouts/main.php';
    }
}
