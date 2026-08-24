<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold mb-1"><i class="fas fa-shield-alt text-primary me-2"></i> ประวัติการใช้งานระบบ (System Audit Log)</h4>
            <p class="text-muted small mb-0">บันทึกประวัติการทำรายการ การสร้างบัตร การบันทึกการฉีด และการแก้ไขข้อมูลเพื่อความปลอดภัย</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover datatable align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3" width="18%">วันเวลา</th>
                                    <th width="15%">ผู้ใช้งาน</th>
                                    <th width="14%">โมดูล</th>
                                    <th width="16%">Action</th>
                                    <th width="22%">ข้อมูล / HN</th>
                                    <th width="15%">IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($logs as $log): ?>
                                <tr>
                                    <td class="ps-3 font-monospace text-muted small">
                                        <?= htmlspecialchars($log['created_at']) ?>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="fas fa-user-circle text-muted"></i>
                                            <strong class="text-dark font-monospace"><?= htmlspecialchars($log['username'] ?? 'System') ?></strong>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($log['module']) ?></span>
                                    </td>
                                    <td>
                                        <?php
                                            $act = strtoupper($log['action']);
                                            $badgeColor = 'bg-secondary';
                                            if (str_contains($act, 'CREATE') || str_contains($act, 'ADD')) $badgeColor = 'bg-success';
                                            else if (str_contains($act, 'UPDATE') || str_contains($act, 'EDIT') || str_contains($act, 'RECORD')) $badgeColor = 'bg-primary';
                                            else if (str_contains($act, 'DELETE') || str_contains($act, 'CANCEL')) $badgeColor = 'bg-danger';
                                        ?>
                                        <span class="badge <?= $badgeColor ?>"><?= htmlspecialchars($log['action']) ?></span>
                                    </td>
                                    <td>
                                        <span class="font-monospace fw-semibold text-dark"><?= htmlspecialchars($log['hn'] ?: $log['record_id']) ?></span>
                                    </td>
                                    <td class="text-muted small font-monospace"><?= htmlspecialchars($log['ip_address']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
