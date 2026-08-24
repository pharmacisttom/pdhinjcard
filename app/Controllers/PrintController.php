<?php

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Core\Database;
use mPDF;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class PrintController {
    
    public function indexPage() {
        AuthMiddleware::check();
        
        $pdo = Database::getInstance()->getConnection();
        $stmt = $pdo->query("
            SELECT c.*, 
                   (SELECT COUNT(*) FROM injection_schedules s WHERE s.card_id = c.id AND s.status = 'COMPLETED') as completed_doses
            FROM injection_cards c
            ORDER BY c.created_at DESC
        ");
        $allCards = $stmt->fetchAll();

        $title = "ศูนย์พิมพ์บัตรฉีดยา - PDH Injection Card";
        $activeMenu = "print_card";
        
        ob_start();
        require __DIR__ . '/../../views/print/index.php';
        $content = ob_get_clean();
        
        require __DIR__ . '/../../views/layouts/main.php';
    }

    public function printCard($id) {
        AuthMiddleware::checkRole(['Super Admin', 'Pharmacist', 'Nurse', 'Doctor']);
        
        $pdo = Database::getInstance()->getConnection();
        
        // Get Card Info
        $stmtCard = $pdo->prepare("
            SELECT c.*, d.storage_instruction, d.patient_instruction, d.preparation_instruction, d.warning_instruction, d.administration_instruction, d.reference_link
            FROM injection_cards c
            JOIN drug_injection_master d ON c.drug_id = d.id
            WHERE c.id = :id
        ");
        $stmtCard->execute(['id' => $id]);
        $card = $stmtCard->fetch();
        
        if (!$card) {
            echo "Card not found.";
            return;
        }
        
        // Get Schedules
        $stmtSched = $pdo->prepare("SELECT * FROM injection_schedules WHERE card_id = :id ORDER BY sequence_no ASC, appointment_date ASC");
        $stmtSched->execute(['id' => $id]);
        $schedules = $stmtSched->fetchAll();

        // Get Drug Allergies from HIS Himpro (Server 251 pt.ptallergy)
        $allergies = [];
        try {
            $himpro = new \App\Services\HimproAdapter();
            $allergies = $himpro->getDrugAllergy($card['hn']);
        } catch (\Exception $e) {
            $allergies = [];
        }

        // Generate QR Code URL for Drug Mixing / Reference Link
        $config = require __DIR__ . '/../../config/app.php';
        $mixingUrl = !empty($card['reference_link']) 
            ? trim($card['reference_link']) 
            : ($config['base_url'] . "/pdhinjcard/drug?id=" . $card['drug_id']);
        
        $options = new QROptions([
            'outputType'    => \chillerlan\QRCode\Output\QRMarkupSVG::class,
            'eccLevel'      => \chillerlan\QRCode\Common\EccLevel::M,
            'addQuietzone'  => true,
            'quietzoneSize' => 2,
        ]);
        $qrcode = (new QRCode($options))->render($mixingUrl);
        $refQrcode = $qrcode;

        // Load View
        ob_start();
        require __DIR__ . '/../../views/pdf/a5_card.php';
        $html = ob_get_clean();

        // Generate PDF
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A5-P',
            'default_font_size' => 9,
            'default_font' => 'garuda',
            'margin_left' => 6,
            'margin_right' => 6,
            'margin_top' => 6,
            'margin_bottom' => 6,
            'margin_header' => 0,
            'margin_footer' => 0,
        ]);
        $mpdf->SetTitle('บัตรนัดฉีดยา - ' . $card['hn']);
        $mpdf->WriteHTML($html);
        $mpdf->Output('InjectionCard_' . $card['card_no'] . '.pdf', \Mpdf\Output\Destination::INLINE);
    }
}
