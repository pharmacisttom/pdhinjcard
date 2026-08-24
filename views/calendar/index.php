<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-calendar-alt text-primary me-2"></i> ปฏิทินนัดหมายฉีดยา (Injection Calendar)</h4>
                <p class="text-muted small mb-0">แสดงตารางการนัดฉีดยาประจำวัน สัปดาห์ และเดือน พร้อมคลิกเพื่อดูรายละเอียด</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="status-badge badge-appointment"><i class="fas fa-clock"></i> รอฉีด</span>
                <span class="status-badge badge-completed"><i class="fas fa-check"></i> ฉีดแล้ว</span>
                <span class="status-badge badge-noshow"><i class="fas fa-times"></i> ขาดนัด</span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Event Detail Modal -->
<div class="modal fade" id="eventModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-pdh-subtle text-primary border-bottom">
                <h5 class="modal-title fw-bold"><i class="fas fa-calendar-check me-2"></i> รายละเอียดการนัดหมาย</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                    <div class="avatar-circle me-3" style="width: 48px; height: 48px; font-size: 1.25rem;">
                        <i class="fas fa-user-injured"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-0" id="mPatientName">-</h5>
                        <div class="text-muted small">HN: <strong class="text-dark font-monospace" id="mHN">-</strong></div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <small class="text-muted d-block">ยาที่ฉีด</small>
                        <strong class="text-primary fs-6" id="mDrugName">-</strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">ขนาดยา (Dose)</small>
                        <strong class="text-dark fs-6" id="mPlannedDose">-</strong>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <small class="text-muted d-block">สถานะ</small>
                        <div id="mStatus"></div>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">เวลานัด</small>
                        <strong class="text-dark" id="mTime">-</strong>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                <a href="#" id="btnRecord" class="btn btn-primary"><i class="fas fa-syringe me-1"></i> บันทึกการฉีดยา</a>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
    var eventModalEl = document.getElementById('eventModal');
    var eventModal = new bootstrap.Modal(eventModalEl);

    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'th',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
            },
            buttonText: {
                today: 'วันนี้',
                month: 'เดือน',
                week: 'สัปดาห์',
                day: 'วัน',
                list: 'รายการ'
            },
            themeSystem: 'bootstrap5',
            events: '<?= url('/api/calendar/events') ?>',
            eventTimeFormat: {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            },
            eventDidMount: function(info) {
                // Apply soft styling to events
                info.el.style.borderRadius = '6px';
                info.el.style.padding = '2px 6px';
                info.el.style.fontWeight = '500';
                info.el.style.fontSize = '0.82rem';
                info.el.style.border = 'none';
                info.el.style.boxShadow = '0 1px 3px rgba(0,0,0,0.1)';
            },
            eventClick: function(info) {
                let props = info.event.extendedProps;
                
                $('#mHN').text(props.hn || '-');
                $('#mPatientName').text(props.patient_name || '-');
                $('#mDrugName').text(props.drug_name || '-');
                $('#mPlannedDose').text(props.planned_dose || '-');
                $('#mTime').text(info.event.start ? info.event.start.toLocaleTimeString('th-TH', {hour: '2-digit', minute:'2-digit'}) + ' น.' : '-');
                
                let badgeHtml = '';
                if (props.status == 'COMPLETED') {
                    badgeHtml = '<span class="status-badge badge-completed">ฉีดแล้ว</span>';
                } else if (props.status == 'RESCHEDULED') {
                    badgeHtml = '<span class="status-badge badge-rescheduled">เลื่อนนัด</span>';
                } else if (props.status == 'NO_SHOW') {
                    badgeHtml = '<span class="status-badge badge-noshow">ขาดนัด</span>';
                } else if (props.status == 'CANCELLED') {
                    badgeHtml = '<span class="status-badge badge-cancelled">ยกเลิก</span>';
                } else {
                    badgeHtml = '<span class="status-badge badge-appointment">รอฉีด</span>';
                }
                
                $('#mStatus').html(badgeHtml);
                
                // Hide record button if already completed or cancelled
                if (props.status == 'COMPLETED' || props.status == 'CANCELLED') {
                    $('#btnRecord').hide();
                } else {
                    $('#btnRecord').show();
                    $('#btnRecord').attr('href', '<?= url('/injection/record') ?>&schedule_id=' + encodeURIComponent(info.event.id));
                }

                eventModal.show();
            }
        });
        calendar.render();
    });
</script>
<style>
    .fc .fc-toolbar-title {
        font-family: 'Prompt', sans-serif;
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
    }
    .fc .fc-button-primary {
        background-color: #0284c7;
        border-color: #0284c7;
        border-radius: 8px;
        font-size: 0.85rem;
    }
    .fc .fc-button-primary:hover, .fc .fc-button-primary:active {
        background-color: #0369a1 !important;
        border-color: #0369a1 !important;
    }
    .fc .fc-daygrid-day-number {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 600;
        color: #475569;
    }
</style>
<?php $extraJs = ob_get_clean(); ?>
