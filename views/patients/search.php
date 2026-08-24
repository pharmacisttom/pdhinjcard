<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold mb-1"><i class="fas fa-search-plus text-primary me-2"></i> ค้นหาผู้ป่วยและประวัติการฉีดยา</h4>
            <p class="text-muted small mb-0">ค้นหาข้อมูลผู้ป่วยจากระบบ HIS เพื่อดูประวัติ สร้างบัตรใหม่ หรือบันทึกการฉีดยา</p>
        </div>
    </div>

    <!-- Search Box Card -->
    <div class="row mb-4">
        <div class="col-lg-8 offset-lg-2">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <label class="form-label fw-bold text-dark mb-2">
                        <i class="fas fa-id-card text-primary me-1"></i> ค้นหาด้วย HN, เลขบัตรประชาชน (CID 13 หลัก) หรือชื่อ-สกุล
                    </label>
                    <select class="form-control select2-patient-search" id="patientSearch" style="width: 100%;"></select>
                    <div class="d-flex align-items-center justify-content-between mt-2 text-muted small">
                        <span><i class="fas fa-info-circle me-1"></i> พิมพ์อย่างน้อย 2 ตัวอักษรเพื่อค้นหา</span>
                        <span>กด <kbd class="bg-light text-dark border">Ctrl+K</kbd> เพื่อค้นหาจากทุกหน้า</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Patient Header & Details Container (Hidden initially) -->
    <div class="row" id="patientHeaderContainer" style="display: none;">
        <div class="col-lg-10 offset-lg-1">
            
            <!-- Drug Allergy Alert Banner (Dynamic) -->
            <div id="allergyAlertContainer" class="mb-4"></div>

            <!-- Clinical Patient Banner -->
            <div class="card shadow-sm border-0 mb-4 overflow-hidden">
                <div class="card-header bg-gradient bg-light border-bottom py-3 d-flex justify-content-between align-items-center">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 fw-semibold">
                        <i class="fas fa-user-check me-1"></i> ข้อมูลเวชระเบียนผู้ป่วย
                    </span>
                    <a href="#" id="btnCreateCard" class="btn btn-primary btn-sm shadow-sm">
                        <i class="fas fa-plus-circle me-1"></i> สร้างบัตรฉีดยาใหม่
                    </a>
                </div>
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-auto text-center mb-3 mb-md-0">
                            <div class="avatar-circle" style="width: 76px; height: 76px; font-size: 2rem; border-radius: 20px;">
                                <i class="fas fa-user-injured"></i>
                            </div>
                        </div>
                        <div class="col">
                            <div class="d-flex flex-wrap align-items-baseline gap-2 mb-2">
                                <h3 class="fw-bold text-dark mb-0" id="lblPatientName">-</h3>
                                <span class="badge bg-light text-dark border font-monospace fs-6 px-3 py-1">HN: <strong id="lblHN">-</strong></span>
                            </div>
                            <div class="text-muted small d-flex flex-wrap gap-3">
                                <span><i class="far fa-id-card text-primary me-1"></i> CID: <strong id="lblCID" class="text-dark font-monospace">-</strong></span>
                                <span><i class="fas fa-birthday-cake text-primary me-1"></i> อายุ: <strong id="lblAge" class="text-dark">-</strong></span>
                                <span><i class="fas fa-phone-alt text-success me-1"></i> โทร: <strong id="lblPhone" class="text-dark">-</strong></span>
                                <span><i class="fas fa-file-medical-alt text-info me-1"></i> บัตร Active: <strong id="lblActiveCards" class="text-primary">-</strong> ใบ</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Patient Injection Cards History -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-dark"><i class="fas fa-history text-primary me-2"></i> ประวัติบัตรฉีดยาของผู้ป่วย</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tblPatientCards">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3" width="14%">วันที่เริ่มฉีด</th>
                                    <th width="16%">เลขที่บัตร</th>
                                    <th width="26%">รายการยา / ขนาดยา</th>
                                    <th width="12%">ความถี่</th>
                                    <th width="18%">ความคืบหน้าการฉีด</th>
                                    <th width="10%">สถานะ</th>
                                    <th class="text-center pe-3" width="4%">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody id="tblPatientCardsBody">
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">กำลังโหลดข้อมูล...</td>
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
    $('.select2-patient-search').select2({
        theme: 'bootstrap-5',
        placeholder: 'พิมพ์ HN, เลขบัตรประชาชน 13 หลัก, หรือชื่อ-สกุล...',
        minimumInputLength: 2,
        ajax: {
            url: '<?= url('/api/patient/search') ?>',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { q: params.term };
            },
            processResults: function (data) {
                return { results: data.results || [] };
            },
            cache: true
        }
    });

    $('.select2-patient-search').on('select2:select', function (e) {
        var data = e.params.data;
        var hn = data.id;
        loadPatientData(hn);
    });

    function loadPatientData(hn) {
        // Fetch patient details
        $.ajax({
            url: '<?= url('/api/patient/') ?>' + hn,
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                let p = res.data || res;
                if (p && p.hn) {
                    let fullName = p.fullname || ((p.prefix || '') + (p.fname || '') + ' ' + (p.lname || ''));
                    $('#lblPatientName').text(fullName);
                    $('#lblHN').text(p.hn);
                    $('#lblCID').text(p.cid_masked || p.cid || '-');
                    $('#lblAge').text(p.age || '-');
                    $('#lblPhone').text(p.phone || '-');
                    $('#lblActiveCards').text(p.active_cards ?? p.active_cards_count ?? 0);
                    
                    $('#btnCreateCard').attr('href', '<?= url('/injection/create') ?>&hn=' + encodeURIComponent(p.hn));
                    
                    // Allergy Alert
                    let allergyHtml = '';
                    let allergies = p.allergies || (p.allergy ? (Array.isArray(p.allergy) ? p.allergy : [p.allergy]) : []);
                    
                    if (allergies && allergies.length > 0) {
                        let allergyListHtml = allergies.map(function(item) {
                            if (typeof item === 'object' && item !== null) {
                                let agent = item.agent || item.drug_name || item.name || '-';
                                let symptom = item.symptom ? `<span class="text-dark ms-2"><i class="fas fa-heartbeat text-danger me-1"></i>อาการ: ${item.symptom}</span>` : '';
                                let severity = item.severity ? `<span class="badge bg-danger ms-2">${item.severity}</span>` : '';
                                return `
                                    <div class="d-flex flex-wrap align-items-center py-1 border-bottom border-danger border-opacity-10 last-border-0">
                                        <span class="fw-bold text-danger fs-6"><i class="fas fa-pills me-1"></i> ${agent}</span>
                                        ${symptom}
                                        ${severity}
                                    </div>
                                `;
                            } else {
                                return `
                                    <div class="py-1">
                                        <span class="fw-bold text-danger fs-6"><i class="fas fa-pills me-1"></i> ${item}</span>
                                    </div>
                                `;
                            }
                        }).join('');

                        allergyHtml = `
                            <div class="allergy-alert-banner">
                                <div class="d-flex align-items-start">
                                    <div class="me-3 pulse-icon text-danger pt-1">
                                        <i class="fas fa-exclamation-triangle fa-2x"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-2 text-danger"><i class="fas fa-shield-virus me-1"></i> คำเตือนความปลอดภัย: ผู้ป่วยมีประวัติแพ้ยา (Drug Allergy Alert)</h6>
                                        <div class="bg-white bg-opacity-75 rounded-3 p-3 border border-danger border-opacity-25 shadow-xs">
                                            ${allergyListHtml}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    } else {
                        allergyHtml = `
                            <div class="alert alert-success border-0 shadow-xs d-flex align-items-center mb-0 py-2">
                                <i class="fas fa-shield-alt text-success me-2 fs-5"></i>
                                <span class="small fw-semibold text-success">ไม่มีประวัติแพ้ยาในฐานข้อมูล</span>
                            </div>
                        `;
                    }
                    $('#allergyAlertContainer').html(allergyHtml);
                    
                    // Load patient's injection cards
                    loadPatientCards(p.hn);

                    $('#patientHeaderContainer').fadeIn();
                } else {
                    Swal.fire('ข้อผิดพลาด', 'ไม่พบข้อมูลผู้ป่วย', 'error');
                }
            },
            error: function() {
                Swal.fire('ข้อผิดพลาด', 'ไม่สามารถเชื่อมต่อฐานข้อมูลได้', 'error');
            }
        });
    }

    function loadPatientCards(hn) {
        $.ajax({
            url: '<?= url('/api/patient/') ?>' + hn + '/cards',
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                let tbody = $('#tblPatientCardsBody');
                tbody.empty();
                
                let cards = Array.isArray(res) ? res : (res.data || res.results || []);
                
                if (cards && cards.length > 0) {
                    cards.forEach(function(c) {
                        let completed = parseInt(c.completed_doses || 0);
                        let total = parseInt(c.total_doses || 1);
                        let pct = Math.min(100, Math.round((completed / total) * 100));
                        
                        let badgeClass = c.status === 'ACTIVE' ? 'bg-success' : 'bg-secondary';
                        
                        let tr = `
                            <tr>
                                <td class="ps-3">${c.start_date || '-'}</td>
                                <td class="fw-bold text-dark font-monospace">${c.card_no}</td>
                                <td>
                                    <div class="fw-bold text-primary">${c.drug_name}</div>
                                    <small class="text-muted">${c.dose} ${c.dose_unit} (${c.route})</small>
                                </td>
                                <td><span class="badge bg-light text-dark border">${c.frequency_type}</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2" style="min-width: 140px;">
                                        <div class="progress progress-modern flex-grow-1">
                                            <div class="progress-bar" style="width: ${pct}%"></div>
                                        </div>
                                        <small class="fw-bold font-monospace">${completed}/${total}</small>
                                    </div>
                                </td>
                                <td><span class="badge ${badgeClass} rounded-pill px-2">${c.status}</span></td>
                                <td class="text-center pe-3">
                                    <a href="/pdhinjcard/index.php?r=/print/card/${c.id}" target="_blank" class="btn btn-sm btn-outline-secondary" title="พิมพ์ใบนัด">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                        `;
                        tbody.append(tr);
                    });
                } else {
                    tbody.html('<tr><td colspan="7" class="text-center py-4 text-muted">ไม่พบประวัติบัตรฉีดยาสำหรับผู้ป่วยรายนี้</td></tr>');
                }
            },
            error: function() {
                $('#tblPatientCardsBody').html('<tr><td colspan="7" class="text-center py-4 text-danger">เกิดข้อผิดพลาดในการโหลดข้อมูลประวัติบัตร</td></tr>');
            }
        });
    }
});
</script>
<?php $extraJs = ob_get_clean(); ?>
