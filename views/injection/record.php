<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold">บันทึกการฉีดยา</h4>
        </div>
    </div>

    <?php if (!$schedule): ?>
    <div class="alert alert-warning">
        กรุณาเลือกรายการนัดฉีดยาจากหน้า <a href="/pdhinjcard/dashboard" class="alert-link">Dashboard</a> หรือ <a href="/pdhinjcard/calendar" class="alert-link">ปฏิทินนัด</a>
    </div>
    <?php else: ?>

    <div class="row">
        <!-- Patient Info Card -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-pdh-light-blue text-pdh-blue py-3">
                    <h6 class="m-0 fw-bold"><i class="fas fa-user-injured me-2"></i> ข้อมูลผู้ป่วยและยา</h6>
                </div>
                <div class="card-body">
                    <p class="mb-2 text-muted">บัตรคิว: <strong class="text-dark"><?= htmlspecialchars($schedule['card_no']) ?></strong></p>
                    <p class="mb-2 text-muted">HN: <strong class="text-dark"><?= htmlspecialchars($schedule['hn']) ?></strong></p>
                    <p class="mb-3 text-muted">ชื่อผู้ป่วย: <strong class="text-dark"><?= htmlspecialchars($schedule['patient_name']) ?></strong></p>
                    <hr>
                    <p class="mb-2 text-muted">ยา: <strong class="text-dark"><?= htmlspecialchars($schedule['drug_name']) ?></strong></p>
                    <p class="mb-2 text-muted">ความแรง: <strong class="text-dark"><?= htmlspecialchars($schedule['strength']) ?></strong></p>
                    <p class="mb-2 text-muted">ขนาดยาตามสั่ง: <strong class="text-primary fs-5"><?= htmlspecialchars($schedule['planned_dose']) ?> <?= htmlspecialchars($schedule['dose_unit']) ?></strong></p>
                    <p class="mb-3 text-muted">Route: <strong class="text-dark"><?= htmlspecialchars($schedule['route']) ?></strong></p>
                    <a href="/pdhinjcard/print/card/<?= $schedule['card_id'] ?>" target="_blank" class="btn btn-outline-secondary w-100"><i class="fas fa-print me-1"></i> พิมพ์ใบนัดฉีดยา (A5)</a>
                </div>
            </div>
        </div>

        <!-- Recording Form -->
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="m-0 fw-bold text-pdh-blue"><i class="fas fa-edit me-2"></i> บันทึกการให้ยา</h6>
                </div>
                <div class="card-body">
                    
                    <?php if ($schedule['status'] == 'COMPLETED'): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i> รายการนี้บันทึกการฉีดเรียบร้อยแล้ว
                        </div>
                    <?php else: ?>

                    <form id="frmRecordInjection">
                        <input type="hidden" id="schedule_id" value="<?= $schedule['id'] ?>">
                        <input type="hidden" id="hn" value="<?= htmlspecialchars($schedule['hn']) ?>">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">วันที่ฉีดจริง <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="actual_date" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">เวลาที่ฉีดจริง <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="actual_time" value="<?= date('H:i') ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">ขนาดยาที่ให้จริง <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="dose_administered" value="<?= htmlspecialchars($schedule['planned_dose']) ?>" required>
                                    <span class="input-group-text"><?= htmlspecialchars($schedule['dose_unit']) ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">วิธีบริหารยา (Route) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="route" value="<?= htmlspecialchars($schedule['route']) ?>" required>
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Lot Number</label>
                                <input type="text" class="form-control" id="lot_no">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">วันหมดอายุ (Expiry Date)</label>
                                <input type="date" class="form-control" id="expiry_date">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">ตำแหน่งที่ฉีด (Site)</label>
                                <input type="text" class="form-control" id="injection_site" placeholder="เช่น แขนซ้าย, หน้าขาขวา">
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label text-danger">อาการไม่พึงประสงค์ (Adverse Reaction)</label>
                                <select class="form-select border-danger" id="adverse_reaction">
                                    <option value="ไม่มี" selected>ไม่มี</option>
                                    <option value="ปวดบริเวณฉีด">ปวดบริเวณฉีด</option>
                                    <option value="บวม">บวมแดงบริเวณที่ฉีด</option>
                                    <option value="ผื่น">มีผื่นคัน</option>
                                    <option value="เวียนศีรษะ">เวียนศีรษะ / หน้ามืด</option>
                                    <option value="อื่นๆ">อื่นๆ</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mb-3" id="advNoteContainer" style="display:none;">
                            <div class="col-md-12">
                                <label class="form-label text-danger">รายละเอียดอาการไม่พึงประสงค์ <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="adverse_reaction_note" rows="2" placeholder="ระบุอาการและการจัดการเบื้องต้น"></textarea>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">หมายเหตุเพิ่มเติม</label>
                            <textarea class="form-control" id="note" rows="2"></textarea>
                        </div>

                        <div class="text-end">
                            <a href="/pdhinjcard/" class="btn btn-outline-secondary me-2">ยกเลิก</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> บันทึกข้อมูลการฉีด</button>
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
    
    $('#adverse_reaction').change(function() {
        if ($(this).val() !== 'ไม่มี') {
            $('#advNoteContainer').slideDown();
            $('#adverse_reaction_note').attr('required', true);
            Swal.fire({
                title: 'คำเตือน',
                text: 'กรุณาระบุรายละเอียดอาการไม่พึงประสงค์อย่างชัดเจน',
                icon: 'warning'
            });
        } else {
            $('#advNoteContainer').slideUp();
            $('#adverse_reaction_note').removeAttr('required');
        }
    });

    $('#frmRecordInjection').submit(function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: 'ยืนยันบันทึกการฉีด?',
            text: "โปรดตรวจสอบขนาดยาและตำแหน่งที่ฉีดให้ถูกต้อง",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'บันทึก',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                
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
                    adverse_reaction: $('#adverse_reaction').val(),
                    adverse_reaction_note: $('#adverse_reaction_note').val(),
                    note: $('#note').val()
                };

                $.ajax({
                    url: '/pdhinjcard/api/injection/record',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify(data),
                    success: function(res) {
                        if(res.success) {
                            Swal.fire('สำเร็จ', 'บันทึกข้อมูลการฉีดยาเรียบร้อย', 'success').then(() => {
                                window.location.href = '/pdhinjcard/';
                            });
                        }
                    },
                    error: function(err) {
                        Swal.fire('ผิดพลาด', 'ไม่สามารถบันทึกข้อมูลได้', 'error');
                    }
                });
            }
        });
    });
});
</script>
<?php $extraJs = ob_get_clean(); ?>
