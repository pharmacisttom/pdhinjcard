<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h4 class="fw-bold">จัดการผู้ใช้งานระบบ</h4>
            <button class="btn btn-primary"><i class="fas fa-plus me-1"></i> เพิ่มผู้ใช้ใหม่</button>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover datatable align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ชื่อผู้ใช้งาน (Username)</th>
                                    <th>ชื่อ-สกุล</th>
                                    <th>สิทธิ์การใช้งาน (Role)</th>
                                    <th>แผนก</th>
                                    <th>สถานะ</th>
                                    <th>เข้าสู่ระบบล่าสุด</th>
                                    <th class="text-center">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($users as $u): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($u['username']) ?></td>
                                    <td><?= htmlspecialchars($u['fullname']) ?></td>
                                    <td>
                                        <span class="badge bg-primary"><?= htmlspecialchars($u['role_name']) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($u['department_name'] ?? '-') ?></td>
                                    <td>
                                        <?php if($u['status'] == 'ACTIVE'): ?>
                                            <span class="badge bg-success">ACTIVE</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">INACTIVE</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted text-sm">
                                        <?= $u['last_login'] ? htmlspecialchars($u['last_login']) : '-' ?>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary" title="แก้ไข">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </td>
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
