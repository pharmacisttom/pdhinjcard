<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold">ประวัติการใช้งานระบบ (Audit Log)</h4>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover datatable align-middle text-sm" style="font-size: 0.9rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>วันเวลา</th>
                                    <th>ผู้ใช้</th>
                                    <th>โมดูล</th>
                                    <th>Action</th>
                                    <th>ข้อมูล/HN</th>
                                    <th>IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($logs as $log): ?>
                                <tr>
                                    <td><?= htmlspecialchars($log['created_at']) ?></td>
                                    <td><?= htmlspecialchars($log['username'] ?? 'System') ?></td>
                                    <td>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($log['module']) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($log['action']) ?></td>
                                    <td><?= htmlspecialchars($log['hn'] ?: $log['record_id']) ?></td>
                                    <td class="text-muted"><?= htmlspecialchars($log['ip_address']) ?></td>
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
