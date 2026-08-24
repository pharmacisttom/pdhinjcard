<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold mb-1"><i class="fas fa-user-cog text-primary me-2"></i> โปรไฟล์และข้อมูลส่วนตัว (My Profile)</h4>
            <p class="text-muted small mb-0">ตรวจสอบข้อมูลผู้ใช้งาน และเปลี่ยนรหัสผ่านสำหรับเข้าใช้งานระบบ</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- User Information Card -->
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center">
                    <div class="stat-icon-wrapper stat-icon-primary me-2" style="width: 32px; height: 32px; font-size: 0.95rem;">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h6 class="m-0 fw-bold text-dark">ข้อมูลบัญชีผู้ใช้</h6>
                </div>
                <div class="card-body p-4 text-center">
                    
                    <div class="avatar-circle mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2.2rem;">
                        <?= mb_substr($user['fullname'] ?? 'U', 0, 1, 'UTF-8') ?>
                    </div>
                    
                    <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($user['fullname'] ?? '') ?></h5>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 mb-4">
                        <?= htmlspecialchars($user['role_name'] ?? 'ไม่มีข้อมูล') ?>
                    </span>

                    <div class="text-start bg-light p-3 rounded border">
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">ชื่อผู้ใช้งาน (Username)</span>
                            <strong class="text-dark font-monospace"><?= htmlspecialchars($user['username'] ?? '') ?></strong>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">แผนก / หน่วยงาน</span>
                            <strong class="text-dark"><?= htmlspecialchars($user['department_name'] ?? 'ไม่ระบุ') ?></strong>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span class="text-muted">สถานะบัญชี</span>
                            <span class="status-badge badge-completed">ACTIVE</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Change Password Card -->
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center">
                    <div class="stat-icon-wrapper stat-icon-teal me-2" style="width: 32px; height: 32px; font-size: 0.95rem;">
                        <i class="fas fa-key"></i>
                    </div>
                    <h6 class="m-0 fw-bold text-dark">เปลี่ยนรหัสผ่าน (Change Password)</h6>
                </div>
                <div class="card-body p-4">
                    <form id="changePasswordForm">
                        <div class="mb-3">
                            <label class="form-label">รหัสผ่านปัจจุบัน (Current Password) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" class="form-control" name="current_password" required placeholder="กรอกรหัสผ่านเดิม">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">รหัสผ่านใหม่ (New Password) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-key text-muted"></i></span>
                                <input type="password" class="form-control" name="new_password" required placeholder="กรอกรหัสผ่านใหม่">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">ยืนยันรหัสผ่านใหม่ (Confirm Password) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fas fa-check text-muted"></i></span>
                                <input type="password" class="form-control" name="confirm_password" required placeholder="กรอกรหัสผ่านใหม่อีกครั้ง">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 shadow-sm">
                            <i class="fas fa-save me-1"></i> บันทึกรหัสผ่านใหม่
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('changePasswordForm');
    if(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const newPwd = form.new_password.value;
            const confPwd = form.confirm_password.value;
            
            if (newPwd !== confPwd) {
                Swal.fire('ข้อผิดพลาด', 'รหัสผ่านใหม่ไม่ตรงกัน กรุณาตรวจสอบอีกครั้ง', 'error');
                return;
            }
            
            const formData = new FormData(form);
            
            fetch('<?= url('/api/profile/password') ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'สำเร็จ',
                        text: data.message || 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        form.reset();
                    });
                } else {
                    Swal.fire('ข้อผิดพลาด', data.message || 'ไม่สามารถเปลี่ยนรหัสผ่านได้', 'error');
                }
            })
            .catch(() => {
                Swal.fire('ข้อผิดพลาด', 'เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์', 'error');
            });
        });
    }
});
</script>
