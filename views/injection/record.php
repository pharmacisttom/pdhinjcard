<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold mb-1"><i class="fas fa-syringe text-primary me-2"></i> บันทึกการให้ยาฉีด (Record Injection)</h4>
            <p class="text-muted small mb-0">บันทึกผลการฉีดยา ขนาดยาที่ให้จริง ตำแหน่งที่ฉีด และเฝ้าระวังอาการไม่พึงประสงค์</p>
        </div>
    </div>

    <?php if (!$schedule): ?>
    <div class="card shadow-sm border-0">
        <div class="card-body p-5 text-center">
            <i class="fas fa-calendar-times fa-4x text-warning mb-3"></i>
            <h5 class="fw-bold text-dark">ยังไม่ได้เลือกรายการนัดฉีดยา</h5>
            <p class="text-muted mb-4">กรุณาเลือกรายการนัดจากหน้า Dashboard, ปฏิทินนัด หรือค้นหาผู้ป่วย</p>
            <div class="d-flex justify-content-center gap-2">
                <a href="<?= url('/dashboard') ?>" class="btn btn-primary"><i class="fas fa-tachometer-alt me-1"></i> ไปหน้า Dashboard</a>
                <a href="<?= url('/calendar') ?>" class="btn btn-outline-primary"><i class="fas fa-calendar-alt me-1"></i> ไปหน้าปฏิทินนัด</a>
            </div>
        </div>
    </div>
    <?php else: ?>

    <div class="row g-4">
        <!-- Patient & Prescription Info Card -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4 sticky-top" style="top: 80px; z-index: 1000;">
                <div class="card-header bg-pdh-light-blue py-3 border-bottom d-flex align-items-center">
                    <div class="stat-icon-wrapper stat-icon-primary me-2" style="width: 32px; height: 32px; font-size: 0.95rem;">
                        <i class="fas fa-id-badge"></i>
                    </div>
                    <h6 class="m-0 fw-bold text-pdh-blue">ข้อมูลคำสั่งยา & ผู้ป่วย</h6>
                </div>
                <div class="card-body p-4">
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-light text-dark border font-monospace px-2 py-1">บัตร: <?= htmlspecialchars($schedule['card_no']) ?></span>
                        <span class="badge bg-primary rounded-pill">ครั้งที่ <?= htmlspecialchars($schedule['sequence_no'] ?? '-') ?></span>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">ชื่อ-สกุลผู้ป่วย</small>
                        <h5 class="fw-bold text-dark mb-0"><?= htmlspecialchars($schedule['patient_name']) ?></h5>
                        <span class="text-muted small">HN: <strong class="text-dark font-monospace"><?= htmlspecialchars($schedule['hn']) ?></strong></span>
                    </div>

                    <hr class="my-3">

                    <div class="mb-3">
                        <small class="text-muted d-block">ยาที่ต้องฉีด</small>
                        <div class="fw-bold text-primary fs-5"><?= htmlspecialchars($schedule['drug_name']) ?></div>
                        <small class="text-muted"><?= htmlspecialchars($schedule['strength']) ?></small>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="p-2 bg-light rounded border">
                                <small class="text-muted d-block" style="font-size: 0.75rem;">ขนาดยาตามสั่ง</small>
                                <strong class="text-primary fs-6"><?= htmlspecialchars($schedule['planned_dose']) ?> <?= htmlspecialchars($schedule['dose_unit']) ?></strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 bg-light rounded border">
                                <small class="text-muted d-block" style="font-size: 0.75rem;">วิธีฉีด (Route)</small>
                                <strong class="text-dark fs-6"><?= htmlspecialchars($schedule['route']) ?></strong>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <small class="text-muted d-block">วันที่นัดหมาย</small>
                        <strong class="text-dark"><i class="far fa-calendar-alt text-primary me-1"></i> <?= date('d/m/Y', strtotime($schedule['appointment_date'])) ?> (<?= substr($schedule['appointment_time'], 0, 5) ?> น.)</strong>
                    </div>

                    <a href="<?= url('/print/card/' . $schedule['card_id']) ?>" target="_blank" class="btn btn-outline-secondary w-100 shadow-xs">
                        <i class="fas fa-print me-1"></i> พิมพ์ใบนัดฉีดยา (A5)
                    </a>
                </div>
            </div>
        </div>

        <!-- Recording Form Section -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center">
                    <div class="stat-icon-wrapper stat-icon-teal me-2" style="width: 32px; height: 32px; font-size: 0.95rem;">
                        <i class="fas fa-notes-medical"></i>
                    </div>
                    <h6 class="m-0 fw-bold text-dark">บันทึกผลการปฏิบัติการฉีดยา</h6>
                </div>
                <div class="card-body p-4">
                    
                    <?php if ($schedule['status'] == 'COMPLETED'): ?>
                        <div class="alert alert-success border-0 shadow-xs p-4 mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-check-circle fa-2x text-success me-3"></i>
                                <div>
                                    <h5 class="fw-bold text-success mb-0">รายการนี้บันทึกการฉีดเรียบร้อยแล้ว</h5>
                                    <small class="text-muted">ฉีดเมื่อ: <?= htmlspecialchars($schedule['actual_injection_date'] ?? $schedule['appointment_date']) ?> เวลา: <?= htmlspecialchars($schedule['actual_injection_time'] ?? '-') ?></small>
                                </div>
                            </div>
                            <div class="row g-2 small text-dark">
                                <div class="col-md-4">ขนาดยาที่ให้: <strong><?= htmlspecialchars($schedule['dose_administered'] ?? $schedule['planned_dose']) ?> <?= htmlspecialchars($schedule['dose_unit']) ?></strong></div>
                                <div class="col-md-4">ตำแหน่งที่ฉีด: <strong><?= htmlspecialchars($schedule['injection_site'] ?? '-') ?></strong></div>
                                <div class="col-md-4">ผู้บันทึก: <strong><?= htmlspecialchars($schedule['administered_by_name'] ?? 'เจ้าหน้าที่') ?></strong></div>
                            </div>
                        </div>
                    <?php else: ?>

                    <form id="frmRecordInjection">
                        <input type="hidden" id="schedule_id" value="<?= $schedule['id'] ?>">
                        <input type="hidden" id="hn" value="<?= htmlspecialchars($schedule['hn']) ?>">
                        
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-clock me-1"></i> วันเวลาที่ให้ยา</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">วันที่ฉีดจริง <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="far fa-calendar-alt text-muted"></i></span>
                                    <input type="date" class="form-control" id="actual_date" value="<?= date('Y-m-d') ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">เวลาที่ฉีดจริง <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="far fa-clock text-muted"></i></span>
                                    <input type="time" class="form-control" id="actual_time" value="<?= date('H:i') ?>" required>
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-vial me-1"></i> ขนาดยาและวิธีการให้</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">ขนาดยาที่ให้จริง (Actual Dose) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control fw-bold text-primary" id="dose_administered" value="<?= htmlspecialchars($schedule['planned_dose']) ?>" required>
                                    <span class="input-group-text bg-light fw-semibold"><?= htmlspecialchars($schedule['dose_unit']) ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">วิธีบริหารยา (Route) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control fw-semibold" id="route" value="<?= htmlspecialchars($schedule['route']) ?>" required>
                            </div>
                        </div>

                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-barcode me-1"></i> ข้อมูลยาและตำแหน่งที่ฉีด (Site)</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Lot Number</label>
                                <input type="text" class="form-control font-monospace" id="lot_no" placeholder="เช่น LOT-2026-X">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">วันหมดอายุ (Expiry Date)</label>
                                <input type="date" class="form-control" id="expiry_date">
                            </div>
                        </div>

                        <!-- Visual Injection Site Chips -->
                        <div class="mb-4">
                            <label class="form-label">ตำแหน่งที่ฉีด (Injection Site)</label>
                            <div class="d-flex flex-wrap gap-1 mb-2">
                                <span class="site-choice-chip" data-site="ต้นแขนซ้าย (Left Arm)"><i class="fas fa-dot-circle me-1 text-primary"></i> ต้นแขนซ้าย</span>
                                <span class="site-choice-chip" data-site="ต้นแขนขวา (Right Arm)"><i class="fas fa-dot-circle me-1 text-primary"></i> ต้นแขนขวา</span>
                                <span class="site-choice-chip" data-site="หน้าท้อง (Abdomen)"><i class="fas fa-dot-circle me-1 text-primary"></i> หน้าท้อง</span>
                                <span class="site-choice-chip" data-site="สะโพกซ้าย (Left Gluteal)"><i class="fas fa-dot-circle me-1 text-primary"></i> สะโพกซ้าย</span>
                                <span class="site-choice-chip" data-site="สะโพกขวา (Right Gluteal)"><i class="fas fa-dot-circle me-1 text-primary"></i> สะโพกขวา</span>
                                <span class="site-choice-chip" data-site="ต้นขาซ้าย (Left Thigh)"><i class="fas fa-dot-circle me-1 text-primary"></i> ต้นขาซ้าย</span>
                                <span class="site-choice-chip" data-site="ต้นขาขวา (Right Thigh)"><i class="fas fa-dot-circle me-1 text-primary"></i> ต้นขาขวา</span>
                            </div>
                            <input type="text" class="form-control" id="injection_site" placeholder="ระบุตำแหน่งที่ฉีด หรือคลิกเลือกจากปุ่มด้านบน">
                        </div>

                        <div class="p-3 bg-danger bg-opacity-10 rounded-3 mb-4 border border-danger border-opacity-25">
                            <h6 class="fw-bold text-danger mb-2"><i class="fas fa-exclamation-triangle me-1"></i> การเฝ้าระวังอาการไม่พึงประสงค์ (Adverse Reaction)</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-danger">ระดับอาการ</label>
                                    <select class="form-select border-danger border-opacity-50" id="adverse_reaction">
                                        <option value="">-- ไม่มีอาการไม่พึงประสงค์ (ปกติ) --</option>
                                        <option value="ผื่นแดง / ปวด บวม บริเวณที่ฉีด (Local Reaction)">ผื่นแดง / ปวด บวม บริเวณที่ฉีด</option>
                                        <option value="มีไข้ / หนาวสั่น (Fever / Chills)">มีไข้ / หนาวสั่น</option>
                                        <option value="คลื่นไส้ อาเจียน (Nausea / Vomiting)">คลื่นไส้ อาเจียน</option>
                                        <option value="ผื่นคัน ลมพิษ (Urticaria)">ผื่นคัน ลมพิษ</option>
                                        <option value="แน่นหน้าอก หายใจลำบาก (Anaphylaxis)">แน่นหน้าอก หายใจลำบาก (Anaphylaxis)</option>
                                        <option value="อื่นๆ">อื่นๆ</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-danger">รายละเอียดอาการเพิ่มเติม (ถ้ามี)</label>
                                    <input type="text" class="form-control" id="adverse_reaction_detail" placeholder="อธิบายอาการและการช่วยเหลือเบื้องต้น...">
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">บันทึกเพิ่มเติม / ข้อสังเกตของพยาบาล</label>
                            <textarea class="form-control" id="record_note" rows="2" placeholder="บันทึกข้อมูลเพิ่มเติม..."></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="<?= url('/dashboard') ?>" class="btn btn-outline-secondary">ยกเลิก</a>
                            <button type="submit" class="btn btn-primary btn-lg px-4 shadow-sm">
                                <i class="fas fa-check-circle me-1"></i> ยืนยันบันทึกการฉีดยา
                            </button>
                        </div>
                    </form>

                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php endif; ?>
