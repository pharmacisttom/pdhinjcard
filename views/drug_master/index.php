<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-pills text-primary me-2"></i> ทะเบียนยาฉีด (Drug Injection Master)</h4>
                <p class="text-muted small mb-0">จัดการรายการยาฉีด ขนาดยา วิธีการบริหารยา และเชื่อมโยงข้อมูลกับระบบ HIS</p>
            </div>
            <button class="btn btn-primary shadow-xs" onclick="openDrugModal()">
                <i class="fas fa-plus-circle me-1"></i> เพิ่มรายการยาฉีดใหม่
            </button>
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
                                    <th class="ps-3" width="12%">รหัสยา</th>
                                    <th width="28%">ชื่อสามัญ (Generic Name)</th>
                                    <th width="20%">ชื่อการค้า (Trade Name)</th>
                                    <th width="15%">ความแรง (Strength)</th>
                                    <th width="10%">วิธีฉีด (Route)</th>
                                    <th width="10%">สถานะ</th>
                                    <th class="text-center pe-3" width="5%">แก้ไข</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($drugs as $drug): ?>
                                <tr>
                                    <td class="ps-3">
                                        <span class="badge bg-light text-dark border font-monospace px-2 py-1"><?= htmlspecialchars($drug['drug_code'] ?? '-') ?></span>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-primary"><?= htmlspecialchars($drug['generic_name']) ?></div>
                                    </td>
                                    <td class="text-muted"><?= htmlspecialchars($drug['trade_name'] ?: '-') ?></td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace"><?= htmlspecialchars($drug['strength'] ?: '-') ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($drug['route'] ?: '-') ?></span>
                                    </td>
                                    <td>
                                        <?php if($drug['status'] == 'ACTIVE'): ?>
                                            <span class="status-badge badge-completed">ACTIVE</span>
                                        <?php else: ?>
                                            <span class="status-badge badge-cancelled">INACTIVE</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center pe-3">
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" 
                                                onclick='editDrug(<?= json_encode($drug) ?>)' title="แก้ไขข้อมูลยา">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if (($_SESSION['role_name'] ?? '') === 'Super Admin'): ?>
                                            <button class="btn btn-outline-danger" 
                                                onclick="deleteDrug(<?= $drug['id'] ?>, '<?= htmlspecialchars($drug['generic_name']) ?>')" title="ลบรายการยา">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php endif; ?>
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

<!-- Add/Edit Drug Modal -->
<div class="modal fade" id="drugModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <form id="frmDrug">
                <div class="modal-header bg-pdh-subtle text-primary border-bottom">
                    <h5 class="modal-title fw-bold" id="drugModalTitle"><i class="fas fa-pills me-2"></i> เพิ่มรายการยาฉีด</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" id="drug_id">
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">รหัสยา (Drug Code)</label>
                            <input type="text" class="form-control font-monospace" id="drug_code" placeholder="เช่น D-001">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">ค้นหาจาก HIS Himpro (พิมพ์รหัสหรือชื่อยา)</label>
                            <select class="form-select" id="generic_name_select" style="width: 100%;"></select>
                            <input type="hidden" id="generic_name">
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">ชื่อการค้า (Trade Name)</label>
                            <input type="text" class="form-control" id="trade_name" placeholder="เช่น Eprex, Recormon">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ความแรง (Strength)</label>
                            <input type="text" class="form-control font-monospace" id="strength" placeholder="e.g. 4000 IU">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">วิธีฉีด (Route)</label>
                            <select class="form-select fw-semibold" id="route">
                                <option value="">- เลือกวิธีฉีด -</option>
                                <option value="SC">SC (Subcutaneous)</option>
                                <option value="IM">IM (Intramuscular)</option>
                                <option value="IV">IV (Intravenous)</option>
                                <option value="ID">ID (Intradermal)</option>
                                <option value="IV/IM">IV / IM</option>
                                <option value="IV/IM/SC">IV / IM / SC</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Default Dose</label>
                            <input type="text" class="form-control" id="default_dose" placeholder="e.g. 4000">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">หน่วย Dose</label>
                            <input type="text" class="form-control" id="default_dose_unit" placeholder="e.g. IU, mg, ml">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Default Frequency</label>
                            <select class="form-select" id="default_frequency_type">
                                <option value="every_x_days">ทุก X วัน</option>
                                <option value="daily">ทุกวัน</option>
                                <option value="weekly">ทุกสัปดาห์</option>
                                <option value="every_x_weeks">ทุก X สัปดาห์</option>
                                <option value="monthly">ทุกเดือน</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">สถานะการใช้งาน</label>
                            <select class="form-select" id="status">
                                <option value="ACTIVE">ACTIVE (เปิดใช้งาน)</option>
                                <option value="INACTIVE">INACTIVE (ปิดการใช้งาน)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">คำแนะนำการเก็บรักษา / ผสมยา</label>
                            <input type="text" class="form-control" id="storage_instruction" placeholder="เช่น แช่ตู้เย็น 2-8 °C ห้ามแช่แข็ง">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ลิงก์คู่มือ / วิดีโอสาธิตการผสมยา (QR Code Reference Link)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-qrcode text-primary"></i></span>
                            <input type="url" class="form-control font-monospace" id="reference_link" placeholder="เช่น https://youtu.be/... หรือ https://hospital.com/drugs/mixing-guide">
                        </div>
                        <small class="text-muted"><i class="fas fa-info-circle me-1"></i> ลิงก์นี้จะถูกแปลงเป็น QR Code "สแกนวิธีผสมยา" บนใบนัดฉีดยา A5</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">คำเตือน / ข้อควรระวังพิเศษ</label>
                        <textarea class="form-control" id="warning_instruction" rows="2" placeholder="คำเตือนหรือข้อควรระวังพิเศษ..."></textarea>
                    </div>

                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> บันทึกข้อมูลยา</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
