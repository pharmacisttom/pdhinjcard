<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold">จัดการผู้ป่วยขาดนัด (No Show)</h4>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover datatable align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>HN</th>
                                    <th>ชื่อ-สกุล</th>
                                    <th>ยา / Dose</th>
                                    <th>วันที่นัดเดิม</th>
                                    <th>ขาดนัด (วัน)</th>
                                    <th class="text-center">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($noShows as $row): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($row['hn']) ?></td>
                                    <td><?= htmlspecialchars($row['patient_name']) ?></td>
                                    <td>
                                        <div class="fw-bold text-pdh-blue"><?= htmlspecialchars($row['drug_name']) ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($row['planned_dose']) ?> <?= htmlspecialchars($row['dose_unit']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars(date('d/m/Y', strtotime($row['appointment_date']))) ?></td>
                                    <td>
                                        <?php 
                                            $badge = 'bg-danger';
                                            if ($row['days_overdue'] <= 3) $badge = 'bg-warning text-dark';
                                            else if ($row['days_overdue'] <= 7) $badge = 'bg-orange text-white'; // assuming orange exists
                                        ?>
                                        <span class="badge <?= $badge ?> rounded-pill px-3"><?= htmlspecialchars($row['days_overdue']) ?> วัน</span>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                            Action
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                            <li><a class="dropdown-item" href="#" onclick="actionNoShow(<?= $row['id'] ?>, 'reschedule', '<?= htmlspecialchars($row['patient_name']) ?>')"><i class="fas fa-calendar-plus text-primary me-2"></i> เลื่อนนัด (Reschedule)</a></li>
                                            <li><a class="dropdown-item" href="#" onclick="actionNoShow(<?= $row['id'] ?>, 'cancel', '<?= htmlspecialchars($row['patient_name']) ?>')"><i class="fas fa-times text-danger me-2"></i> ยกเลิกนัด (Cancel)</a></li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li><a class="dropdown-item" href="/pdhinjcard/api/patient/<?= $row['hn'] ?>" target="_blank"><i class="fas fa-phone-alt text-success me-2"></i> ดูเบอร์โทรติดต่อ</a></li>
                                        </ul>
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

<!-- Action Modal -->
<div class="modal fade" id="actionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="frmNoShowAction">
                <div class="modal-header bg-pdh-light-blue">
                    <h5 class="modal-title text-pdh-blue fw-bold" id="actionTitle">จัดการขาดนัด</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="action_schedule_id">
                    <input type="hidden" id="action_type">
                    
                    <p class="mb-3">ผู้ป่วย: <strong id="actionPatientName"></strong></p>

                    <div id="rescheduleFields" style="display: none;">
                        <div class="mb-3">
                            <label class="form-label">วันที่นัดใหม่ <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="new_date" min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">เวลานัดใหม่</label>
                            <input type="time" class="form-control" id="new_time">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">เหตุผล / หมายเหตุ <span class="text-danger">*</span></label>
                        <select class="form-select mb-2" id="reason_preset">
                            <option value="">-- เลือกเหตุผล (ถ้ามี) --</option>
                            <option value="ติดต่อไม่ได้">ติดต่อไม่ได้</option>
                            <option value="ผู้ป่วยลืม">ผู้ป่วยลืม</option>
                            <option value="Admit">ผู้ป่วย Admit</option>
                            <option value="ไปโรงพยาบาลอื่น">ไปโรงพยาบาลอื่น</option>
                            <option value="แพทย์สั่งหยุดยา">แพทย์สั่งหยุดยา</option>
                        </select>
                        <textarea class="form-control" id="action_reason" rows="2" placeholder="ระบุเหตุผลที่เลื่อนหรือยกเลิกนัด" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> บันทึก</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
    var actionModal = new bootstrap.Modal(document.getElementById('actionModal'));

    function actionNoShow(scheduleId, type, patientName) {
        $('#frmNoShowAction')[0].reset();
        $('#action_schedule_id').val(scheduleId);
        $('#action_type').val(type);
        $('#actionPatientName').text(patientName);
        
        if (type === 'reschedule') {
            $('#actionTitle').text('เลื่อนนัด (Reschedule)');
            $('#rescheduleFields').show();
            $('#new_date').attr('required', true);
        } else {
            $('#actionTitle').text('ยกเลิกนัด (Cancel)');
            $('#rescheduleFields').hide();
            $('#new_date').removeAttr('required');
        }
        
        actionModal.show();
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
                action: $('#action_type').val(),
                reason: $('#action_reason').val(),
                new_date: $('#new_date').val(),
                new_time: $('#new_time').val()
            };

            $.ajax({
                url: '/pdhinjcard/api/noshow/update',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(res) {
                    if(res.success) {
                        Swal.fire({
                            title: 'สำเร็จ',
                            text: 'บันทึกการจัดการเรียบร้อยแล้ว',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    }
                },
                error: function() {
                    Swal.fire('ผิดพลาด', 'ไม่สามารถบันทึกข้อมูลได้', 'error');
                }
            });
        });
    });
</script>
<?php $extraJs = ob_get_clean(); ?>
