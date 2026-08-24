<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h4 class="fw-bold mb-1"><i class="fas fa-users-cog text-primary me-2"></i> จัดการผู้ใช้งานระบบ (User Management)</h4>
                <p class="text-muted small mb-0">กำหนดสิทธิ์การเข้าใช้งานระบบ สำหรับแพทย์ เภสัชกร พยาบาล และผู้ดูแลระบบ</p>
            </div>
            <button class="btn btn-primary shadow-xs" onclick="openUserModal()">
                <i class="fas fa-user-plus me-1"></i> เพิ่มผู้ใช้งานใหม่
            </button>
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
                                    <th class="ps-3" width="16%">ชื่อผู้ใช้งาน (Username)</th>
                                    <th width="22%">ชื่อ-สกุล</th>
                                    <th width="16%">สิทธิ์การใช้งาน (Role)</th>
                                    <th width="14%">แผนก / หน่วยงาน</th>
                                    <th width="10%">สถานะ</th>
                                    <th width="12%">เข้าสู่ระบบล่าสุด</th>
                                    <th class="text-center pe-3" width="10%">จัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($users as $u): ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-circle" style="width: 30px; height: 30px; font-size: 0.75rem;">
                                                <?= mb_substr($u['fullname'] ?? 'U', 0, 1, 'UTF-8') ?>
                                            </div>
                                            <strong class="font-monospace text-dark"><?= htmlspecialchars($u['username']) ?></strong>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= htmlspecialchars($u['fullname']) ?></div>
                                        <?php if(!empty($u['professional_license'])): ?>
                                            <small class="text-muted">ใบประกอบ: <?= htmlspecialchars($u['professional_license']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1"><?= htmlspecialchars($u['role_name']) ?></span>
                                    </td>
                                    <td class="text-muted"><?= htmlspecialchars($u['department_name'] ?? '-') ?></td>
                                    <td>
                                        <?php if($u['status'] == 'ACTIVE'): ?>
                                            <span class="status-badge badge-completed">ACTIVE</span>
                                        <?php else: ?>
                                            <span class="status-badge badge-cancelled">INACTIVE</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted small font-monospace">
                                        <?= $u['last_login'] ? htmlspecialchars($u['last_login']) : '-' ?>
                                    </td>
                                    <td class="text-center pe-3">
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" onclick='editUser(<?= json_encode($u) ?>)' title="แก้ไขข้อมูล">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <?php if((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
                                            <button class="btn btn-outline-danger" onclick="deleteUser(<?= $u['id'] ?>, '<?= htmlspecialchars($u['username']) ?>')" title="ลบ/ระงับบัญชี">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php endif; ?>
                                        </div>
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

<!-- Add/Edit User Modal -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg">
            <form id="frmUser">
                <div class="modal-header bg-pdh-subtle text-primary border-bottom">
                    <h5 class="modal-title fw-bold" id="userModalTitle"><i class="fas fa-user-plus me-2"></i> เพิ่มผู้ใช้งานใหม่</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" id="user_id">
                    
                    <div class="mb-3">
                        <label class="form-label">ชื่อผู้ใช้งาน (Username) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-user text-muted"></i></span>
                            <input type="text" class="form-control" id="u_username" placeholder="เช่น nurse_somchai" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ชื่อ-นามสกุล <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-id-card text-muted"></i></span>
                            <input type="text" class="form-control" id="u_fullname" placeholder="เช่น พว.สมชาย ใจดี" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" id="lblPassword">รหัสผ่าน <span class="text-danger" id="pwdRequiredStar">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" class="form-control" id="u_password" placeholder="กำหนดรหัสผ่านอย่างน้อย 6 ตัวอักษร">
                        </div>
                        <small class="text-muted" id="pwdHint" style="display: none;"><i class="fas fa-info-circle me-1"></i> เว้นว่างไว้หากไม่ต้องการเปลี่ยนรหัสผ่านเดิม</small>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">สิทธิ์การใช้งาน (Role) <span class="text-danger">*</span></label>
                            <select class="form-select" id="u_role_id" required>
                                <?php foreach($roles as $r): ?>
                                    <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">สถานะการใช้งาน</label>
                            <select class="form-select" id="u_status">
                                <option value="ACTIVE">ACTIVE (ใช้งานได้)</option>
                                <option value="INACTIVE">INACTIVE (ระงับชั่วคราว)</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">แผนก / ห้องตรวจ</label>
                            <select class="form-select" id="u_department_id">
                                <option value="">-- ไม่ระบุ --</option>
                                <?php foreach($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">เลขที่ใบประกอบวิชาชีพ</label>
                            <input type="text" class="form-control font-monospace" id="u_license" placeholder="เช่น ว.12345">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> บันทึกข้อมูลผู้ใช้</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
var userModalEl = document.getElementById('userModal');
var userModal = new bootstrap.Modal(userModalEl);

function openUserModal() {
    $('#user_id').val('');
    $('#frmUser')[0].reset();
    $('#u_status').val('ACTIVE');
    $('#userModalTitle').html('<i class="fas fa-user-plus me-2"></i> เพิ่มผู้ใช้งานใหม่');
    $('#pwdRequiredStar').show();
    $('#u_password').prop('required', true);
    $('#pwdHint').hide();
    userModal.show();
}

function editUser(user) {
    $('#user_id').val(user.id);
    $('#u_username').val(user.username);
    $('#u_fullname').val(user.fullname);
    $('#u_password').val('');
    $('#u_password').prop('required', false);
    $('#pwdRequiredStar').hide();
    $('#pwdHint').show();
    $('#u_role_id').val(user.role_id);
    $('#u_department_id').val(user.department_id || '');
    $('#u_license').val(user.professional_license || '');
    $('#u_status').val(user.status);
    
    $('#userModalTitle').html('<i class="fas fa-user-edit me-2"></i> แก้ไขข้อมูลผู้ใช้: ' + user.username);
    userModal.show();
}

function deleteUser(userId, username) {
    Swal.fire({
        title: 'ยืนยันการลบหรือระงับบัญชี',
        text: `ต้องการลบหรือระงับบัญชี "${username}" ใช่หรือไม่?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'ยืนยัน',
        cancelButtonText: 'ยกเลิก',
        confirmButtonColor: '#ef4444'
    }).then((result) => {
        if(result.isConfirmed) {
            $.ajax({
                url: '<?= url('/api/users/delete') ?>',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ id: userId }),
                success: function(res) {
                    if(res.success) {
                        Swal.fire({
                            title: 'สำเร็จ',
                            text: res.message,
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('ผิดพลาด', res.message || 'ไม่สามารถดำเนินการได้', 'error');
                    }
                },
                error: function() {
                    Swal.fire('ผิดพลาด', 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์', 'error');
                }
            });
        }
    });
}

$(document).ready(function() {
    $('#frmUser').submit(function(e) {
        e.preventDefault();

        let data = {
            id: $('#user_id').val(),
            username: $('#u_username').val(),
            fullname: $('#u_fullname').val(),
            password: $('#u_password').val(),
            role_id: $('#u_role_id').val(),
            department_id: $('#u_department_id').val(),
            professional_license: $('#u_license').val(),
            status: $('#u_status').val()
        };

        $.ajax({
            url: '<?= url('/api/users/save') ?>',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function(res) {
                if(res.success) {
                    Swal.fire({
                        title: 'สำเร็จ',
                        text: res.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('ผิดพลาด', res.message || 'ไม่สามารถบันทึกได้', 'error');
                }
            },
            error: function(xhr) {
                let msg = 'เกิดข้อผิดพลาดในการบันทึกข้อมูล';
                if(xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                Swal.fire('ผิดพลาด', msg, 'error');
            }
        });
    });
});
</script>
<?php $extraJs = ob_get_clean(); ?>