var drugModalEl = document.getElementById('drugModal');
var drugModal = new bootstrap.Modal(drugModalEl);

function openDrugModal() {
    $('#drug_id').val('');
    $('#frmDrug')[0].reset();
    $('#generic_name_select').val(null).trigger('change');
    $('#drugModalTitle').html('<i class="fas fa-pills me-2"></i> เพิ่มรายการยาฉีด');
    drugModal.show();
}

function editDrug(drug) {
    $('#drug_id').val(drug.id);
    $('#drug_code').val(drug.drug_code);
    $('#generic_name').val(drug.generic_name);
    
    // Set select2 value for generic name
    var option = new Option(drug.generic_name, drug.generic_name, true, true);
    $('#generic_name_select').append(option).trigger('change');
    
    $('#trade_name').val(drug.trade_name);
    $('#strength').val(drug.strength);
    $('#route').val(drug.route);
    $('#default_dose').val(drug.default_dose);
    $('#default_dose_unit').val(drug.default_dose_unit);
    $('#default_frequency_type').val(drug.default_frequency_type);
    $('#storage_instruction').val(drug.storage_instruction);
    $('#warning_instruction').val(drug.warning_instruction);
    $('#reference_link').val(drug.reference_link || '');
    $('#status').val(drug.status);
    
    $('#drugModalTitle').html('<i class="fas fa-edit me-2"></i> แก้ไขข้อมูลยา: ' + drug.generic_name);
    drugModal.show();
}

$(document).ready(function() {
    $('#generic_name_select').select2({
        theme: 'bootstrap-5',
        dropdownParent: $('#drugModal'),
        placeholder: 'พิมพ์เพื่อค้นหายาจาก HIS Himpro...',
        minimumInputLength: 2,
        ajax: {
            url: '<?= url('/api/drug/search-his') ?>',
            dataType: 'json',
            delay: 300,
            data: function (params) {
                return { q: params.term };
            },
            processResults: function (data) {
                return { results: data.results || [] };
            },
            cache: true
        },
        templateResult: function(item) {
            if (!item.id) return item.text;
            let code = item.drug_code || item.id || '';
            let name = item.name || item.text || '';
            let str = item.strength ? ` (${item.strength})` : '';
            return $(`<div><span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace me-2">${code}</span> <strong>${name}</strong>${str}</div>`);
        },
        templateSelection: function(item) {
            let code = item.drug_code || item.id || '';
            let name = item.name || item.text || '';
            return code ? `[${code}] ${name}` : name;
        }
    }).on('select2:select', function(e) {
        var selected = e.params.data;
        if(selected) {
            var code = selected.drug_code || selected.id || '';
            var name = selected.name || selected.text || '';
            
            $('#drug_code').val(code);
            $('#generic_name').val(name);
            $('#trade_name').val(name);
            
            if(selected.strength) {
                $('#strength').val(selected.strength);
            }
            if(selected.unit) {
                $('#default_dose_unit').val(selected.unit);
            } else if(selected.units) {
                $('#default_dose_unit').val(selected.units);
            }
        }
    });

    $('#frmDrug').submit(function(e) {
        e.preventDefault();
        
        let genName = $('#generic_name').val().trim();
        if(!genName) {
            Swal.fire('ข้อผิดพลาด', 'กรุณาระบุชื่อสามัญทางยา (Generic Name)', 'warning');
            return;
        }

        let data = {
            id: $('#drug_id').val(),
            drug_code: $('#drug_code').val(),
            generic_name: genName,
            trade_name: $('#trade_name').val(),
            strength: $('#strength').val(),
            route: $('#route').val(),
            default_dose: $('#default_dose').val(),
            default_dose_unit: $('#default_dose_unit').val(),
            default_frequency_type: $('#default_frequency_type').val(),
            storage_instruction: $('#storage_instruction').val(),
            warning_instruction: $('#warning_instruction').val(),
            reference_link: $('#reference_link').val(),
            status: $('#status').val()
        };

        $.ajax({
            url: '<?= url('/api/drug/save') ?>',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function(res) {
                if(res.success) {
                    Swal.fire({
                        title: 'สำเร็จ',
                        text: 'บันทึกข้อมูลยาฉีดเรียบร้อยแล้ว',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('ผิดพลาด', res.message || 'ไม่สามารถบันทึกข้อมูลได้', 'error');
                }
            },
            error: function(xhr) {
                let msg = 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.error) {
                    msg = xhr.responseJSON.error;
                }
                Swal.fire('ผิดพลาด', msg, 'error');
            }
        });
    });
});

function deleteDrug(drugId, drugName) {
    Swal.fire({
        title: 'ยืนยันการลบรายการยา',
        text: `ต้องการลบรายการยา "${drugName}" ใช่หรือไม่?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'ยืนยันการลบ',
        cancelButtonText: 'ยกเลิก',
        confirmButtonColor: '#ef4444'
    }).then((result) => {
        if(result.isConfirmed) {
            $.ajax({
                url: '<?= url('/api/drug/delete') ?>',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ id: drugId }),
                success: function(res) {
                    if(res.success) {
                        Swal.fire({
                            title: 'สำเร็จ',
                            text: res.message,
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('ผิดพลาด', res.message || 'ไม่สามารถลบข้อมูลได้', 'error');
                    }
                },
                error: function(xhr) {
                    let msg = 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    Swal.fire('ผิดพลาด', msg, 'error');
                }
            });
        }
    });
}
</script>
<?php $extraJs = ob_get_clean(); ?>
