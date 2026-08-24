<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold">สร้างบัตรฉีดยา</h4>
        </div>
    </div>

    <div class="row">
        <!-- Form Section -->
        <div class="col-md-7 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="m-0 fw-bold text-pdh-blue"><i class="fas fa-file-medical me-2"></i> ข้อมูลบัตรฉีดยา</h6>
                </div>
                <div class="card-body">
                    <form id="frmCreateCard">
                        
                        <!-- Patient Info -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">HN <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="hn" name="hn" value="<?= htmlspecialchars($patient['hn'] ?? '') ?>" required readonly>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">ชื่อ-สกุลผู้ป่วย <span class="text-danger">*</span></label>
                                <input type="text" class="form-control bg-light" id="patient_name" name="patient_name" 
                                    value="<?= isset($patient) ? htmlspecialchars($patient['prefix'].$patient['fname'].' '.$patient['lname']) : '' ?>" required readonly>
                            </div>
                        </div>

                        <hr>

                        <!-- Drug Info -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label">ยาที่ฉีด <span class="text-danger">*</span></label>
                                <select class="form-control select2" id="drug_id" name="drug_id" required>
                                    <option value="">-- เลือกยา --</option>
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
                        
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Dose (ขนาดยา) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="dose" name="dose" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Dose Unit (หน่วย)</label>
                                <select class="form-select" id="dose_unit" name="dose_unit">
                                    <option value="IU">IU</option>
                                    <option value="mg">mg</option>
                                    <option value="mcg">mcg</option>
                                    <option value="g">g</option>
                                    <option value="ml">ml</option>
                                    <option value="หน่วย">หน่วย (Unit)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Route (วิธีฉีด) <span class="text-danger">*</span></label>
                                <select class="form-select" id="route" name="route" required>
                                    <option value="SC">SC (ใต้ผิวหนัง)</option>
                                    <option value="IM">IM (เข้ากล้ามเนื้อ)</option>
                                    <option value="IV">IV (เข้าหลอดเลือดดำ)</option>
                                </select>
                            </div>
                        </div>

                        <hr>

                        <!-- Schedule Info -->
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">วันที่เริ่มฉีด <span class="text-danger">*</span></label>
                                <input type="text" class="form-control datepicker" id="start_date" name="start_date" value="<?= date('d/m/Y') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">เวลานัด</label>
                                <input type="time" class="form-control" id="appointment_time" name="appointment_time" value="08:30">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">จำนวนครั้ง (Total Doses) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="total_doses" name="total_doses" value="10" min="1" max="100" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">ความถี่ (Frequency) <span class="text-danger">*</span></label>
                                <select class="form-select" id="frequency_type" name="frequency_type" required>
                                    <option value="daily">ทุกวัน (Daily)</option>
                                    <option value="every_x_days" selected>ทุก X วัน</option>
                                    <option value="weekly">ทุกสัปดาห์</option>
                                    <option value="every_x_weeks">ทุก X สัปดาห์</option>
                                    <option value="monthly">ทุกเดือน (วันเดิม)</option>
                                </select>
                            </div>
                            <div class="col-md-6" id="freqValueContainer">
                                <label class="form-label" id="lblFreqVal">จำนวนวัน</label>
                                <input type="number" class="form-control" id="frequency_value" name="frequency_value" value="7" min="1">
                            </div>
                        </div>

                        <hr>
                        
                        <!-- Order Info -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">แพทย์ผู้สั่ง</label>
                                <input type="text" class="form-control" id="doctor_name" name="doctor_name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">แผนก</label>
                                <select class="form-select" id="department_id" name="department_id">
                                    <option value="">-- ไม่ระบุ --</option>
                                    <?php foreach($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">หมายเหตุ</label>
                            <textarea class="form-control" id="note" name="note" rows="2"></textarea>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-secondary" id="btnPreview">
                                <i class="fas fa-calendar-check me-1"></i> ดูตัวอย่างวันนัด
                            </button>
                            <button type="submit" class="btn btn-primary" id="btnSave" disabled>
                                <i class="fas fa-save me-1"></i> บันทึกบัตรฉีดยา
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Schedule Preview Section -->
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-pdh-light-blue border-bottom py-3">
                    <h6 class="m-0 fw-bold text-pdh-blue"><i class="fas fa-calendar-alt me-2"></i> ตัวอย่างตารางนัด (Preview)</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                        <table class="table table-striped table-hover mb-0" id="tblPreview">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="text-center" width="20%">ครั้งที่</th>
                                    <th width="40%">วันที่นัด (ค.ศ.)</th>
                                    <th width="40%">วันที่นัด (พ.ศ.)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        คลิก "ดูตัวอย่างวันนัด" เพื่อคำนวณวันนัด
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
            title: 'ไม่พบข้อมูลผู้ป่วย',
            text: 'กรุณาค้นหาและเลือกผู้ป่วยก่อน',
            icon: 'warning',
            confirmButtonText: 'ไปหน้าค้นหาผู้ป่วย'
        }).then((result) => {
            window.location.href = '/pdhinjcard/patient/search';
        });
    }

    // Drug selection
    $('#drug_id').change(function() {
        let option = $(this).find('option:selected');
        $('#drug_name').val(option.data('name'));
        $('#strength').val(option.data('strength'));
        $('#route').val(option.data('route'));
        
        // Auto extract dose/unit from strength for demo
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

    // Preview
    let scheduleDates = [];
    $('#btnPreview').click(function() {
        let data = {
            start_date: $('#start_date').val(),
            frequency_type: $('#frequency_type').val(),
            frequency_value: $('#frequency_value').val(),
            total_doses: $('#total_doses').val()
        };

        if(!data.start_date || !data.total_doses) {
            Swal.fire('คำเตือน', 'กรุณากรอกวันที่เริ่มฉีดและจำนวนครั้ง', 'warning');
            return;
        }

        $.ajax({
            url: '/pdhinjcard/api/injection/schedule-preview',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function(res) {
                let tbody = $('#tblPreview tbody');
                tbody.empty();
                
                scheduleDates = [];
                
                res.schedules.forEach(function(s) {
                    scheduleDates.push(s.date);
                    // Add input fields in preview table to allow manual edit
                    tbody.append(`
                        <tr>
                            <td class="text-center align-middle">${s.sequence}</td>
                            <td><input type="date" class="form-control form-control-sm sched-date" data-index="${s.sequence - 1}" value="${s.date}"></td>
                            <td class="align-middle text-primary fw-bold">${s.date_thai}</td>
                        </tr>
                    `);
                });
                
                $('#btnSave').prop('disabled', false);
            }
        });
    });
    
    // Update array when user manual edit date in preview
    $(document).on('change', '.sched-date', function() {
        let idx = $(this).data('index');
        scheduleDates[idx] = $(this).val();
        // Option: Make an ajax call to convert to Thai date and update column 3
    });

    // Save
    $('#frmCreateCard').submit(function(e) {
        e.preventDefault();
        
        if (scheduleDates.length === 0) {
            Swal.fire('คำเตือน', 'กรุณากดดูตัวอย่างวันนัดก่อนบันทึก', 'warning');
            return;
        }
        
        Swal.fire({
            title: 'ยืนยันการบันทึก',
            text: "กรุณาตรวจสอบข้อมูลก่อนบันทึก",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'ยืนยัน',
            cancelButtonText: 'ยกเลิก'
        }).then((result) => {
            if (result.isConfirmed) {
                let formData = {
                    hn: $('#hn').val(),
                    patient_name: $('#patient_name').val(),
                    drug_id: $('#drug_id').val(),
                    drug_name: $('#drug_name').val(),
                    strength: $('#strength').val(),
                    dose: $('#dose').val(),
                    dose_unit: $('#dose_unit').val(),
                    route: $('#route').val(),
                    start_date: $('#start_date').val(),
                    appointment_time: $('#appointment_time').val(),
                    total_doses: $('#total_doses').val(),
                    frequency_type: $('#frequency_type').val(),
                    frequency_value: $('#frequency_value').val(),
                    doctor_name: $('#doctor_name').val(),
                    department_id: $('#department_id').val(),
                    note: $('#note').val(),
                    schedules: scheduleDates
                };

                $.ajax({
                    url: '/pdhinjcard/api/injection/card',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify(formData),
                    success: function(res) {
                        if(res.success) {
                            Swal.fire({
                                title: 'สำเร็จ',
                                html: 'บันทึกบัตรฉีดยาเรียบร้อยแล้ว<br>เลขที่: <b>' + res.card_no + '</b>',
                                icon: 'success',
                                showCancelButton: true,
                                confirmButtonText: '<i class="fas fa-print me-1"></i> พิมพ์ใบนัด (A5)',
                                cancelButtonText: 'กลับไปหน้าปฏิทิน',
                                confirmButtonColor: '#0d6efd',
                                cancelButtonColor: '#6c757d'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.open('/pdhinjcard/print/card/' + res.card_id, '_blank');
                                    window.location.href = '/pdhinjcard/calendar';
                                } else {
                                    window.location.href = '/pdhinjcard/calendar';
                                }
                            });
                        }
                    },
                    error: function(err) {
                        Swal.fire('ผิดพลาด', 'เกิดข้อผิดพลาดในการบันทึก', 'error');
                    }
                });
            }
        });
    });

});
</script>
<?php $extraJs = ob_get_clean(); ?>
