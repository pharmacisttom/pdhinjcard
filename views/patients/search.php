<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold">ค้นหาผู้ป่วย</h4>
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

    <!-- Patient Header (Hidden initially) -->
    <div class="row" id="patientHeaderContainer" style="display: none;">
        <div class="col-md-10 offset-md-1">
            
            <div id="allergyAlertContainer"></div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2 text-center">
                            <i class="fas fa-user-injured fa-5x text-pdh-blue mb-3"></i>
                        </div>
                        <div class="col-md-10">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h4 class="fw-bold text-pdh-blue mb-1" id="lblPatientName"></h4>
                                    <div class="text-muted mb-2">
                                        <span class="me-3"><i class="fas fa-id-card me-1"></i> HN: <strong id="lblHN" class="text-dark"></strong></span>
                                        <span class="me-3"><i class="far fa-id-badge me-1"></i> CID: <span id="lblCID"></span></span>
                                    </div>
                                </div>
                                <div>
                                    <a href="#" id="btnCreateCard" class="btn btn-primary"><i class="fas fa-plus me-1"></i> สร้างบัตรฉีดยา</a>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="row mt-3">
                                <div class="col-md-4 mb-2">
                                    <div class="text-muted small">อายุ</div>
                                    <div class="fw-bold" id="lblAge"></div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="text-muted small">เบอร์โทรศัพท์</div>
                                    <div class="fw-bold" id="lblPhone"></div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="text-muted small">บัตรนัดฉีดยา (Active)</div>
                                    <div class="fw-bold text-pdh-blue"><span id="lblActiveCards"></span> ใบ</div>
                                </div>
                            </div>
                        </div>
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
        var data = e.params.data;
        var hn = data.id;
        
        // Fetch patient details
        $.ajax({
            url: '/pdhinjcard/api/patient/' + hn,
            method: 'GET',
            success: function(patient) {
                $('#lblHN').text(patient.hn);
                $('#lblPatientName').text(patient.fullname);
                $('#lblCID').text(patient.cid_masked);
                $('#lblAge').text(patient.age);
                $('#lblPhone').text(patient.phone);
                $('#lblActiveCards').text(patient.active_cards_count);
                
                $('#btnCreateCard').attr('href', '/pdhinjcard/injection/create?hn=' + patient.hn);
                
                // Handle Allergy
                $('#allergyAlertContainer').empty();
                if (patient.allergy && patient.allergy.length > 0) {
                    let allergyText = patient.allergy.map(a => a.agent + ' (' + a.symptom + ')').join(', ');
                    let alertHtml = `
                        <div class="alert alert-danger shadow-sm border-0 d-flex align-items-center" role="alert">
                            <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                            <div>
                                <h5 class="alert-heading mb-1 fw-bold">ผู้ป่วยมีประวัติแพ้ยา!</h5>
                                <p class="mb-0">แพ้ยา: <strong>${allergyText}</strong></p>
                            </div>
                        </div>
                    `;
                    $('#allergyAlertContainer').html(alertHtml);
                }

                $('#patientHeaderContainer').fadeIn();
            },
            error: function() {
                Swal.fire('Error', 'ไม่สามารถดึงข้อมูลผู้ป่วยได้', 'error');
            }
        });
    });
});
</script>
<?php $extraJs = ob_get_clean(); ?>
