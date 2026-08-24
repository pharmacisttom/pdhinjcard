<?php

namespace App\Middleware;

class AuthMiddleware {
    public static function check() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /pdhinjcard/index.php?r=/login");
            exit;
        }
    }

    public static function checkRole($allowedRoles) {
        self::check();
        
        $userRole = $_SESSION['role_name'] ?? '';
        if (!in_array($userRole, $allowedRoles) && $userRole !== 'Super Admin') {
            http_response_code(403);
            echo "403 Forbidden - คุณไม่มีสิทธิ์เข้าถึงหน้านี้";
            exit;
        }
    }
}
