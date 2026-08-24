<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Services\HimproAdapter;
use App\Core\Database;

class PatientController {
    
    public function searchPage() {
        AuthMiddleware::check();
        
        $title = "ค้นหาผู้ป่วย - PDH Injection Card";
        $activeMenu = "search";
        
        ob_start();
        require __DIR__ . '/../../views/patients/search.php';
        $content = ob_get_clean();
        
        require __DIR__ . '/../../views/layouts/main.php';
    }

    public function searchApi() {
        AuthMiddleware::check();
        
        $keyword = $_GET['q'] ?? '';
        
        if (empty($keyword)) {
            echo json_encode([]);
            exit;
        }

        $himpro = new HimproAdapter();
        $patients = $himpro->searchPatient($keyword);

        $results = array_map(function($p) {
            return [
                'id' => $p['hn'],
                'text' => $p['hn'] . ' - ' . $p['prefix'] . $p['fname'] . ' ' . $p['lname']
            ];
        }, $patients);

        header('Content-Type: application/json');
        echo json_encode(['results' => $results]);
    }

    public function getPatientApi($hn) {
        AuthMiddleware::check();
        
        $himpro = new HimproAdapter();
        $patient = $himpro->getPatientByHN($hn);
        
        if (!$patient) {
            http_response_code(404);
            echo json_encode(['error' => 'Patient not found']);
            exit;
        }

        $allergy = $himpro->getDrugAllergy($hn);
        
        // Mask CID: 1-XXXX-XXXXX-XX-X
        $cid = $patient['cid'];
        if (strlen($cid) == 13) {
            $maskedCid = substr($cid, 0, 1) . '-XXXX-XXXXX-' . substr($cid, 10, 2) . '-' . substr($cid, 12, 1);
        } else {
            $maskedCid = 'ไม่มีข้อมูล';
        }

        // Calculate Age
        $age = '';
        if ($patient['dob']) {
            $dob = new \DateTime($patient['dob']);
            $now = new \DateTime();
            $age = $now->diff($dob)->y . ' ปี';
        }

        // Check if there are active injection cards
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM injection_cards WHERE hn = :hn AND status = 'ACTIVE'");
        $stmt->execute(['hn' => $hn]);
        $activeCardsCount = $stmt->fetchColumn();

        header('Content-Type: application/json');
        echo json_encode([
            'hn' => $patient['hn'],
            'cid_masked' => $maskedCid,
            'fullname' => $patient['prefix'] . $patient['fname'] . ' ' . $patient['lname'],
            'dob' => $patient['dob'],
            'age' => $age,
            'phone' => $patient['phone'] ?: 'ไม่มีข้อมูล',
            'allergy' => $allergy,
            'active_cards_count' => $activeCardsCount
        ]);
    }

    public function getPatientCardsApi($hn) {
        AuthMiddleware::check();
        
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare("
            SELECT id, card_no, drug_name, strength, route, start_date, total_doses, status, created_at
            FROM injection_cards
            WHERE hn = :hn
            ORDER BY created_at DESC
        ");
        $stmt->execute(['hn' => $hn]);
        $cards = $stmt->fetchAll();
        
        header('Content-Type: application/json');
        echo json_encode($cards);
    }
}
