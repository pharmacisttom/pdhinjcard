<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\AuditLog;

class ProfileController extends Controller {
    
    public function index() {
        $this->requireAuth();
        
        $userModel = new User();
        $user = $userModel->findByUsername($_SESSION['user']['username']);
        
        $this->render('users/profile', [
            'title' => 'โปรไฟล์ของฉัน',
            'user' => $user
        ]);
    }

    public function updatePasswordApi() {
        $this->requireAuth();
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid method']);
            return;
        }

        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            echo json_encode(['success' => false, 'message' => 'กรุณากรอกข้อมูลให้ครบถ้วน']);
            return;
        }

        if ($new_password !== $confirm_password) {
            echo json_encode(['success' => false, 'message' => 'รหัสผ่านใหม่ไม่ตรงกัน']);
            return;
        }

        $userModel = new User();
        $user = $userModel->findByUsername($_SESSION['user']['username']);

        if (!password_verify($current_password, $user['password_hash'])) {
            echo json_encode(['success' => false, 'message' => 'รหัสผ่านปัจจุบันไม่ถูกต้อง']);
            return;
        }

        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $db = \App\Core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $stmt->execute([$new_hash, $user['id']]);

        // Log action
        $audit = new AuditLog();
        $audit->log($_SESSION['user']['id'], $_SESSION['user']['username'], 'UPDATE_PASSWORD', 'Profile', $user['id']);

        echo json_encode(['success' => true, 'message' => 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว']);
    }
}
