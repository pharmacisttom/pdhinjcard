<div class="container-fluid">
    
    <!-- Page Header & Quick Actions -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1"><i class="fas fa-tachometer-alt text-primary me-2"></i> Dashboard ภาพรวมการให้บริการ</h4>
            <p class="text-muted small mb-0">สรุปข้อมูลการนัดฉีดยา ประจำวันที่ <strong><?= date('d/m/Y') ?></strong></p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= url('/patient/search') ?>" class="btn btn-outline-primary shadow-xs">
                <i class="fas fa-search-plus me-1"></i> ค้นหาผู้ป่วย
            </a>
            <a href="<?= url('/injection/create') ?>" class="btn btn-primary shadow-xs">
                <i class="fas fa-plus-circle me-1"></i> สร้างบัตรฉีดยาใหม่
            </a>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2">
            <div class="stat-card stat-primary h-100 p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-label">นัดฉีดวันนี้</div>
                    <div class="stat-icon-wrapper stat-icon-primary">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                </div>
                <div class="stat-value text-primary"><?= number_format($stats['today_appointments'] ?? 0) ?></div>
                <small class="text-muted"><i class="far fa-clock me-1"></i> รวมทุกรายการวันนี้</small>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="stat-card stat-success h-100 p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-label">ฉีดแล้ววันนี้</div>
                    <div class="stat-icon-wrapper stat-icon-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="stat-value text-success"><?= number_format($stats['today_completed'] ?? 0) ?></div>
                <small class="text-success"><i class="fas fa-arrow-up me-1"></i> บันทึกผลแล้ว</small>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="stat-card stat-warning h-100 p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-label">รอฉีดวันนี้</div>
                    <div class="stat-icon-wrapper stat-icon-warning">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                </div>
                <div class="stat-value text-warning"><?= number_format($stats['waiting'] ?? 0) ?></div>
                <small class="text-muted"><i class="fas fa-user-clock me-1"></i> รอดำเนินการ</small>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="stat-card stat-danger h-100 p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-label">ขาดนัดสะสม</div>
                    <div class="stat-icon-wrapper stat-icon-danger">
                        <i class="fas fa-user-times"></i>
                    </div>
                </div>
                <div class="stat-value text-danger"><?= number_format($stats['no_show'] ?? 0) ?></div>
                <a href="<?= url('/noshow') ?>" class="small text-danger text-decoration-none fw-semibold">ติดตามผู้ป่วย &rarr;</a>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="stat-card stat-teal h-100 p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-label">ผู้ป่วย Active</div>
                    <div class="stat-icon-wrapper stat-icon-teal">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="stat-value text-dark"><?= number_format($stats['active_patients'] ?? 0) ?></div>
                <small class="text-muted"><i class="fas fa-id-card me-1"></i> มีใบนัดกำลังใช้</small>
            </div>
        </div>

        <div class="col-6 col-md-4 col-xl-2">
            <div class="stat-card stat-info h-100 p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-label">นัด 7 วันหน้า</div>
                    <div class="stat-icon-wrapper stat-icon-info">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                </div>
                <div class="stat-value text-primary"><?= number_format($stats['next_7_days'] ?? 0) ?></div>
                <a href="<?= url('/calendar') ?>" class="small text-primary text-decoration-none fw-semibold">ดูปฏิทิน &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Main Content Section -->
    <div class="row g-4">
        <!-- Today's List Table -->
        <div class="col-xl-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon-wrapper stat-icon-primary me-2" style="width: 34px; height: 34px; font-size: 1rem;">
                            <i class="fas fa-list-ul"></i>
                        </div>
                        <h6 class="m-0 fw-bold text-dark">รายการนัดฉีดยาวันนี้ (<?= date('d/m/Y') ?>)</h6>
                    </div>

                    <!-- Instant Filter Search & Status Filter -->
                    <div class="d-flex align-items-center gap-2">
                        <div class="input-group input-group-sm" style="max-width: 220px;">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" id="todaySearchInput" class="form-control bg-light border-start-0" placeholder="ค้นหา HN, ชื่อ, ยา...">
                        </div>
                    </div>
                </div>

                <!-- Status Filter Pills -->
                <div class="px-3 pt-2 pb-2 bg-light border-bottom d-flex flex-wrap gap-2 align-items-center">
                    <span class="text-muted small fw-semibold">สถานะ:</span>
                    <button class="btn btn-sm btn-white border filter-btn active" data-filter="all">ทั้งหมด</button>
                    <button class="btn btn-sm btn-white border filter-btn" data-filter="APPOINTMENT">รอฉีด</button>
                    <button class="btn btn-sm btn-white border filter-btn" data-filter="COMPLETED">ฉีดแล้ว</button>
                    <button class="btn btn-sm btn-white border filter-btn" data-filter="RESCHEDULED">เลื่อนนัด</button>
                    <button class="btn btn-sm btn-white border filter-btn" data-filter="NO_SHOW">ขาดนัด</button>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 480px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0" id="tblTodayAppointments">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th class="ps-3" width="12%">เวลานัด</th>
                                    <th width="14%">HN</th>
                                    <th width="24%">ชื่อ-สกุล</th>
                                    <th width="26%">ยา / ขนาดยา</th>
                                    <th width="12%">สถานะ</th>
                                    <th class="text-center pe-3" width="12%">ดำเนินการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($todayList)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <div class="mb-3 text-secondary opacity-50">
                                            <i class="fas fa-clipboard-check fa-4x"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark">ไม่มีรายการนัดหมายในวันนี้</h6>
                                        <p class="small text-muted mb-0">สามารถสร้างบัตรนัดใหม่ หรือค้นหาผู้ป่วยเพื่อดูประวัติย้อนหลังได้</p>
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($todayList as $row): ?>
                                    <tr class="appointment-row" data-status="<?= htmlspecialchars($row['status']) ?>">
                                        <td class="ps-3 fw-bold text-dark">
                                            <i class="far fa-clock me-1 text-muted"></i>
                                            <?= substr($row['appointment_time'], 0, 5) ?> น.
                                        </td>
                                        <td>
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
                                                <span class="ms-1"><?= htmlspecialchars($row['route']) ?></span>
                                            </small>
                                        </td>
                                        <td>
                                            <?php
                                                $badgeClass = 'badge-cancelled';
                                                switch($row['status']) {
                                                    case 'APPOINTMENT': $badgeClass = 'badge-appointment'; break;
                                                    case 'COMPLETED': $badgeClass = 'badge-completed'; break;
                                                    case 'RESCHEDULED': $badgeClass = 'badge-rescheduled'; break;
                                                    case 'NO_SHOW': $badgeClass = 'badge-noshow'; break;
                                                    case 'CANCELLED': $badgeClass = 'badge-cancelled'; break;
                                                }
                                            ?>
                                            <span class="status-badge <?= $badgeClass ?>"><?= htmlspecialchars($row['status']) ?></span>
                                        </td>
                                        <td class="text-center pe-3">
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= url('/injection/record') ?>&schedule_id=<?= $row['id'] ?>" class="btn btn-primary" title="บันทึกการฉีดยา">
                                                    <i class="fas fa-syringe"></i> ฉีด
                                                </a>
                                                <a href="<?= url('/print/card/' . $row['card_id']) ?>" target="_blank" class="btn btn-outline-secondary" title="พิมพ์ใบนัด A5">
                                                    <i class="fas fa-print"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts & Summary Section -->
        <div class="col-xl-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 d-flex align-items-center">
                    <div class="stat-icon-wrapper stat-icon-teal me-2" style="width: 34px; height: 34px; font-size: 1rem;">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h6 class="m-0 fw-bold text-dark">สัดส่วนชนิดยาฉีด (เดือนนี้)</h6>
                </div>
                <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">
                    <div style="position: relative; width: 100%; max-width: 260px; height: 260px;">
                        <canvas id="drugChart"></canvas>
                    </div>
                    <div class="mt-4 w-100 pt-3 border-top text-center text-muted small">
                        <i class="fas fa-info-circle text-primary me-1"></i> แสดงข้อมูลสัดส่วนยาฉีดที่สั่งจ่ายในรอบเดือนปัจจุบัน
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php ob_start(); ?>
<script>
$(document).ready(function() {
    // Doughnut Chart for Drug Distribution
    var ctx = document.getElementById('drugChart');
    if (ctx) {
        var drugChart = new Chart(ctx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: <?= $chartLabelsJson ?? '[]' ?>,
                datasets: [{
                    data: <?= $chartDataJson ?? '[]' ?>,
                    backgroundColor: [
                        '#0284c7', '#0d9488', '#10b981', '#f59e0b', '#8b5cf6', 
                        '#ec4899', '#3b82f6', '#14b8a6', '#6366f1', '#64748b'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            padding: 14,
                            font: {
                                family: "'Prompt', 'Sarabun', sans-serif",
                                size: 11
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleFont: { family: "'Prompt', sans-serif" },
                        bodyFont: { family: "'Plus Jakarta Sans', sans-serif" },
                        padding: 10,
                        cornerRadius: 8
                    }
                }
            }
        });
    }

    // Instant Search in Today's Appointment Table
    $('#todaySearchInput').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $("#tblTodayAppointments tbody tr.appointment-row").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });

    // Status Filter Buttons
    $('.filter-btn').on('click', function() {
        $('.filter-btn').removeClass('active btn-primary text-white').addClass('btn-white text-dark');
        $(this).addClass('active btn-primary text-white').removeClass('btn-white text-dark');
        
        var selectedStatus = $(this).data('filter');
        if (selectedStatus === 'all') {
            $('#tblTodayAppointments tbody tr.appointment-row').show();
        } else {
            $('#tblTodayAppointments tbody tr.appointment-row').each(function() {
                var rowStatus = $(this).data('status');
                if (rowStatus === selectedStatus) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        }
    });
});
</script>
<?php $extraJs = ob_get_clean(); ?>
