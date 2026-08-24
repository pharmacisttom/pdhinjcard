<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-chart-line text-primary me-2"></i> รายงานและสถิติการให้บริการ (Reports & Statistics)</h4>
                <p class="text-muted small mb-0">สรุปผลการมารับบริการฉีดยา อัตราการฉีดครบตามนัด และรายงานอาการไม่พึงประสงค์</p>
            </div>
            <div>
                <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                    <i class="fas fa-print me-1"></i> พิมพ์หน้ารายงาน
                </button>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form method="GET" action="/pdhinjcard/index.php" class="row g-3 align-items-end">
                        <input type="hidden" name="r" value="/reports">
                        <div class="col-md-3">
                            <label class="form-label">ประจำเดือน</label>
                            <select name="month" class="form-select">
                                <?php 
                                    $months = ['01'=>'มกราคม','02'=>'กุมภาพันธ์','03'=>'มีนาคม','04'=>'เมษายน','05'=>'พฤษภาคม','06'=>'มิถุนายน','07'=>'กรกฎาคม','08'=>'สิงหาคม','09'=>'กันยายน','10'=>'ตุลาคม','11'=>'พฤศจิกายน','12'=>'ธันวาคม'];
                                    foreach($months as $m => $name):
                                ?>
                                    <option value="<?= $m ?>" <?= ($month == $m) ? 'selected' : '' ?>><?= $name ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">ประจำปี (พ.ศ.)</label>
                            <select name="year" class="form-select">
                                <?php for($y = date('Y'); $y >= 2020; $y--): ?>
                                    <option value="<?= $y ?>" <?= ($year == $y) ? 'selected' : '' ?>><?= $y + 543 ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">เลือกรายการยา</label>
                            <select name="drug_id" class="form-select select2">
                                <option value="">-- ยาฉีดทุกรายการ (ทั้งหมด) --</option>
                                <?php foreach($drugs as $d): ?>
                                    <option value="<?= $d['id'] ?>" <?= ($drugId == $d['id']) ? 'selected' : '' ?>><?= htmlspecialchars($d['generic_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-1"></i> กรองข้อมูล</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php
        $totalAppt = $rateData['total_appointments'] ?? 0;
        $completedAppt = $rateData['completed'] ?? 0;
        $noShowAppt = $rateData['no_show'] ?? 0;
        $compRate = $totalAppt > 0 ? round(($completedAppt / $totalAppt) * 100, 1) : 0;
    ?>

    <!-- KPI Summary Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card stat-primary p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-label">นัดหมายทั้งหมดในเดือน</div>
                    <div class="stat-icon-wrapper stat-icon-primary"><i class="fas fa-calendar-check"></i></div>
                </div>
                <div class="stat-value text-primary"><?= number_format($totalAppt) ?> <small class="fs-6 text-muted">ครั้ง</small></div>
                <small class="text-muted">คิดเป็น 100% ของแผนการฉีด</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-success p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-label">มารับบริการฉีดสำเร็จ (Completion Rate)</div>
                    <div class="stat-icon-wrapper stat-icon-success"><i class="fas fa-check-double"></i></div>
                </div>
                <div class="stat-value text-success"><?= number_format($completedAppt) ?> <small class="fs-6 text-muted">(<?= $compRate ?>%)</small></div>
                <div class="progress progress-modern mt-2">
                    <div class="progress-bar bg-success" style="width: <?= $compRate ?>%"></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card stat-danger p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-label">ผู้ป่วยขาดนัด (No Show)</div>
                    <div class="stat-icon-wrapper stat-icon-danger"><i class="fas fa-user-times"></i></div>
                </div>
                <div class="stat-value text-danger"><?= number_format($noShowAppt) ?> <small class="fs-6 text-muted">ครั้ง</small></div>
                <small class="text-danger">คิดเป็น <?= $totalAppt > 0 ? round(($noShowAppt / $totalAppt) * 100, 1) : 0 ?>% ของนัดหมาย</small>
            </div>
        </div>
    </div>

    <!-- Reports Section -->
    <div class="row g-4 mb-4">
        <!-- Adverse Reactions Summary -->
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center">
                    <div class="stat-icon-wrapper stat-icon-danger me-2" style="width: 32px; height: 32px; font-size: 0.95rem;">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h6 class="m-0 fw-bold text-dark">สถิติและรายงานอาการไม่พึงประสงค์จากการใช้ยา (Adverse Drug Reactions)</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3" width="70%">อาการไม่พึงประสงค์ที่ตรวจพบ</th>
                                    <th class="text-end pe-3" width="30%">จำนวนครั้งที่พบ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($advData)): ?>
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-5">
                                        <i class="fas fa-shield-alt fa-3x text-success mb-2 opacity-50"></i>
                                        <div class="fw-semibold text-dark">ไม่พบประวัติอาการไม่พึงประสงค์ในเดือนนี้</div>
                                        <small class="text-muted">ผู้ป่วยทุกคนได้รับการดูแลและไม่มีผลข้างเคียงรุนแรง</small>
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach($advData as $adv): ?>
                                    <tr>
                                        <td class="ps-3">
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle me-2"><i class="fas fa-exclamation-circle"></i></span>
                                            <strong><?= htmlspecialchars($adv['adverse_reaction']) ?></strong>
                                        </td>
                                        <td class="text-end pe-3 fw-bold font-monospace text-danger">
                                            <?= number_format($adv['count']) ?> ครั้ง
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
    </div>
</div>
