<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Core\Database;
use PDO;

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

        $roles = $pdo->query("SELECT * FROM roles ORDER BY id ASC")->fetchAll();
        $departments = $pdo->query("SELECT * FROM departments ORDER BY name ASC")->fetchAll();
        
        $title = "จัดการผู้ใช้งานระบบ - PDH Injection Card";
        $activeMenu = "users";
        
        ob_start();
        require __DIR__ . '/../../views/users/index.php';
        $content = ob_get_clean();
        
        require __DIR__ . '/../../views/layouts/main.php';
    }

    public function saveApi() {
        AuthMiddleware::checkRole(['Super Admin']);
        header('Content-Type: application/json');

        $data = json_decode(file_get_contents('php://input'), true);
        
        $userId = !empty($data['id']) ? (int)$data['id'] : null;
        $username = trim($data['username'] ?? '');
        $fullname = trim($data['fullname'] ?? '');
        $password = $data['password'] ?? '';
        $roleId = (int)($data['role_id'] ?? 3);
        $departmentId = !empty($data['department_id']) ? (int)$data['department_id'] : null;
        $license = trim($data['professional_license'] ?? '');
        $status = in_array($data['status'] ?? '', ['ACTIVE', 'INACTIVE']) ? $data['status'] : 'ACTIVE';

        if (empty($username) || empty($fullname)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'กรุณากรอกชื่อผู้ใช้งานและชื่อ-สกุล']);
            return;
        }

        $pdo = Database::getInstance()->getConnection();

        try {
            if ($userId) {
                // Check if username taken by another user
                $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :username AND id != :id");
                $stmtCheck->execute(['username' => $username, 'id' => $userId]);
                if ($stmtCheck->fetchColumn() > 0) {
                    echo json_encode(['success' => false, 'message' => 'ชื่อผู้ใช้งานนี้มีผู้อื่นใช้งานแล้ว']);
                    return;
                }

                // Update
                if (!empty($password)) {
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("
                        UPDATE users SET 
                        username = :username, fullname = :fullname, password_hash = :pwd,
                        role_id = :role_id, department_id = :dept_id, professional_license = :license,
                        status = :status, updated_at = NOW()
                        WHERE id = :id
                    ");
                    $stmt->execute([
                        'username' => $username,
                        'fullname' => $fullname,
                        'pwd' => $passwordHash,
                        'role_id' => $roleId,
                        'dept_id' => $departmentId,
                        'license' => $license ?: null,
                        'status' => $status,
                        'id' => $userId
                    ]);
                } else {
                    $stmt = $pdo->prepare("
                        UPDATE users SET 
                        username = :username, fullname = :fullname,
                        role_id = :role_id, department_id = :dept_id, professional_license = :license,
                        status = :status, updated_at = NOW()
                        WHERE id = :id
                    ");
                    $stmt->execute([
                        'username' => $username,
                        'fullname' => $fullname,
                        'role_id' => $roleId,
                        'dept_id' => $departmentId,
                        'license' => $license ?: null,
                        'status' => $status,
                        'id' => $userId
                    ]);
                }

                $this->logAudit($_SESSION['user_id'], $_SESSION['username'], 'UPDATE_USER', 'USERS', $userId);
                echo json_encode(['success' => true, 'message' => 'อัปเดตข้อมูลผู้ใช้งานเรียบร้อยแล้ว']);
            } else {
                // Create New User
                if (empty($password)) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'กรุณากำหนดรหัสผ่านสำหรับผู้ใช้งานใหม่']);
                    return;
                }

                // Check username exists
                $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :username");
                $stmtCheck->execute(['username' => $username]);
                if ($stmtCheck->fetchColumn() > 0) {
                    echo json_encode(['success' => false, 'message' => 'ชื่อผู้ใช้งานนี้มีในระบบแล้ว']);
                    return;
                }

                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("
                    INSERT INTO users (username, fullname, password_hash, role_id, department_id, professional_license, status, created_at)
                    VALUES (:username, :fullname, :pwd, :role_id, :dept_id, :license, :status, NOW())
                ");
                $stmt->execute([
                    'username' => $username,
                    'fullname' => $fullname,
                    'pwd' => $passwordHash,
                    'role_id' => $roleId,
                    'dept_id' => $departmentId,
                    'license' => $license ?: null,
                    'status' => $status
                ]);

                $newId = $pdo->lastInsertId();
                $this->logAudit($_SESSION['user_id'], $_SESSION['username'], 'CREATE_USER', 'USERS', $newId);
                echo json_encode(['success' => true, 'message' => 'เพิ่มผู้ใช้งานใหม่เรียบร้อยแล้ว']);
            }
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'เกิดข้อผิดพลาดในระบบฐานข้อมูล: ' . $e->getMessage()]);
        }
    }

    public function deleteApi() {
        AuthMiddleware::checkRole(['Super Admin']);
        header('Content-Type: application/json');

        $data = json_decode(file_get_contents('php://input'), true);
        $userId = (int)($data['id'] ?? 0);

        if ($userId === (int)$_SESSION['user_id']) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ไม่สามารถลบหรือระงับบัญชีของตนเองได้']);
            return;
        }

        $pdo = Database::getInstance()->getConnection();
        
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
            $stmt->execute(['id' => $userId]);

            $this->logAudit($_SESSION['user_id'], $_SESSION['username'], 'DELETE_USER', 'USERS', $userId);
            echo json_encode(['success' => true, 'message' => 'ลบผู้ใช้งานเรียบร้อยแล้ว']);
        } catch (\Exception $e) {
            // If constraint prevents deletion, deactivate instead
            $stmt = $pdo->prepare("UPDATE users SET status = 'INACTIVE' WHERE id = :id");
            $stmt->execute(['id' => $userId]);

            $this->logAudit($_SESSION['user_id'], $_SESSION['username'], 'DEACTIVATE_USER', 'USERS', $userId);
            echo json_encode(['success' => true, 'message' => 'ผู้ใช้นี้มีประวัติในระบบ จึงเปลี่ยนสถานะเป็น INACTIVE แทน']);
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
