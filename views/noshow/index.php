<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-user-times text-danger me-2"></i> จัดการผู้ป่วยขาดนัด (No Show Management)</h4>
                <p class="text-muted small mb-0">ติดตามผู้ป่วยที่เลยกำหนดนัดฉีดยา บันทึกเหตุผล หรือเลื่อนนัดหมายใหม่</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">
                    <i class="fas fa-exclamation-circle me-1"></i> ผู้ป่วยขาดนัดทั้งหมด: <strong><?= count($noShows) ?></strong> ราย
                </span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover datatable align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3" width="12%">HN</th>
                                    <th width="22%">ชื่อ-สกุล</th>
                                    <th width="26%">ยา / ขนาดยา</th>
                                    <th width="15%">วันที่นัดเดิม</th>
                                    <th width="13%">ระยะเวลาขาดนัด</th>
                                    <th class="text-center pe-3" width="12%">ดำเนินการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($noShows as $row): ?>
                                <tr>
                                    <td class="ps-3">
                                        <span class="badge bg-light text-dark border font-monospace px-2 py-1"><?= htmlspecialchars($row['hn']) ?></span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($row['patient_name']) ?></div>
                                        <small class="text-muted">บัตร: <?= htmlspecialchars($row['card_no'] ?? '-') ?></small>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-primary"><?= htmlspecialchars($row['drug_name']) ?></div>
                                        <small class="text-muted">
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= htmlspecialchars($row['planned_dose']) ?> <?= htmlspecialchars($row['dose_unit']) ?></span>
                                            <span class="ms-1"><?= htmlspecialchars($row['route'] ?? '-') ?></span>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="text-dark"><i class="far fa-calendar text-muted me-1"></i> <?= htmlspecialchars(date('d/m/Y', strtotime($row['appointment_date']))) ?></div>
                                    </td>
                                    <td>
                                        <?php 
                                            $badgeClass = 'bg-danger text-white';
                                            $icon = 'fa-exclamation-triangle';
                                            if ($row['days_overdue'] <= 3) {
                                                $badgeClass = 'bg-warning-subtle text-warning-emphasis border border-warning-subtle';
                                                $icon = 'fa-clock';
                                            } else if ($row['days_overdue'] <= 7) {
                                                $badgeClass = 'bg-danger-subtle text-danger border border-danger-subtle';
                                                $icon = 'fa-user-clock';
                                            }
                                        ?>
                                        <span class="badge <?= $badgeClass ?> rounded-pill px-3 py-1 font-monospace">
                                            <i class="fas <?= $icon ?> me-1"></i> <?= htmlspecialchars($row['days_overdue']) ?> วัน
                                        </span>
                                    </td>
                                    <td class="text-center pe-3">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="fas fa-tasks me-1"></i> จัดการ
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-md border-0">
                                                <li>
                                                    <a class="dropdown-item py-2" href="#" onclick="actionNoShow(<?= $row['id'] ?>, 'reschedule', '<?= htmlspecialchars($row['patient_name']) ?>')">
                                                        <i class="fas fa-calendar-plus text-primary me-2"></i> เลื่อนวันนัด (Reschedule)
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item py-2" href="#" onclick="actionNoShow(<?= $row['id'] ?>, 'cancel', '<?= htmlspecialchars($row['patient_name']) ?>')">
                                                        <i class="fas fa-times-circle text-danger me-2"></i> ขอยกเลิกนัด (Cancel)
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item py-2" href="#" onclick="viewContactInfo('<?= $row['hn'] ?>', '<?= htmlspecialchars($row['patient_name']) ?>')">
                                                        <i class="fas fa-phone-alt text-success me-2"></i> ดูเบอร์โทรศัพท์ติดต่อ
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Action Modal (Reschedule / Cancel) -->
<div class="modal fade" id="actionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg">
            <form id="frmNoShowAction">
                <div class="modal-header bg-pdh-subtle text-primary border-bottom">
                    <h5 class="modal-title fw-bold" id="actionTitle"><i class="fas fa-user-clock me-2"></i> จัดการผู้ป่วยขาดนัด</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" id="action_schedule_id">
                    <input type="hidden" id="action_type">
                    
                    <div class="p-3 bg-light rounded border mb-3">
                        <small class="text-muted d-block">ผู้ป่วย</small>
                        <strong class="text-dark fs-6" id="actionPatientName">-</strong>
                    </div>

                    <div id="rescheduleFields" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">วันที่นัดหมายใหม่ <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="new_date" min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">เวลานัดหมายใหม่</label>
                            <input type="time" class="form-control" id="new_time" value="08:30">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">เหตุผล / ข้อความระบุ <span class="text-danger">*</span></label>
                        <select class="form-select mb-2" id="reason_preset">
                            <option value="">-- เลือกเหตุผลสำเร็จรูป --</option>
                            <option value="โทรติดต่อไม่ได้ / ปิดเครื่อง">โทรติดต่อไม่ได้ / ปิดเครื่อง</option>
                            <option value="ผู้ป่วยติดธุระ / ลืมวันนัด">ผู้ป่วยติดธุระ / ลืมวันนัด</option>
                            <option value="ผู้ป่วย Admit เข้ารักษาตัวในโรงพยาบาล">ผู้ป่วย Admit เข้ารักษาตัวในโรงพยาบาล</option>
                            <option value="ไปรับการรักษาต่อที่สถานพยาบาลอื่น">ไปรับการรักษาต่อที่สถานพยาบาลอื่น</option>
                            <option value="แพทย์มีคำสั่งให้หยุดยาชั่วคราว">แพทย์มีคำสั่งให้หยุดยาชั่วคราว</option>
                            <option value="ผู้ป่วยปฏิเสธการรักษา">ผู้ป่วยปฏิเสธการรักษา</option>
                        </select>
                        <textarea class="form-control" id="action_reason" rows="2" placeholder="ระบุรายละเอียดเหตุผลการเลื่อนหรือยกเลิก..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                    <button type="submit" class="btn btn-primary" id="btnActionSubmit"><i class="fas fa-save me-1"></i> บันทึกข้อมูล</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
    var actionModalEl = document.getElementById('actionModal');
    var actionModal = new bootstrap.Modal(actionModalEl);

    function actionNoShow(scheduleId, type, patientName) {
        $('#action_schedule_id').val(scheduleId);
        $('#action_type').val(type);
        $('#actionPatientName').text(patientName);
        $('#action_reason').val('');
        $('#reason_preset').val('');
        
        if (type === 'reschedule') {
            $('#actionTitle').html('<i class="fas fa-calendar-plus text-primary me-2"></i> เลื่อนวันนัดหมาย (Reschedule)');
            $('#btnActionSubmit').html('<i class="fas fa-calendar-check me-1"></i> บันทึกเลื่อนนัด');
            $('#rescheduleFields').show();
            $('#new_date').prop('required', true);
        } else {
            $('#actionTitle').html('<i class="fas fa-times-circle text-danger me-2"></i> ยกเลิกนัดหมาย (Cancel Appointment)');
            $('#btnActionSubmit').html('<i class="fas fa-trash me-1"></i> ยืนยันยกเลิกนัด');
            $('#rescheduleFields').hide();
            $('#new_date').prop('required', false);
        }
        
        actionModal.show();
    }

    function viewContactInfo(hn, patientName) {
        $.ajax({
            url: '<?= url('/api/patient/') ?>' + hn,
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                let p = res.data || res;
                if(p && (p.phone || p.hn)) {
                    let phone = p.phone || 'ไม่ระบุเบอร์โทรศัพท์';
                    Swal.fire({
                        title: 'ข้อมูลติดต่อผู้ป่วย',
                        html: `
                            <div class="text-start p-3 bg-light rounded">
                                <p class="mb-1"><strong>ผู้ป่วย:</strong> ${patientName}</p>
                                <p class="mb-1"><strong>HN:</strong> ${hn}</p>
                                <p class="mb-0"><strong>เบอร์โทรศัพท์:</strong> <span class="fs-5 text-primary fw-bold">${phone}</span></p>
                            </div>
                        `,
                        icon: 'info',
                        confirmButtonText: 'ปิด',
                        confirmButtonColor: '#0284c7'
                    });
                } else {
                    Swal.fire('ข้อผิดพลาด', 'ไม่พบข้อมูลติดต่อ', 'error');
                }
            }
        });
    }

    $(document).ready(function() {
        $('#reason_preset').change(function() {
            if($(this).val()) {
                $('#action_reason').val($(this).val());
            }
        });

        $('#frmNoShowAction').submit(function(e) {
            e.preventDefault();
            
            let data = {
                schedule_id: $('#action_schedule_id').val(),
                action_type: $('#action_type').val(),
                reason: $('#action_reason').val(),
                new_date: $('#new_date').val(),
                new_time: $('#new_time').val()
            };

            $.ajax({
                url: '<?= url('/api/noshow/update') ?>',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(res) {
                    if(res.success) {
                        Swal.fire({
                            title: 'สำเร็จ',
                            text: 'อัปเดตสถานะนัดหมายเรียบร้อยแล้ว',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('ผิดพลาด', res.message || 'ไม่สามารถดำเนินการได้', 'error');
                    }
                },
                error: function() {
                    Swal.fire('ผิดพลาด', 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์', 'error');
                }
            });
        });
    });
</script>
<?php $extraJs = ob_get_clean(); ?>
