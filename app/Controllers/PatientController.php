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
            echo json_encode(['results' => []]);
            exit;
        }

        $himpro = new HimproAdapter();
        $patients = $himpro->searchPatient($keyword);

        $results = array_map(function($p) {
            return [
                'id' => $p['hn'],
                'text' => $p['hn'] . ' - ' . ($p['prefix'] ?? '') . $p['fname'] . ' ' . $p['lname']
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
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => 'Patient not found']);
            exit;
        }

        $allergy = $himpro->getDrugAllergy($hn);
        
        // Mask CID: 1-XXXX-XXXXX-XX-X
        $cid = $patient['cid'] ?? '';
        if (strlen($cid) == 13) {
            $maskedCid = substr($cid, 0, 1) . '-XXXX-XXXXX-' . substr($cid, 10, 2) . '-' . substr($cid, 12, 1);
        } else {
            $maskedCid = $cid ?: 'ไม่มีข้อมูล';
        }

        // Calculate Age
        $age = '';
        if (!empty($patient['dob'])) {
            try {
                $dob = new \DateTime($patient['dob']);
                $now = new \DateTime();
                $age = $now->diff($dob)->y . ' ปี';
            } catch (\Exception $e) {
                $age = '-';
            }
        }

        // Check if there are active injection cards
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM injection_cards WHERE hn = :hn AND status = 'ACTIVE'");
        $stmt->execute(['hn' => $hn]);
        $activeCardsCount = (int)$stmt->fetchColumn();

        $allergiesList = [];
        if (is_array($allergy)) {
            $allergiesList = $allergy;
        } elseif (!empty($allergy)) {
            $allergiesList = [$allergy];
        }

        $fullname = ($patient['prefix'] ?? '') . ($patient['fname'] ?? '') . ' ' . ($patient['lname'] ?? '');

        $patientData = [
            'hn' => $patient['hn'],
            'cid' => $patient['cid'] ?? '',
            'cid_masked' => $maskedCid,
            'prefix' => $patient['prefix'] ?? '',
            'fname' => $patient['fname'] ?? '',
            'lname' => $patient['lname'] ?? '',
            'fullname' => $fullname,
            'dob' => $patient['dob'] ?? '',
            'age' => $age,
            'phone' => $patient['phone'] ?: 'ไม่มีข้อมูล',
            'allergies' => $allergiesList,
            'allergy' => $allergy,
            'active_cards' => $activeCardsCount,
            'active_cards_count' => $activeCardsCount
        ];

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $patientData,
            // direct fields for fallback
            'hn' => $patient['hn'],
            'cid' => $patient['cid'] ?? '',
            'cid_masked' => $maskedCid,
            'prefix' => $patient['prefix'] ?? '',
            'fname' => $patient['fname'] ?? '',
            'lname' => $patient['lname'] ?? '',
            'fullname' => $fullname,
            'dob' => $patient['dob'] ?? '',
            'age' => $age,
            'phone' => $patient['phone'] ?: 'ไม่มีข้อมูล',
            'allergies' => $allergiesList,
            'allergy' => $allergy,
            'active_cards' => $activeCardsCount,
            'active_cards_count' => $activeCardsCount
        ]);
    }

    public function getPatientCardsApi($hn) {
        AuthMiddleware::check();
        
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->prepare("
            SELECT c.*, 
                   (SELECT COUNT(*) FROM injection_schedules s WHERE s.card_id = c.id AND s.status = 'COMPLETED') as completed_doses
            FROM injection_cards c
            WHERE c.hn = :hn
            ORDER BY c.created_at DESC
        ");
        $stmt->execute(['hn' => $hn]);
        $cards = $stmt->fetchAll();
        
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'data' => $cards,
            'results' => $cards
        ]);
    }
}
