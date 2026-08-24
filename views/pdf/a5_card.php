<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'garuda', sans-serif; font-size: 11pt; color: #333; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .title { font-size: 16pt; font-weight: bold; margin-bottom: 5px; }
        .subtitle { font-size: 12pt; margin-bottom: 15px; }
        .info-box { border: 1px solid #000; padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .info-row { margin-bottom: 5px; }
        table.sched-table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.sched-table th, table.sched-table td { border: 1px solid #000; padding: 5px; text-align: center; font-size: 10pt; }
        table.sched-table th { background-color: #f0f0f0; }
        .footer { margin-top: 20px; font-size: 9pt; }
        .qr-box { float: right; width: 80px; height: 80px; }
        .page-break { page-break-before: always; }
        
        /* Back page styles */
        .instruction-section { margin-bottom: 10px; }
        .instruction-title { font-weight: bold; background-color: #f0f0f0; padding: 3px 5px; margin-bottom: 5px; border-left: 3px solid #0d6efd; }
        .instruction-content { padding-left: 10px; font-size: 10pt; line-height: 1.4; }
    </style>
</head>
<body>

    <!-- FRONT PAGE -->
    <div class="text-center">
        <?php 
            $logoPath = realpath(__DIR__ . '/../../public/img/pdh.png'); 
            if(file_exists($logoPath)):
        ?>
        <img src="<?= $logoPath ?>" height="60" style="margin-bottom: 10px;">
        <?php endif; ?>
        <div class="title">โรงพยาบาลปลวกแดง</div>
        <div class="subtitle">บัตรนัดฉีดยา (Injection Appointment Card)</div>
    </div>

    <div class="info-box">
        <table width="100%">
            <tr>
                <td width="60%"><b>HN:</b> <?= htmlspecialchars($card['hn']) ?></td>
                <td width="40%" class="text-right"><b>Card No:</b> <?= htmlspecialchars($card['card_no']) ?></td>
            </tr>
            <tr>
                <td colspan="2"><b>ชื่อผู้ป่วย:</b> <?= htmlspecialchars($card['patient_name']) ?></td>
            </tr>
            <tr>
                <td colspan="2"><b>ยาที่ฉีด:</b> <?= htmlspecialchars($card['drug_name']) ?> (<?= htmlspecialchars($card['strength']) ?>)</td>
            </tr>
            <tr>
                <td><b>ขนาดยา:</b> <?= htmlspecialchars($card['dose']) ?> <?= htmlspecialchars($card['dose_unit']) ?></td>
                <td><b>วิธีฉีด:</b> <?= htmlspecialchars($card['route']) ?></td>
            </tr>
        </table>
    </div>

    <table class="sched-table">
        <thead>
            <tr>
                <th width="10%">ครั้งที่</th>
                <th width="25%">วันที่นัด</th>
                <th width="15%">เวลา</th>
                <th width="20%">Dose</th>
                <th width="15%">Route</th>
                <th width="15%">ผู้ฉีด</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($schedules as $index => $s): ?>
            <tr>
                <td><?= $s['sequence_no'] ?></td>
                <td><?= date('d/m/Y', strtotime($s['appointment_date'])) ?></td>
                <td><?= substr($s['appointment_time'], 0, 5) ?></td>
                <td><?= htmlspecialchars($s['planned_dose']) ?> <?= htmlspecialchars($s['dose_unit']) ?></td>
                <td><?= htmlspecialchars($s['route']) ?></td>
                <td></td> <!-- Blank for signature/stamp -->
            </tr>
            <?php 
                // Break if more than 14 rows to fit on A5 front page
                if ($index >= 13) break;
            ?>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <div class="qr-box">
            <img src="<?= $qrcode ?>" width="80" height="80" alt="QR Code">
        </div>
        <div>
            <b>วันที่ออกบัตร:</b> <?= date('d/m/Y') ?><br>
            <b>แพทย์ผู้สั่ง:</b> <?= htmlspecialchars($card['doctor_name'] ?: '-') ?><br>
            <br>
            <i>* กรุณานำบัตรนี้มาด้วยทุกครั้งที่มารับบริการ</i>
        </div>
    </div>

    <!-- BACK PAGE -->
    <div class="page-break"></div>

    <div class="text-center mb-3">
        <div class="title">คำแนะนำการปฏิบัติตัว</div>
        <div class="subtitle">ยา: <?= htmlspecialchars($card['drug_name']) ?></div>
    </div>

    <?php if(!empty($card['storage_instruction'])): ?>
    <div class="instruction-section">
        <div class="instruction-title">การเก็บรักษายา (กรณีนำยากลับ)</div>
        <div class="instruction-content"><?= nl2br(htmlspecialchars($card['storage_instruction'])) ?></div>
    </div>
    <?php endif; ?>

    <?php if(!empty($card['preparation_instruction'])): ?>
    <div class="instruction-section">
        <div class="instruction-title">การเตรียมยา (สำหรับบุคลากร)</div>
        <div class="instruction-content"><?= nl2br(htmlspecialchars($card['preparation_instruction'])) ?></div>
    </div>
    <?php endif; ?>

    <?php if(!empty($card['administration_instruction'])): ?>
    <div class="instruction-section">
        <div class="instruction-title">วิธีบริหารยา (สำหรับบุคลากร)</div>
        <div class="instruction-content"><?= nl2br(htmlspecialchars($card['administration_instruction'])) ?></div>
    </div>
    <?php endif; ?>

    <?php if(!empty($card['warning_instruction'])): ?>
    <div class="instruction-section">
        <div class="instruction-title">ข้อควรระวัง</div>
        <div class="instruction-content"><?= nl2br(htmlspecialchars($card['warning_instruction'])) ?></div>
    </div>
    <?php endif; ?>

    <?php if(!empty($card['patient_instruction'])): ?>
    <div class="instruction-section">
        <div class="instruction-title">คำแนะนำสำหรับผู้ป่วยหลังฉีด</div>
        <div class="instruction-content"><?= nl2br(htmlspecialchars($card['patient_instruction'])) ?></div>
    </div>
    <?php endif; ?>
    
    <?php if(!empty($refQrcode)): ?>
    <div class="text-center" style="margin-top: 30px;">
        <div>สแกนข้อมูลการจ่ายยา / อ้างอิง</div>
        <img src="<?= $refQrcode ?>" width="100" height="100" alt="Reference QR Code">
    </div>
    <?php endif; ?>

</body>
</html>
