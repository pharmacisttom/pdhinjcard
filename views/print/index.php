<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold"><i class="fas fa-print me-2 text-primary"></i> พิมพ์บัตรฉีดยา</h4>
            <p class="text-muted">ค้นหาผู้ป่วยเพื่อพิมพ์บัตรฉีดยา (สำหรับนำกลับบ้าน หรือไปฉีดสถานพยาบาลอื่น)</p>
        </div>
    </div>

    <!-- Search Box -->
    <div class="row mb-4">
        <div class="col-md-8 offset-md-2">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <label class="form-label fw-bold">ค้นหาด้วย HN, CID, หรือชื่อ-สกุล</label>
                    <select class="form-control select2-patient-search" id="patientSearch"></select>
                </div>
            </div>
        </div>
    </div>

    <!-- Patient Header & Cards (Hidden initially) -->
    <div class="row" id="patientDataContainer" style="display: none;">
        <div class="col-md-10 offset-md-1">
            
            <!-- Patient Info -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-circle fa-3x text-pdh-blue me-3"></i>
                        <div>
                            <h5 class="fw-bold text-pdh-blue mb-1" id="lblPatientName"></h5>
                            <div class="text-muted">
                                <span class="me-3"><i class="fas fa-id-card me-1"></i> HN: <strong id="lblHN" class="text-dark"></strong></span>
                                <span><i class="far fa-id-badge me-1"></i> CID: <span id="lblCID"></span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cards Table -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-pdh-blue"><i class="fas fa-notes-medical me-2"></i> ประวัติบัตรฉีดยา</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">วันที่สร้าง</th>
                                    <th>เลขที่บัตร</th>
                                    <th>ยาที่สั่งฉีด</th>
                                    <th>จำนวนเข็ม (รวม)</th>
                                    <th>สถานะ</th>
                                    <th class="text-center">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody id="cardsTableBody">
                                <!-- Cards will be loaded here via JS -->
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
        placeholder: 'กรอก HN, CID, หรือชื่อ-สกุล...',
        minimumInputLength: 3,
        ajax: {
            url: '/pdhinjcard/api/patient/search',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term
                };
            },
            processResults: function (data) {
                return {
                    results: data.results
                };
            },
            cache: true
        }
    });

    $('.select2-patient-search').on('select2:select', function (e) {
        var hn = e.params.data.id;
        
        // Fetch patient details
        $.ajax({
            url: '/pdhinjcard/api/patient/' + hn,
            method: 'GET',
            success: function(patient) {
                $('#lblHN').text(patient.hn);
                $('#lblPatientName').text(patient.fullname);
                $('#lblCID').text(patient.cid_masked);
                
                loadPatientCards(hn);
            },
            error: function() {
                Swal.fire('Error', 'ไม่สามารถดึงข้อมูลผู้ป่วยได้', 'error');
            }
        });
    });
    
    function loadPatientCards(hn) {
        $.ajax({
            url: '/pdhinjcard/api/patient/' + hn + '/cards',
            method: 'GET',
            success: function(cards) {
                let tbody = $('#cardsTableBody');
                tbody.empty();
                
                if (cards.length === 0) {
                    tbody.append(`
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 text-light"></i><br>
                                ไม่พบประวัติบัตรฉีดยา
                            </td>
                        </tr>
                    `);
                } else {
                    cards.forEach(card => {
                        let statusBadge = card.status === 'ACTIVE' 
                            ? '<span class="badge bg-success">ใช้งาน</span>' 
                            : '<span class="badge bg-secondary">เสร็จสิ้น</span>';
                            
                        let tr = `
                            <tr>
                                <td class="ps-3">${formatDate(card.created_at)}</td>
                                <td><strong>${card.card_no}</strong></td>
                                <td>
                                    <div class="fw-bold">${card.drug_name}</div>
                                    <small class="text-muted">${card.strength} (${card.route})</small>
                                </td>
                                <td>${card.total_doses}</td>
                                <td>${statusBadge}</td>
                                <td class="text-center">
                                    <a href="/pdhinjcard/print/card/${card.id}" target="_blank" class="btn btn-sm btn-outline-primary" title="พิมพ์ใบนัด (A5)">
                                        <i class="fas fa-print me-1"></i> พิมพ์ใบสั่งยา
                                    </a>
                                </td>
                            </tr>
                        `;
                        tbody.append(tr);
                    });
                }
                
                $('#patientDataContainer').fadeIn();
            }
        });
    }
    
    function formatDate(datetimeStr) {
        if (!datetimeStr) return '';
        let d = new Date(datetimeStr);
        return d.toLocaleDateString('th-TH', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }
});
</script>
<?php $extraJs = ob_get_clean(); ?>
