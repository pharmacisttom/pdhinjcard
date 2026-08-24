<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold">Dashboard ภาพรวมการให้บริการ</h4>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="card summary-card bg-primary text-white h-100">
                <div class="card-body text-center">
                    <h6 class="card-title">นัดฉีดวันนี้</h6>
                    <h2 class="mb-0 fw-bold"><?= $stats['today_appointments'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="card summary-card bg-success text-white h-100">
                <div class="card-body text-center">
                    <h6 class="card-title">ฉีดแล้ววันนี้</h6>
                    <h2 class="mb-0 fw-bold"><?= $stats['today_completed'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="card summary-card bg-warning text-dark h-100">
                <div class="card-body text-center">
                    <h6 class="card-title">รอฉีด</h6>
                    <h2 class="mb-0 fw-bold"><?= $stats['waiting'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="card summary-card bg-danger text-white h-100">
                <div class="card-body text-center">
                    <h6 class="card-title">ขาดนัดสะสม</h6>
                    <h2 class="mb-0 fw-bold"><?= $stats['no_show'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="card summary-card bg-info text-white h-100">
                <div class="card-body text-center">
                    <h6 class="card-title">ผู้ป่วย Active</h6>
                    <h2 class="mb-0 fw-bold"><?= $stats['active_patients'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-2 col-sm-4 col-6 mb-3">
            <div class="card summary-card bg-secondary text-white h-100">
                <div class="card-body text-center">
                    <h6 class="card-title">นัด 7 วันข้างหน้า</h6>
                    <h2 class="mb-0 fw-bold"><?= $stats['next_7_days'] ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Today's List -->
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="m-0 fw-bold text-pdh-blue"><i class="fas fa-list me-2"></i> รายการนัดฉีดยาวันนี้</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">เวลา</th>
                                    <th>HN</th>
                                    <th>ชื่อ-สกุล</th>
                                    <th>ยา / Dose</th>
                                    <th>สถานะ</th>
                                    <th class="text-center">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($todayList)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3 text-light"></i><br>
                                        ไม่มีรายการนัดหมายในวันนี้
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($todayList as $row): ?>
                                    <tr>
                                        <td class="ps-3"><?= substr($row['appointment_time'], 0, 5) ?></td>
                                        <td><?= htmlspecialchars($row['hn']) ?></td>
                                        <td><?= htmlspecialchars($row['patient_name']) ?></td>
                                        <td>
                                            <div class="fw-bold"><?= htmlspecialchars($row['drug_name']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($row['planned_dose']) ?> <?= htmlspecialchars($row['dose_unit']) ?> (<?= htmlspecialchars($row['route']) ?>)</small>
                                        </td>
                                        <td>
                                            <?php
                                                $badgeClass = 'bg-secondary';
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
                                        <td class="text-center">
                                            <a href="/pdhinjcard/injection/record?schedule_id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary" title="บันทึกการฉีด">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="/pdhinjcard/print/card/<?= $row['card_id'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="พิมพ์ใบนัด">
                                                <i class="fas fa-print"></i>
                                            </a>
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

        <!-- Charts -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="m-0 fw-bold text-pdh-blue"><i class="fas fa-chart-pie me-2"></i> สัดส่วนการฉีดยา</h6>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="drugChart" style="max-height: 250px;"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
$(document).ready(function() {
    var ctx = document.getElementById('drugChart').getContext('2d');
    var drugChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: <?= $chartLabelsJson ?>,
            datasets: [{
                data: <?= $chartValuesJson ?>,
                backgroundColor: [
                    '#0d6efd',
                    '#198754',
                    '#ffc107',
                    '#dc3545',
                    '#6f42c1',
                    '#6c757d'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>
<?php $extraJs = ob_get_clean(); ?>
