<?php

namespace App\Controllers;

use App\Models\User;

class AuthController {
    
    public function loginForm() {
        // If already logged in, redirect to dashboard
        if (isset($_SESSION['user_id'])) {
            header("Location: /pdhinjcard/");
            exit;
        }
        
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        
        require __DIR__ . '/../../views/users/login.php';
    }

    public function login() {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $_SESSION['error'] = 'กรุณากรอกชื่อผู้ใช้งานและรหัสผ่าน';
            header("Location: /pdhinjcard/login");
            exit;
        }

        $userModel = new User();
        $user = $userModel->findByUsername($username);

        if ($user && password_verify($password, $user['password_hash'])) {
            // Login success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role_id'] = $user['role_id'];
            $_SESSION['role_name'] = $user['role_name'];
            
            $userModel->updateLastLogin($user['id']);
            
            // Log audit
            $this->logAudit($user['id'], $user['username'], 'LOGIN', 'AUTH');

            header("Location: /pdhinjcard/");
            exit;
        } else {
            $_SESSION['error'] = 'ชื่อผู้ใช้งานหรือรหัสผ่านไม่ถูกต้อง';
            header("Location: /pdhinjcard/login");
            exit;
        }
    }

    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->logAudit($_SESSION['user_id'], $_SESSION['username'], 'LOGOUT', 'AUTH');
        }
        session_destroy();
        header("Location: /pdhinjcard/login");
        exit;
    }

    private function logAudit($userId, $username, $action, $module) {
        $pdo = \App\Core\Database::getInstance()->getConnection();
        $stmt = $pdo->prepare("
            INSERT INTO audit_logs (user_id, username, action, module, ip_address, user_agent) 
            VALUES (:uid, :uname, :action, :module, :ip, :ua)
        ");
        $stmt->execute([
            'uid' => $userId,
            'uname' => $username,
            'action' => $action,
            'module' => $module,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            'ua' => $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    }
}
