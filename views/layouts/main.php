<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'PDH Injection Card') ?></title>
    
    <!-- Google Fonts: Sarabun -->
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    
    <!-- Bootstrap Datepicker Thai -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="/pdhinjcard/public/assets/css/style.css" rel="stylesheet">
    
    <?php if (isset($extraCss)) echo $extraCss; ?>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <nav class="sidebar d-flex flex-column" style="width: 250px;">
        <div class="sidebar-brand text-white">
            <i class="fas fa-syringe me-2"></i> PDH Injection Card
        </div>
        
        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'dashboard') ? 'active' : '' ?>" href="/pdhinjcard/">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'search') ? 'active' : '' ?>" href="/pdhinjcard/patient/search">
                    <i class="fas fa-search me-2"></i> ค้นหาผู้ป่วย
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'create_card') ? 'active' : '' ?>" href="/pdhinjcard/injection/create">
                    <i class="fas fa-file-medical me-2"></i> สร้างบัตรฉีดยา
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'record') ? 'active' : '' ?>" href="/pdhinjcard/injection/record">
                    <i class="fas fa-syringe me-2"></i> บันทึกการฉีด
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'calendar') ? 'active' : '' ?>" href="/pdhinjcard/calendar">
                    <i class="fas fa-calendar-alt me-2"></i> ปฏิทินนัด
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'noshow') ? 'active' : '' ?>" href="/pdhinjcard/noshow">
                    <i class="fas fa-user-times me-2"></i> ผู้ป่วยขาดนัด
                </a>
            </li>
            
            <?php if (in_array($_SESSION['role_name'] ?? '', ['Super Admin', 'Pharmacist'])): ?>
            <li class="nav-item">
                <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'drug_master') ? 'active' : '' ?>" href="/pdhinjcard/drug">
                    <i class="fas fa-pills me-2"></i> Drug Injection Master
                </a>
            </li>
            <?php endif; ?>
            
            <li class="nav-item">
                <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'print_card') ? 'active' : '' ?>" href="/pdhinjcard/print">
                    <i class="fas fa-print me-2"></i> พิมพ์บัตรฉีดยา
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'reports') ? 'active' : '' ?>" href="/pdhinjcard/reports">
                    <i class="fas fa-chart-bar me-2"></i> รายงาน
                </a>
            </li>
            
            <?php if (in_array($_SESSION['role_name'] ?? '', ['Super Admin'])): ?>
            <li class="nav-item">
                <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'users') ? 'active' : '' ?>" href="/pdhinjcard/users">
                    <i class="fas fa-users me-2"></i> ผู้ใช้งาน
                </a>
            </li>
            <?php endif; ?>
            
            <li class="nav-item mt-auto mb-3">
                <a class="nav-link text-danger" href="/pdhinjcard/logout">
                    <i class="fas fa-sign-out-alt me-2"></i> ออกจากระบบ
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Content Wrapper -->
    <div class="flex-grow-1 d-flex flex-column" style="min-width: 0;">
        
        <!-- Topbar -->
        <header class="topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <img src="/pdhinjcard/img/pdh.png" alt="PDH Logo" height="45" class="me-3">
                <div>
                    <h5 class="mb-0 text-pdh-blue fw-bold">โรงพยาบาลปลวกแดง</h5>
                    <small class="text-muted"><?= htmlspecialchars(date('d/m/Y')) ?></small>
                </div>
            </div>
            
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle border-0 shadow-sm" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-2"></i>
                        <?= htmlspecialchars($_SESSION['fullname'] ?? 'User') ?>
                        <span class="badge bg-primary ms-1"><?= htmlspecialchars($_SESSION['role_name'] ?? 'Role') ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/pdhinjcard/profile"><i class="fas fa-user-cog me-2"></i> โปรไฟล์</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="/pdhinjcard/logout"><i class="fas fa-sign-out-alt me-2"></i> ออกจากระบบ</a></li>
                    </ul>
                </div>
            </div>
        </header>
        
        <!-- Page Content -->
        <main class="main-content flex-grow-1">
            <?= $content ?? '' ?>
        </main>
        
        <!-- Footer -->
        <?php
            // Fetch system settings for footer
            $dbPdo = \App\Core\Database::getInstance()->getConnection();
            $stmtSet = $dbPdo->query("SELECT setting_key, setting_value FROM system_settings WHERE setting_key IN ('system_version', 'developer_name')");
            $sysSettings = $stmtSet->fetchAll(\PDO::FETCH_KEY_PAIR);
            $sysVersion = $sysSettings['system_version'] ?? '1.0.0';
            $devName = $sysSettings['developer_name'] ?? 'ศูนย์คอมพิวเตอร์ โรงพยาบาลปลวกแดง';
        ?>
        <footer class="mt-auto py-3 bg-white border-top">
            <div class="container-fluid px-4">
                <div class="row align-items-center justify-content-between text-muted small">
                    <div class="col-auto">
                        <div class="text-start">
                            &copy; <?= date('Y') ?> โรงพยาบาลปลวกแดง (Pluak Daeng Hospital)
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="text-end">
                            <strong>Version <?= htmlspecialchars($sysVersion) ?></strong> (ปรับปรุงล่าสุด: <?= date('d/m/Y', filemtime(__FILE__)) ?>)<br>
                            Developed by <?= htmlspecialchars($devName) ?>
                            <?php if (($_SESSION['role_name'] ?? '') === 'Super Admin'): ?>
                            <a href="#" class="ms-2 text-muted" onclick="openSettingsModal()" title="ตั้งค่าระบบ"><i class="fas fa-cog"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        
    </div>
