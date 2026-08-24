<?php

namespace App\Controllers;

use App\Models\User;
use App\Core\Database;

class AuthController {
    
    public function loginForm() {
        // If already logged in, redirect to dashboard
        if (isset($_SESSION['user_id'])) {
            header("Location: " . url('/dashboard'));
            exit;
        }
        
        $error = $_SESSION['error'] ?? null;
        $success = $_SESSION['success'] ?? null;
        unset($_SESSION['error'], $_SESSION['success']);
        
        require __DIR__ . '/../../views/users/login.php';
    }

    public function pdpaPage() {
        $title = "ประกาศคุ้มครองข้อมูลส่วนบุคคล (PDPA) - โรงพยาบาลปลวกแดง";
        $activeMenu = "";

        if (isset($_SESSION['user_id'])) {
            ob_start();
            require __DIR__ . '/../../views/legal/pdpa.php';
            $content = ob_get_clean();
            require __DIR__ . '/../../views/layouts/main.php';
        } else {
            // Standalone view if not logged in
            ob_start();
            require __DIR__ . '/../../views/legal/pdpa.php';
            $content = ob_get_clean();
            ?>
            <!DOCTYPE html>
            <html lang="th">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title><?= $title ?></title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
                <link href="/pdhinjcard/public/assets/css/style.css" rel="stylesheet">
            </head>
            <body class="bg-light py-4">
                <div class="container">
                    <div class="text-center mb-4">
                        <a href="<?= url('/login') ?>" class="btn btn-outline-primary btn-sm"><i class="fas fa-arrow-left me-1"></i> กลับหน้าเข้าสู่ระบบ</a>
                    </div>
                    <?= $content ?>
                </div>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <?= $extraJs ?? '' ?>
            </body>
            </html>
            <?php
        }
    }

    public function login() {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $_SESSION['error'] = 'กรุณากรอกชื่อผู้ใช้งานและรหัสผ่าน';
            header("Location: " . url('/login'));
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

            header("Location: " . url('/dashboard'));
            exit;
        } else {
            $_SESSION['error'] = 'ชื่อผู้ใช้งานหรือรหัสผ่านไม่ถูกต้อง หรือบัญชียังไม่เปิดใช้งาน';
            header("Location: " . url('/login'));
            exit;
        }
    }

    public function registerForm() {
        if (isset($_SESSION['user_id'])) {
            header("Location: " . url('/dashboard'));
            exit;
        }

        $pdo = Database::getInstance()->getConnection();
        $roles = $pdo->query("SELECT * FROM roles WHERE name != 'Super Admin' ORDER BY id ASC")->fetchAll();
        $departments = $pdo->query("SELECT * FROM departments ORDER BY name ASC")->fetchAll();

        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);

        require __DIR__ . '/../../views/users/register.php';
    }

    public function register() {
        $username = trim($_POST['username'] ?? '');
        $fullname = trim($_POST['fullname'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $roleId = (int)($_POST['role_id'] ?? 3); // Default Nurse
        $departmentId = !empty($_POST['department_id']) ? (int)$_POST['department_id'] : null;
        $license = trim($_POST['professional_license'] ?? '');

        if (empty($username) || empty($fullname) || empty($password)) {
            $_SESSION['error'] = 'กรุณากรอกข้อมูลที่จำเป็นให้ครบถ้วน';
            header("Location: " . url('/register'));
            exit;
        }

        if ($password !== $confirmPassword) {
            $_SESSION['error'] = 'รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน';
            header("Location: " . url('/register'));
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['error'] = 'รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร';
            header("Location: " . url('/register'));
            exit;
        }

        $pdo = Database::getInstance()->getConnection();

        // Check if username already exists
        $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :username");
        $stmtCheck->execute(['username' => $username]);
        if ($stmtCheck->fetchColumn() > 0) {
            $_SESSION['error'] = 'ชื่อผู้ใช้งานนี้ถูกใช้งานแล้ว กรุณาเลือกชื่ออื่น';
            header("Location: " . url('/register'));
            exit;
        }

        // Insert new user
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("
            INSERT INTO users (username, fullname, password_hash, role_id, department_id, professional_license, status, created_at)
            VALUES (:username, :fullname, :password_hash, :role_id, :department_id, :license, 'ACTIVE', NOW())
        ");
        $stmt->execute([
            'username' => $username,
            'fullname' => $fullname,
            'password_hash' => $passwordHash,
            'role_id' => $roleId,
            'department_id' => $departmentId,
            'license' => $license ?: null
        ]);

        $newUserId = $pdo->lastInsertId();
        $this->logAudit($newUserId, $username, 'REGISTER', 'AUTH');

        $_SESSION['success'] = 'ลงทะเบียนสำเร็จ! กรุณาเข้าสู่ระบบด้วยชื่อผู้ใช้และรหัสผ่านของคุณ';
        header("Location: " . url('/login'));
        exit;
    }

    public function logout() {
        if (isset($_SESSION['user_id'])) {
            $this->logAudit($_SESSION['user_id'], $_SESSION['username'], 'LOGOUT', 'AUTH');
        }
        session_destroy();
        header("Location: " . url('/login'));
        exit;
    }

    private function logAudit($userId, $username, $action, $module) {
        $pdo = Database::getInstance()->getConnection();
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
