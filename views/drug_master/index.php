<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4 class="fw-bold">Drug Injection Master (ทะเบียนยาฉีด)</h4>
            <button class="btn btn-primary" onclick="openDrugModal()"><i class="fas fa-plus me-1"></i> เพิ่มรายการยา</button>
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
                                    <th>รหัสยา</th>
                                    <th>ชื่อสามัญ (Generic Name)</th>
                                    <th>ชื่อการค้า (Trade Name)</th>
                                    <th>ความแรง (Strength)</th>
                                    <th>วิธีฉีด (Route)</th>
                                    <th>สถานะ</th>
                                    <th class="text-center">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($drugs as $drug): ?>
                                <tr>
                                    <td><?= htmlspecialchars($drug['drug_code'] ?? '-') ?></td>
                                    <td class="fw-bold text-pdh-blue"><?= htmlspecialchars($drug['generic_name']) ?></td>
                                    <td><?= htmlspecialchars($drug['trade_name'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($drug['strength'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($drug['route'] ?? '-') ?></td>
                                    <td>
                                        <?php if($drug['status'] == 'ACTIVE'): ?>
                                            <span class="badge bg-success">ACTIVE</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">INACTIVE</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary" 
                                            onclick='editDrug(<?= json_encode($drug) ?>)' title="แก้ไข">
                                            <i class="fas fa-edit"></i>
                                        </button>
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

<!-- Modal -->
<div class="modal fade" id="drugModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="frmDrug">
                <div class="modal-header bg-pdh-light-blue text-pdh-blue">
                    <h5 class="modal-title fw-bold" id="drugModalTitle">เพิ่มรายการยา</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="drug_id">
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">รหัสยา (Drug Code)</label>
                            <input type="text" class="form-control" id="drug_code">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">ค้นหาจาก HIS (พิมพ์รหัสหรือชื่อยา)</label>
                            <select class="form-select" id="generic_name_select" style="width: 100%;"></select>
                            <input type="hidden" id="generic_name">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">ชื่อการค้า (Trade Name)</label>
                            <input type="text" class="form-control" id="trade_name">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ความแรง (Strength)</label>
                            <input type="text" class="form-control" id="strength" placeholder="e.g. 4000 IU">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">วิธีฉีด (Route)</label>
                            <select class="form-select" id="route">
                                <option value="">- เลือกวิธีฉีด -</option>
                                <option value="IV">IV (Intravenous)</option>
                                <option value="IM">IM (Intramuscular)</option>
                                <option value="SC">SC (Subcutaneous)</option>
                                <option value="ID">ID (Intradermal)</option>
                                <option value="IV/IM">IV / IM</option>
                                <option value="IV/IM/SC">IV / IM / SC</option>
                                <option value="อื่นๆ">อื่นๆ (Other)</option>
                            </select>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="form-label">คำแนะนำการเก็บรักษา (Storage Instruction)</label>
                        <textarea class="form-control" id="storage_instruction" rows="2"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">คำแนะนำสำหรับผู้ป่วย (Patient Instruction)</label>
                        <textarea class="form-control" id="patient_instruction" rows="2"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ลิงก์อ้างอิงข้อมูลยา (Reference Link สำหรับสร้าง QR Code ให้สแกน)</label>
                        <input type="url" class="form-control" id="reference_link" placeholder="https://example.com/drug-info">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">สถานะ</label>
                        <select class="form-select" id="status">
                            <option value="ACTIVE">ACTIVE</option>
                            <option value="INACTIVE">INACTIVE</option>
                        </select>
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
    var drugModal = new bootstrap.Modal(document.getElementById('drugModal'));

    function openDrugModal() {
        $('#frmDrug')[0].reset();
        $('#drug_id').val('');
        $('#generic_name').val('');
        $('#generic_name_select').empty().trigger('change');
        $('#drugModalTitle').text('เพิ่มรายการยา');
        drugModal.show();
    }

    function editDrug(drug) {
        $('#frmDrug')[0].reset();
        $('#drug_id').val(drug.id);
        $('#drug_code').val(drug.drug_code);
        $('#generic_name').val(drug.generic_name);
        
        // Populate select2
        var option = new Option(drug.generic_name, drug.generic_name, true, true);
        $('#generic_name_select').empty().append(option).trigger('change');
        
        $('#trade_name').val(drug.trade_name);
        $('#strength').val(drug.strength);
        $('#route').val(drug.route);
        $('#storage_instruction').val(drug.storage_instruction);
        $('#patient_instruction').val(drug.patient_instruction);
        $('#reference_link').val(drug.reference_link);
        $('#status').val(drug.status);
        
        $('#drugModalTitle').text('แก้ไขรายการยา');
        drugModal.show();
    }

    $(document).ready(function() {
        $('#generic_name_select').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#drugModal'),
            placeholder: 'พิมพ์รหัสหรือชื่อยา...',
            minimumInputLength: 2,
            ajax: {
                url: '/pdhinjcard/api/drug/search-his',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return { q: params.term };
                },
                processResults: function (data) {
                    return { results: data.results };
                }
            }
        }).on('select2:select', function (e) {
            var data = e.params.data;
            $('#drug_code').val(data.drug_code);
            $('#generic_name').val(data.name);
            $('#trade_name').val(data.name);
            $('#strength').val(data.strength);
            
            // Route logic based on dosage_form
            let route = '';
            let form = (data.dosage_form || '').toLowerCase();
            if (form.includes('inj')) route = 'IV/IM/SC';
            $('#route').val(route);
        });

        $('#frmDrug').submit(function(e) {
            e.preventDefault();
            
            let data = {
                id: $('#drug_id').val(),
                drug_code: $('#drug_code').val(),
                generic_name: $('#generic_name').val(),
                trade_name: $('#trade_name').val(),
                strength: $('#strength').val(),
                route: $('#route').val(),
                storage_instruction: $('#storage_instruction').val(),
                patient_instruction: $('#patient_instruction').val(),
                reference_link: $('#reference_link').val(),
                status: $('#status').val()
            };

            $.ajax({
                url: '/pdhinjcard/api/drug/save',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(res) {
                    if(res.success) {
                        Swal.fire({
                            title: 'สำเร็จ',
                            text: 'บันทึกข้อมูลยาเรียบร้อยแล้ว',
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