</div>

<?php ob_start(); ?>
<script>
$(document).ready(function() {
    
    // Injection Site Chip selection
    $('.site-choice-chip').click(function() {
        $('.site-choice-chip').removeClass('active');
        $(this).addClass('active');
        $('#injection_site').val($(this).data('site'));
    });

    // Form Submit
    $('#frmRecordInjection').submit(function(e) {
        e.preventDefault();
        
        let adverse = $('#adverse_reaction').val();
        let adverseDetail = $('#adverse_reaction_detail').val();
        let finalAdverse = adverse;
        if (adverse && adverseDetail) {
            finalAdverse = adverse + ' (' + adverseDetail + ')';
        }

        let data = {
            schedule_id: $('#schedule_id').val(),
            hn: $('#hn').val(),
            actual_date: $('#actual_date').val(),
            actual_time: $('#actual_time').val(),
            dose_administered: $('#dose_administered').val(),
            route: $('#route').val(),
            lot_no: $('#lot_no').val(),
            expiry_date: $('#expiry_date').val(),
            injection_site: $('#injection_site').val(),
            adverse_reaction: finalAdverse,
            note: $('#record_note').val()
        };

        Swal.fire({
            title: 'ยืนยันการบันทึกการฉีดยา',
            text: 'ต้องการบันทึกผลการฉีดยาสำหรับผู้ป่วยรายนี้ใช่หรือไม่?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'ยืนยันบันทึก',
            cancelButtonText: 'ยกเลิก',
            confirmButtonColor: '#0284c7'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= url('/api/injection/record') ?>',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify(data),
                    success: function(res) {
                        if(res.success) {
                            Swal.fire({
                                title: 'บันทึกการฉีดยาเรียบร้อย',
                                text: 'ข้อมูลการให้ยาถูกบันทึกเข้าสู่ระบบแล้ว',
                                icon: 'success',
                                timer: 1800,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = '<?= url('/dashboard') ?>';
                            });
                        } else {
                            Swal.fire('ผิดพลาด', res.message || 'ไม่สามารถบันทึกได้', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('ผิดพลาด', 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์', 'error');
                    }
                });
            }
        });
    });

});
</script>
<?php $extraJs = ob_get_clean(); ?>
