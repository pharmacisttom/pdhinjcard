<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold">ปฏิทินนัดหมาย (Injection Calendar)</h4>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Event Modal -->
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-pdh-blue text-white">
                <h5 class="modal-title"><i class="fas fa-calendar-check me-2"></i> รายละเอียดการนัดหมาย</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                    <div class="col-4 text-muted">ผู้ป่วย:</div>
                    <div class="col-8 fw-bold"><span id="mPatientName"></span> (<span id="mHN"></span>)</div>
                </div>
                <div class="row mb-2">
                    <div class="col-4 text-muted">ยา:</div>
                    <div class="col-8 text-pdh-blue fw-bold" id="mDrugName"></div>
                </div>
                <div class="row mb-2">
                    <div class="col-4 text-muted">Dose:</div>
                    <div class="col-8 fw-bold text-danger" id="mPlannedDose"></div>
                </div>
                <div class="row mb-2">
                    <div class="col-4 text-muted">สถานะ:</div>
                    <div class="col-8 fw-bold" id="mStatus"></div>
                </div>
            </div>
            <div class="modal-footer">
                <a href="#" id="btnRecord" class="btn btn-primary"><i class="fas fa-edit me-1"></i> บันทึกการฉีด</a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
    var eventModal = new bootstrap.Modal(document.getElementById('eventModal'));

    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
            },
            themeSystem: 'bootstrap5',
            events: '/pdhinjcard/api/calendar/events',
            eventClick: function(info) {
                let props = info.event.extendedProps;
                
                $('#mHN').text(props.hn);
                $('#mPatientName').text(props.patient_name);
                $('#mDrugName').text(props.drug_name);
                $('#mPlannedDose').text(props.planned_dose);
                
                let badgeClass = 'bg-primary';
                if (props.status == 'COMPLETED') badgeClass = 'bg-success';
                if (props.status == 'RESCHEDULED') badgeClass = 'bg-warning text-dark';
                if (props.status == 'NO_SHOW') badgeClass = 'bg-danger';
                if (props.status == 'CANCELLED') badgeClass = 'bg-secondary';
                
                $('#mStatus').html(`<span class="badge ${badgeClass}">${props.status}</span>`);
                
                // Hide record button if completed or cancelled
                if (props.status == 'COMPLETED' || props.status == 'CANCELLED') {
                    $('#btnRecord').hide();
                } else {
                    $('#btnRecord').show();
                    $('#btnRecord').attr('href', '/pdhinjcard/injection/record?schedule_id=' + info.event.id);
                }

                eventModal.show();
            }
        });
        calendar.render();
    });
</script>
<style>
    .fc-event {
        cursor: pointer;
    }
</style>
<?php $extraJs = ob_get_clean(); ?>
