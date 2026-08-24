<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: 'garuda', sans-serif;
            font-size: 9pt;
            color: #1a1a1a;
            line-height: 1.25;
            margin: 0;
            padding: 0;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        
        /* Header */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #0284c7;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }
        .hospital-title {
            font-size: 13pt;
            font-weight: bold;
            color: #0369a1;
        }
        .card-subtitle {
            font-size: 10pt;
            font-weight: bold;
            color: #333;
        }

        /* Patient Info Box */
        .info-box {
            width: 100%;
            border: 1px solid #cbd5e1;
            background-color: #f8fafc;
            padding: 5px 8px;
            border-radius: 4px;
            margin-bottom: 6px;
            font-size: 8.5pt;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 1.5px 2px;
            vertical-align: top;
        }

        /* Schedule Table */
        table.sched-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        table.sched-table th, table.sched-table td {
            border: 1px solid #475569;
            padding: 2.5px 3px;
            text-align: center;
            font-size: 8pt;
        }
        table.sched-table th {
            background-color: #e2e8f0;
            font-weight: bold;
            color: #0f172a;
        }
        table.sched-table td.text-left {
            text-align: left;
            padding-left: 4px;
        }

        /* Instruction Box (Bottom Compact) */
        .instruction-box {
            width: 100%;
            border: 1px solid #cbd5e1;
            background-color: #f1f5f9;
            padding: 4px 6px;
            border-radius: 4px;
            margin-bottom: 4px;
            font-size: 7.5pt;
        }
        .instruction-table {
            width: 100%;
            border-collapse: collapse;
        }
        .instruction-table td {
            vertical-align: top;
            padding: 2px 4px;
        }
        .instruction-title {
            font-weight: bold;
            color: #0369a1;
            border-bottom: 1px solid #cbd5e1;
            margin-bottom: 2px;
            padding-bottom: 1px;
        }

        /* Footer */
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5pt;
            color: #475569;
            margin-top: 2px;
        }
        .qr-wrapper {
            display: inline-block;
            background: #ffffff;
            padding: 3px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
        }
        .qr-img {
            width: 68px;
            height: 68px;
            display: block;
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <table class="header-table">
        <tr>
            <td width="15%" class="text-left" style="vertical-align: middle;">
                <?php 
                    $logoPath = realpath(__DIR__ . '/../../public/img/pdh.png'); 
                    if(file_exists($logoPath)):
                ?>
                <img src="<?= $logoPath ?>" height="36">
                <?php endif; ?>
            </td>
            <td width="60%" class="text-center" style="vertical-align: middle;">
                <div class="hospital-title">โรงพยาบาลปลวกแดง</div>
                <div class="card-subtitle">บัตรนัดฉีดยา (Injection Appointment Card)</div>
            </td>
            <td width="25%" class="text-right" style="vertical-align: middle; font-size: 8pt;">
                <b>เลขที่บัตร:</b> <?= htmlspecialchars($card['card_no']) ?><br>
                <b>วันที่ออกบัตร:</b> <?= date('d/m/Y') ?>
            </td>
        </tr>
    </table>

    <!-- Patient & Prescription Info Box -->
    <div class="info-box">
        <table class="info-table">
            <tr>
                <td width="55%">
                    <b>ชื่อ-สกุล:</b> <?= htmlspecialchars($card['patient_name']) ?>
                </td>
                <td width="45%">
                    <b>HN:</b> <span style="font-family: monospace; font-weight: bold;"><?= htmlspecialchars($card['hn']) ?></span>
                    <?php if(!empty($card['doctor_name'])): ?>
                    | <b>แพทย์:</b> <?= htmlspecialchars($card['doctor_name']) ?>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td>
                    <b>ยาที่ฉีด:</b> <span style="color: #0369a1; font-weight: bold;"><?= htmlspecialchars($card['drug_name']) ?></span> (<?= htmlspecialchars($card['strength']) ?>)
                </td>
                <td>
                    <b>ขนาดยา:</b> <span style="font-weight: bold;"><?= htmlspecialchars($card['dose']) ?> <?= htmlspecialchars($card['dose_unit']) ?></span>
                    | <b>วิธีฉีด:</b> <span style="font-weight: bold;"><?= htmlspecialchars($card['route']) ?></span>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="border-top: 1px dashed #cbd5e1; padding-top: 2px; margin-top: 2px;">
                    <b>ประวัติแพ้ยา:</b>
                    <?php if (!empty($allergies)): ?>
                        <?php 
                            $algTexts = [];
                            foreach ($allergies as $alg) {
                                $txt = $alg['agent'] ?? $alg['name'] ?? '';
                                if (!empty($alg['symptom'])) {
                                    $txt .= ' (' . $alg['symptom'] . ')';
                                }
                                if (!empty($txt)) {
                                    $algTexts[] = $txt;
                                }
                            }
                        ?>
                        <span style="color: #dc2626; font-weight: bold;">
                            <?= htmlspecialchars(implode(', ', $algTexts)) ?>
                        </span>
                    <?php else: ?>
                        <span style="color: #059669; font-weight: normal;">
                            ปฏิเสธประวัติการแพ้ยา (No known drug allergy)
                        </span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php if(!empty($card['note'])): ?>
            <tr>
                <td colspan="2" style="color: #64748b;">
                    <b>หมายเหตุ:</b> <?= htmlspecialchars($card['note']) ?>
                </td>
            </tr>
            <?php endif; ?>
        </table>
    </div>

    <!-- Schedules Table -->
    <table class="sched-table">
        <thead>
            <tr>
                <th width="8%">ครั้ง</th>
                <th width="24%">วันที่นัด (ค.ศ. / พ.ศ.)</th>
                <th width="12%">เวลา</th>
                <th width="18%">ขนาดยา (Dose)</th>
                <th width="12%">วิธีฉีด</th>
                <th width="26%">ผู้ฉีด / ลายเซ็น / วันที่ฉีดจริง</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($schedules as $index => $s): ?>
            <?php
                $thYear = date('Y', strtotime($s['appointment_date'])) + 543;
                $dateFormatted = date('d/m/y', strtotime($s['appointment_date'])) . ' (' . date('d/m/', strtotime($s['appointment_date'])) . substr($thYear, 2) . ')';
                $isCompleted = ($s['status'] === 'COMPLETED');
            ?>
            <tr>
                <td><b><?= $s['sequence_no'] ?></b></td>
                <td><?= $dateFormatted ?></td>
                <td><?= substr($s['appointment_time'], 0, 5) ?> น.</td>
                <td><b><?= htmlspecialchars($s['planned_dose']) ?> <?= htmlspecialchars($s['dose_unit']) ?></b></td>
                <td><?= htmlspecialchars($s['route']) ?></td>
                <td>
                    <?php if($isCompleted): ?>
                        <span style="color: #059669; font-weight: bold;">ฉีดแล้ว (<?= htmlspecialchars($s['administered_by_name'] ?? 'จนท.') ?>)</span>
                    <?php else: ?>
                        &nbsp;
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Compact Instructions Section (All in 1 Page) -->
    <div class="instruction-box">
        <table class="instruction-table">
            <tr>
                <td width="50%">
                    <div class="instruction-title">คำแนะนำการปฏิบัติตัว & ข้อควรระวัง</div>
                    <?php if(!empty($card['storage_instruction'])): ?>
                        <b>การเก็บยา:</b> <?= htmlspecialchars($card['storage_instruction']) ?><br>
                    <?php endif; ?>
                    <?php if(!empty($card['warning_instruction'])): ?>
                        <b>ข้อควรระวัง:</b> <?= htmlspecialchars($card['warning_instruction']) ?><br>
                    <?php endif; ?>
                    <?php if(!empty($card['patient_instruction'])): ?>
                        <b>คำแนะนำ:</b> <?= htmlspecialchars($card['patient_instruction']) ?><br>
                    <?php else: ?>
                        • กรุณานำบัตรนี้มาด้วยทุกครั้งที่มารับบริการฉีดยา<br>
                        • หากมีอาการผิดปกติ เช่น ผื่น บวม แน่นหน้าอก ให้รีบพบแพทย์ทันที
                    <?php endif; ?>
                </td>
                <td width="50%" style="border-left: 1px dashed #cbd5e1; padding-left: 6px;">
                    <div class="instruction-title">การบริหารยา / สำหรับเจ้าหน้าที่</div>
                    <?php if(!empty($card['administration_instruction'])): ?>
                        <?= htmlspecialchars($card['administration_instruction']) ?><br>
                    <?php endif; ?>
                    <?php if(!empty($card['preparation_instruction'])): ?>
                        <b>การเตรียมยา:</b> <?= htmlspecialchars($card['preparation_instruction']) ?><br>
                    <?php endif; ?>
                    • ตรวจสอบ 6R และประวัติการแพ้ยาก่อนบริหารยาทุกครั้ง<br>
                    • บันทึกการฉีดและลงลายมือชื่อกำกับทุกครั้งหลังให้ยา
                </td>
            </tr>
        </table>
    </div>

    <!-- Footer with Compact QR Code -->
    <table class="footer-table">
        <tr>
            <td width="76%" style="vertical-align: middle;">
                <i>* กรุณานำบัตรนี้และตัวยามาด้วยทุกครั้งที่มารับบริการตามนัดหมาย</i><br>
                โทรศัพท์สอบถามข้อมูล: 038-659-111 (กลุ่มงานเภสัชกรรมและคุ้มครองผู้บริโภค โรงพยาบาลปลวกแดง)
            </td>
            <td width="24%" class="text-right" style="vertical-align: middle;">
                <div class="qr-wrapper">
                    <img src="<?= $qrcode ?>" class="qr-img" alt="QR Code">
                </div>
                <div style="font-size: 7pt; color: #0284c7; font-weight: bold; margin-top: 2px;">สแกนวิธีผสมยา</div>
            </td>
        </tr>
    </table>

</body>
</html>
