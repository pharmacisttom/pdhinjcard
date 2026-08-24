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
        
        $title = "พิมพ์บัตรฉีดยา - PDH Injection Card";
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

        // Generate QR Code URL
        $config = require __DIR__ . '/../../config/app.php';
        $qrUrl = $config['base_url'] . "/pdhinjcard/injection/record?card_no=" . $card['card_no'];
        
        $options = new QROptions([
            'version'      => 5,
            'outputType'   => \chillerlan\QRCode\Output\QRMarkupSVG::class,
            'eccLevel'     => \chillerlan\QRCode\Common\EccLevel::L,
        ]);
        $qrcode = (new QRCode($options))->render($qrUrl);
        
        $refQrcode = null;
        if (!empty($card['reference_link'])) {
            $refQrcode = (new QRCode($options))->render($card['reference_link']);
        }

        // Load View
        ob_start();
        require __DIR__ . '/../../views/pdf/a5_card.php';
        $html = ob_get_clean();

        // Generate PDF
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A5-P',
            'default_font_size' => 10,
            'default_font' => 'garuda',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 10,
            'margin_header' => 5,
            'margin_footer' => 5,
        ]);
        $mpdf->SetTitle('บัตรนัดฉีดยา - ' . $card['hn']);
        $mpdf->WriteHTML($html);
        $mpdf->Output('InjectionCard_' . $card['card_no'] . '.pdf', \Mpdf\Output\Destination::INLINE);
    }
}
