<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold mb-1"><i class="fas fa-file-medical text-primary me-2"></i> สร้างบัตรฉีดยาใหม่ (Create Injection Card)</h4>
            <p class="text-muted small mb-0">กำหนดตารางนัดฉีดยา คำนวณวันนัดอัตโนมัติตามความถี่ และพิมพ์บัตรนัดให้ผู้ป่วย</p>
        </div>
    </div>

    <!-- Stepper Indicator -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-xs bg-white p-3">
                <div class="step-wizard mb-0">
                    <div class="step-wizard-item active">
                        <div class="step-circle"><i class="fas fa-user-injured"></i></div>
                        <span>1. ข้อมูลผู้ป่วย & ยา</span>
                    </div>
                    <div class="step-wizard-item active">
                        <div class="step-circle"><i class="fas fa-calendar-check"></i></div>
                        <span>2. กำหนดรอบนัด & ความถี่</span>
                    </div>
                    <div class="step-wizard-item">
                        <div class="step-circle"><i class="fas fa-print"></i></div>
                        <span>3. ยืนยัน & พิมพ์บัตร A5</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Form Section -->
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center">
                    <div class="stat-icon-wrapper stat-icon-primary me-2" style="width: 32px; height: 32px; font-size: 0.95rem;">
                        <i class="fas fa-edit"></i>
                    </div>
                    <h6 class="m-0 fw-bold text-dark">แบบฟอร์มการสร้างบัตรฉีดยา</h6>
                </div>
                <div class="card-body p-4">
                    <form id="frmCreateCard">
                        
                        <!-- Patient Info Section -->
                        <div class="p-3 bg-light rounded-3 mb-4 border">
                            <h6 class="fw-bold text-primary mb-3"><i class="fas fa-user-circle me-1"></i> ข้อมูลผู้ป่วย</h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">HN <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i class="fas fa-id-card text-muted"></i></span>
                                        <input type="text" class="form-control font-monospace fw-bold" id="hn" name="hn" value="<?= htmlspecialchars($patient['hn'] ?? '') ?>" required readonly>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">ชื่อ-สกุลผู้ป่วย <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control bg-white fw-semibold" id="patient_name" name="patient_name" 
                                        value="<?= isset($patient) ? htmlspecialchars(($patient['prefix'] ?? '').$patient['fname'].' '.$patient['lname']) : '' ?>" required readonly>
                                </div>
                            </div>

                            <?php if (!empty($allergies)): ?>
                            <div class="mt-3 p-3 bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded-3">
                                <div class="d-flex align-items-center text-danger fw-bold mb-2">
                                    <i class="fas fa-exclamation-triangle me-2"></i> ผู้ป่วยมีประวัติแพ้ยา (Drug Allergy Alert):
                                </div>
                                <div class="bg-white rounded p-2 border border-danger border-opacity-25 small text-dark">
                                    <?php foreach ($allergies as $alg): ?>
                                    <div class="py-1">
                                        <strong class="text-danger"><i class="fas fa-pills me-1"></i> <?= htmlspecialchars($alg['agent'] ?? $alg['name'] ?? '-') ?></strong>
                                        <?php if (!empty($alg['symptom'])): ?>
                                            <span class="ms-1 text-muted">(อาการ: <?= htmlspecialchars($alg['symptom']) ?>)</span>
                                        <?php endif; ?>
                                        <?php if (!empty($alg['severity'])): ?>
                                            <span class="badge bg-danger ms-1"><?= htmlspecialchars($alg['severity']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Drug Info Section -->
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-pills me-1"></i> รายการยาและขนาดยา</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label class="form-label">เลือกรายการยาฉีด <span class="text-danger">*</span></label>
                                <select class="form-control select2" id="drug_id" name="drug_id" required>
                                    <option value="">-- ค้นหาหรือเลือกรายการยา --</option>
                                    <?php foreach($drugs as $drug): ?>
                                    <option value="<?= $drug['id'] ?>" data-name="<?= htmlspecialchars($drug['generic_name']) ?>" 
                                            data-strength="<?= htmlspecialchars($drug['strength']) ?>" data-route="<?= htmlspecialchars($drug['route']) ?>">
                                        <?= htmlspecialchars($drug['generic_name']) ?> <?= $drug['trade_name'] ? '('.htmlspecialchars($drug['trade_name']).')' : '' ?> - <?= htmlspecialchars($drug['strength']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="hidden" id="drug_name" name="drug_name">
                                <input type="hidden" id="strength" name="strength">
                            </div>
                        </div>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label">ขนาดยา (Dose) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control fw-bold text-primary" id="dose" name="dose" placeholder="เช่น 4000, 10, 500" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">หน่วย (Unit)</label>
                                <select class="form-select" id="dose_unit" name="dose_unit">
                                    <option value="IU">IU (International Unit)</option>
                                    <option value="mg">mg (มิลลิกรัม)</option>
                                    <option value="mcg">mcg (ไมโครกรัม)</option>
                                    <option value="g">g (กรัม)</option>
                                    <option value="ml">ml (มิลลิลิตร)</option>
                                    <option value="หน่วย">หน่วย (Unit)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">วิธีฉีด (Route) <span class="text-danger">*</span></label>
                                <select class="form-select fw-semibold" id="route" name="route" required>
                                    <option value="SC">SC (ใต้ผิวหนัง - Subcutaneous)</option>
                                    <option value="IM">IM (เข้ากล้ามเนื้อ - Intramuscular)</option>
                                    <option value="IV">IV (เข้าหลอดเลือดดำ - Intravenous)</option>
                                    <option value="ID">ID (ในชั้นผิวหนัง - Intradermal)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Schedule Info Section -->
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-calendar-alt me-1"></i> แผนกำหนดวันนัดและความถี่</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label">วันที่เริ่มฉีด <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="far fa-calendar text-muted"></i></span>
                                    <input type="text" class="form-control datepicker" id="start_date" name="start_date" value="<?= date('d/m/Y') ?>" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">เวลานัด</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white"><i class="far fa-clock text-muted"></i></span>
                                    <input type="time" class="form-control" id="appointment_time" name="appointment_time" value="08:30">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">จำนวนเข็ม (Total Doses) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control fw-bold font-monospace" id="total_doses" name="total_doses" value="10" min="1" max="100" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">ความถี่ (Frequency) <span class="text-danger">*</span></label>
                                <select class="form-select" id="frequency_type" name="frequency_type" required>
                                    <option value="every_x_days" selected>ทุก X วัน (Every X Days)</option>
                                    <option value="daily">ทุกวัน (Daily)</option>
                                    <option value="weekly">ทุกสัปดาห์ (Weekly)</option>
                                    <option value="every_x_weeks">ทุก X สัปดาห์ (Every X Weeks)</option>
                                    <option value="monthly">ทุกเดือน (Monthly)</option>
                                </select>
                            </div>
                            <div class="col-md-6" id="freqValueContainer">
                                <label class="form-label" id="lblFreqVal">จำนวนวัน (เช่น 7 วัน)</label>
                                <input type="number" class="form-control font-monospace" id="frequency_value" name="frequency_value" value="7" min="1">
                            </div>
                        </div>

                        <!-- Order & Note Section -->
                        <h6 class="fw-bold text-primary mb-3"><i class="fas fa-user-md me-1"></i> ผู้สั่งการรักษา & บันทึกเพิ่มเติม</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">แพทย์ผู้สั่ง (Doctor)</label>
                                <input type="text" class="form-control" id="doctor_name" name="doctor_name" placeholder="ชื่อแพทย์ผู้สั่งยา">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">แผนก / ห้องตรวจ</label>
                                <select class="form-select" id="department_id" name="department_id">
                                    <option value="">-- ไม่ระบุ --</option>
                                    <?php foreach($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label">หมายเหตุ (Note)</label>
                            <textarea class="form-control" id="note" name="note" rows="2" placeholder="คำแนะนำพิเศษ หรือข้อมูลเพิ่มเติม..."></textarea>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-3 border-top">
                            <button type="button" class="btn btn-outline-primary" id="btnPreview">
                                <i class="fas fa-calculator me-1"></i> คำนวณตารางวันนัด (Preview)
                            </button>
                            <button type="submit" class="btn btn-primary btn-lg px-4 shadow-sm" id="btnSave" disabled>
                                <i class="fas fa-check-circle me-1"></i> บันทึกสร้างบัตรฉีดยา
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Schedule Preview Section -->
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-pdh-light-blue py-3 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-pdh-blue"><i class="fas fa-calendar-day me-2"></i> ตัวอย่างตารางนัด (Schedule Preview)</h6>
                    <span class="badge bg-white text-primary border" id="previewBadgeCount">0 ครั้ง</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 680px; overflow-y: auto;">
                        <table class="table table-hover mb-0" id="tblPreview">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="text-center ps-3" width="18%">ครั้งที่</th>
                                    <th width="42%">วันที่นัด (ค.ศ.)</th>
                                    <th width="40%">วันที่นัด (พ.ศ.)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">
                                        <i class="far fa-calendar-alt fa-3x mb-3 text-secondary opacity-50"></i>
                                        <div class="fw-semibold">ยังไม่มีข้อมูลตารางนัด</div>
                                        <small>คลิกปุ่ม <strong>"คำนวณตารางวันนัด"</strong> เพื่อดูตัวอย่างรายการวันที่</small>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
$(document).ready(function() {
    
    // Check if HN is empty
    if ($('#hn').val() === '') {
        Swal.fire({
            title: 'ยังไม่ได้เลือกผู้ป่วย',
            text: 'กรุณาค้นหาและเลือกผู้ป่วยก่อนสร้างบัตรฉีดยา',
            icon: 'warning',
            confirmButtonText: 'ไปหน้าค้นหาผู้ป่วย'
        }).then((result) => {
            window.location.href = '<?= url('/patient/search') ?>';
        });
    }

    // Drug selection change event
    $('#drug_id').change(function() {
        let option = $(this).find('option:selected');
        $('#drug_name').val(option.data('name'));
        $('#strength').val(option.data('strength'));
        if (option.data('route')) {
            $('#route').val(option.data('route'));
        }
        
        let strength = option.data('strength') || '';
        if (strength) {
            let parts = strength.split(' ');
            if (parts.length > 0) $('#dose').val(parts[0]);
            if (parts.length > 1) $('#dose_unit').val(parts[1]);
        }
    });

    // Frequency type logic
    $('#frequency_type').change(function() {
        let type = $(this).val();
        if (type === 'every_x_days') {
            $('#freqValueContainer').show();
            $('#lblFreqVal').text('จำนวนวัน (Days)');
        } else if (type === 'every_x_weeks') {
            $('#freqValueContainer').show();
            $('#lblFreqVal').text('จำนวนสัปดาห์ (Weeks)');
        } else {
            $('#freqValueContainer').hide();
        }
    });

    // Preview Schedule Calculation
    let scheduleDates = [];
    $('#btnPreview').click(function() {
        let data = {
            start_date: $('#start_date').val(),
            frequency_type: $('#frequency_type').val(),
            frequency_value: $('#frequency_value').val(),
            total_doses: $('#total_doses').val()
        };

        if(!data.start_date || !data.total_doses) {
            Swal.fire('คำเตือน', 'กรุณาระบุวันที่เริ่มฉีดและจำนวนครั้ง', 'warning');
            return;
        }

        $.ajax({
            url: '<?= url('/api/injection/schedule-preview') ?>',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function(res) {
                let tbody = $('#tblPreview tbody');
                tbody.empty();
                
                scheduleDates = [];
                if(res.success && res.dates && res.dates.length > 0) {
                    scheduleDates = res.dates;
                    $('#previewBadgeCount').text(res.dates.length + ' ครั้ง');
                    
                    res.dates.forEach(function(item, idx) {
                        tbody.append(`
                            <tr>
                                <td class="text-center ps-3">
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill font-monospace">${item.sequence_no}</span>
                                </td>
                                <td class="fw-semibold text-dark">${item.date_en}</td>
                                <td class="text-muted">${item.date_th}</td>
                            </tr>
                        `);
                    });
                    
                    $('#btnSave').prop('disabled', false);
                } else {
                    tbody.html('<tr><td colspan="3" class="text-center py-4 text-danger">ไม่สามารถคำนวณวันนัดได้</td></tr>');
                    $('#btnSave').prop('disabled', true);
                }
            },
            error: function() {
                Swal.fire('ผิดพลาด', 'ไม่สามารถเชื่อมต่อระบบคำนวณวันนัดได้', 'error');
            }
        });
    });

    // Submit Form
    $('#frmCreateCard').submit(function(e) {
        e.preventDefault();
        
        if(scheduleDates.length === 0) {
            Swal.fire('คำเตือน', 'กรุณากดคำนวณตารางวันนัดก่อนทำการบันทึก', 'warning');
            return;
        }

        let formData = {
            hn: $('#hn').val(),
            drug_id: $('#drug_id').val(),
            drug_name: $('#drug_name').val(),
            strength: $('#strength').val(),
            dose: $('#dose').val(),
            dose_unit: $('#dose_unit').val(),
            route: $('#route').val(),
            frequency_type: $('#frequency_type').val(),
            frequency_value: $('#frequency_value').val(),
            total_doses: $('#total_doses').val(),
            start_date: $('#start_date').val(),
            appointment_time: $('#appointment_time').val(),
            doctor_name: $('#doctor_name').val(),
            department_id: $('#department_id').val(),
            note: $('#note').val(),
            schedules: scheduleDates
        };

        Swal.fire({
            title: 'ยืนยันการสร้างบัตรฉีดยา',
            html: `ต้องการสร้างบัตรฉีดยาสำหรับ HN <strong>${formData.hn}</strong><br>ยา: <strong>${formData.drug_name}</strong> จำนวน <strong>${formData.total_doses}</strong> ครั้ง ใช่หรือไม่?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'ยืนยันบันทึก',
            cancelButtonText: 'ยกเลิก',
            confirmButtonColor: '#0284c7'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= url('/api/injection/card') ?>',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify(formData),
                    success: function(res) {
                        if(res.success) {
                            Swal.fire({
                                title: 'สร้างบัตรฉีดยาสำเร็จ!',
                                text: 'เลขที่บัตร: ' + res.card_no,
                                icon: 'success',
                                showDenyButton: true,
                                confirmButtonText: '<i class="fas fa-print me-1"></i> พิมพ์บัตรฉีดยา (A5)',
                                denyButtonText: '<i class="fas fa-tachometer-alt me-1"></i> กลับ Dashboard',
                                confirmButtonColor: '#0284c7'
                            }).then((r) => {
                                if (r.isConfirmed) {
                                    window.open('<?= url('/print/card/') ?>' + res.card_id, '_blank');
                                    window.location.href = '<?= url('/dashboard') ?>';
                                } else {
                                    window.location.href = '<?= url('/dashboard') ?>';
                                }
                            });
                        } else {
                            Swal.fire('ผิดพลาด', res.message || 'ไม่สามารถบันทึกบัตรฉีดยาได้', 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('ผิดพลาด', 'เกิดข้อผิดพลาดในการบันทึกข้อมูล', 'error');
                    }
                });
            }
        });
    });

});
</script>
<?php $extraJs = ob_get_clean(); ?>
