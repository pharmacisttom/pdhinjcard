<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-print text-primary me-2"></i> ศูนย์พิมพ์บัตรฉีดยา (Print Injection Cards)</h4>
                <p class="text-muted small mb-0">รายการบัตรนัดฉีดยาของผู้ป่วยทั้งหมดในระบบ สามารถค้นหา กรอง และพิมพ์ใบนัด A5 ได้ทันที</p>
            </div>
            <div>
                <a href="<?= url('/injection/create') ?>" class="btn btn-primary shadow-xs">
                    <i class="fas fa-plus-circle me-1"></i> สร้างบัตรฉีดยาใหม่
                </a>
            </div>
        </div>
    </div>

    <!-- Main All Cards DataTable -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <div class="stat-icon-wrapper stat-icon-primary me-2" style="width: 32px; height: 32px; font-size: 0.95rem;">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <h6 class="m-0 fw-bold text-dark">รายการบัตรฉีดยาที่ออกทั้งหมด (Total: <?= count($allCards ?? []) ?> ใบ)</h6>
                    </div>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover datatable align-middle mb-0" id="tblAllIssuedCards">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3" width="10%">วันที่เริ่ม</th>
                                    <th width="14%">เลขที่บัตร</th>
                                    <th width="10%">HN</th>
                                    <th width="18%">ชื่อ-สกุลผู้ป่วย</th>
                                    <th width="20%">ยาที่สั่งฉีด / ขนาดยา</th>
                                    <th width="14%">ความคืบหน้า</th>
                                    <th width="8%">สถานะ</th>
                                    <th class="text-center pe-3" width="6%">พิมพ์</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($allCards)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="fas fa-file-medical fa-3x mb-3 text-secondary opacity-50"></i>
                                        <div class="fw-semibold text-dark">ยังไม่มีรายการออกบัตรฉีดยาในระบบ</div>
                                        <small class="text-muted">คลิกปุ่ม "สร้างบัตรฉีดยาใหม่" เพื่อเริ่มสร้างบัตรนัด</small>
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php foreach ($allCards as $card): ?>
                                    <?php
                                        $completed = (int)($card['completed_doses'] ?? 0);
                                        $total = max(1, (int)($card['total_doses'] ?? 1));
                                        $pct = min(100, round(($completed / $total) * 100));
                                        
                                        $badgeClass = 'bg-secondary';
                                        if ($card['status'] === 'ACTIVE') $badgeClass = 'status-badge badge-completed';
                                        else if ($card['status'] === 'COMPLETED') $badgeClass = 'status-badge badge-completed';
                                        else if ($card['status'] === 'CANCELLED') $badgeClass = 'status-badge badge-cancelled';
                                        else if ($card['status'] === 'HOLD') $badgeClass = 'status-badge badge-rescheduled';
                                    ?>
                                    <tr>
                                        <td class="ps-3 text-muted small font-monospace">
                                            <?= !empty($card['start_date']) ? date('d/m/Y', strtotime($card['start_date'])) : '-' ?>
                                        </td>
                                        <td>
                                            <strong class="font-monospace text-dark"><?= htmlspecialchars($card['card_no']) ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border font-monospace"><?= htmlspecialchars($card['hn']) ?></span>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?= htmlspecialchars($card['patient_name']) ?></div>
                                            <?php if (!empty($card['doctor_name'])): ?>
                                                <small class="text-muted"><i class="fas fa-user-md me-1"></i> <?= htmlspecialchars($card['doctor_name']) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-primary"><?= htmlspecialchars($card['drug_name']) ?></div>
                                            <small class="text-muted">
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= htmlspecialchars($card['dose']) ?> <?= htmlspecialchars($card['dose_unit']) ?></span>
                                                <span class="ms-1"><?= htmlspecialchars($card['route']) ?></span>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2" style="min-width: 120px;">
                                                <div class="progress progress-modern flex-grow-1" style="height: 6px;">
                                                    <div class="progress-bar" style="width: <?= $pct ?>%"></div>
                                                </div>
                                                <small class="fw-bold font-monospace"><?= $completed ?>/<?= $card['total_doses'] ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="<?= $badgeClass ?>"><?= htmlspecialchars($card['status']) ?></span>
                                        </td>
                                        <td class="text-center pe-3">
                                            <a href="<?= url('/print/card/' . $card['id']) ?>" target="_blank" class="btn btn-sm btn-primary shadow-xs" title="พิมพ์ใบนัด A5">
                                                <i class="fas fa-print me-1"></i> A5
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
    </div>

</div>
