<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold">รายงาน (Reports)</h4>
        </div>
    </div>

    <!-- Filter -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form method="GET" action="/pdhinjcard/reports" class="row g-3 align-items-end">
                        <div class="col-md-2">
                            <label class="form-label">เดือน</label>
                            <select name="month" class="form-select">
                                <?php 
                                    $months = ['01'=>'มกราคม','02'=>'กุมภาพันธ์','03'=>'มีนาคม','04'=>'เมษายน','05'=>'พฤษภาคม','06'=>'มิถุนายน','07'=>'กรกฎาคม','08'=>'สิงหาคม','09'=>'กันยายน','10'=>'ตุลาคม','11'=>'พฤศจิกายน','12'=>'ธันวาคม'];
                                    foreach($months as $m => $name):
                                ?>
                                    <option value="<?= $m ?>" <?= ($month == $m) ? 'selected' : '' ?>><?= $name ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">ปี</label>
                            <select name="year" class="form-select">
                                <?php for($y = date('Y'); $y >= 2020; $y--): ?>
                                    <option value="<?= $y ?>" <?= ($year == $y) ? 'selected' : '' ?>><?= $y + 543 ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">ยา</label>
                            <select name="drug_id" class="form-select select2">
                                <option value="">-- ทั้งหมด --</option>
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

    <!-- Report 1 -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="m-0 fw-bold text-pdh-blue"><i class="fas fa-chart-pie me-2"></i> อัตราการมารับบริการ (Injection Completion Rate)</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 text-center border-end">
                            <h2 class="text-primary fw-bold"><?= $rateData['total_appointments'] ?: 0 ?></h2>
                            <p class="text-muted mb-0">นัดหมายทั้งหมด</p>
                        </div>
                        <div class="col-6 text-center">
                            <h2 class="text-success fw-bold"><?= $rateData['completed'] ?: 0 ?></h2>
                            <p class="text-muted mb-0">มารับบริการ</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-12 text-center">
                            <h2 class="text-danger fw-bold"><?= $rateData['no_show'] ?: 0 ?></h2>
                            <p class="text-muted mb-0">ขาดนัด</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Report 2 -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="m-0 fw-bold text-pdh-blue"><i class="fas fa-exclamation-triangle me-2"></i> สถิติอาการไม่พึงประสงค์ (Adverse Reactions)</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">อาการ</th>
                                <th class="text-end pe-3">จำนวน (ครั้ง)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($advData)): ?>
                            <tr><td colspan="2" class="text-center text-muted py-4">ไม่มีประวัติอาการไม่พึงประสงค์ในเดือนนี้</td></tr>
                            <?php else: ?>
                                <?php foreach($advData as $adv): ?>
                                <tr>
                                    <td class="ps-3"><?= htmlspecialchars($adv['adverse_reaction']) ?></td>
                                    <td class="text-end pe-3 fw-bold text-danger"><?= $adv['count'] ?></td>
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