</div>

<?php if (($_SESSION['role_name'] ?? '') === 'Super Admin'): ?>
<!-- Settings Modal -->
<div class="modal fade" id="settingsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="frmSettings">
                <div class="modal-header bg-light">
                    <h5 class="modal-title fw-bold">ตั้งค่าระบบ (System Settings)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">System Version</label>
                        <input type="text" class="form-control" id="sys_version" value="<?= htmlspecialchars($sysVersion) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ผู้พัฒนาระบบ (Developer Name)</label>
                        <input type="text" class="form-control" id="dev_name" value="<?= htmlspecialchars($devName) ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> บันทึก</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Bootstrap Datepicker Thai -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.th.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Custom JS -->
<script>
    // Initialize common plugins
    $(document).ready(function() {
        $('.select2').select2({
            theme: 'bootstrap-5'
        });
        
        $('.datatable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/th.json',
            }
        });
        
        $('.datepicker').datepicker({
            format: 'dd/mm/yyyy',
            language: 'th',
            autoclose: true,
            todayHighlight: true
        });

        <?php if (($_SESSION['role_name'] ?? '') === 'Super Admin'): ?>
        $('#frmSettings').submit(function(e) {
            e.preventDefault();
            let data = {
                system_version: $('#sys_version').val(),
                developer_name: $('#dev_name').val()
            };
            $.ajax({
                url: '/pdhinjcard/api/settings/save',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(res) {
                    if(res.success) {
                        Swal.fire({
                            title: 'สำเร็จ',
                            text: 'บันทึกการตั้งค่าเรียบร้อยแล้ว',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    }
                },
                error: function() {
                    Swal.fire('ผิดพลาด', 'ไม่สามารถบันทึกการตั้งค่าได้', 'error');
                }
            });
        });
        <?php endif; ?>
    });

    <?php if (($_SESSION['role_name'] ?? '') === 'Super Admin'): ?>
    function openSettingsModal() {
        var modal = new bootstrap.Modal(document.getElementById('settingsModal'));
        modal.show();
    }
    <?php endif; ?>
</script>

<?php if (isset($extraJs)) echo $extraJs; ?>

</body>
</html>
