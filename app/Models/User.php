<?php

namespace App\Models;

use App\Core\Database;

class User {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function findByUsername($username) {
        $stmt = $this->pdo->prepare("
            SELECT u.*, r.name as role_name 
            FROM users u
            JOIN roles r ON u.role_id = r.id
            WHERE u.username = :username AND u.status = 'ACTIVE'
            LIMIT 1
        ");
        $stmt->execute(['username' => $username]);
        return $stmt->fetch();
    }

    public function updateLastLogin($id) {
        $stmt = $this->pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
