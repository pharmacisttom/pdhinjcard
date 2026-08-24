<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'PDH Injection Card') ?> - โรงพยาบาลปลวกแดง</title>
    
    <!-- Google Fonts: Prompt & Sarabun & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Prompt:wght@300;400;500;600;700&family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <!-- Select2 & Bootstrap 5 Theme -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    
    <!-- Bootstrap Datepicker Thai -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" rel="stylesheet">
    
    <!-- SweetAlert2 Theme -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- Custom Medical CSS -->
    <link href="/pdhinjcard/public/assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
    
    <?php if (isset($extraCss)) echo $extraCss; ?>
</head>
<body>

<!-- Sidebar Mobile Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="d-flex min-vh-100">
    <!-- Sidebar -->
    <aside class="sidebar" id="appSidebar">
        <!-- Brand -->
        <div class="sidebar-brand">
            <div class="brand-logo-wrap">
                <img src="/pdhinjcard/public/img/pdh.png" alt="PDH" style="max-height: 32px; max-width: 32px;" onerror="this.src='/pdhinjcard/img/pdh.png'">
            </div>
            <div>
                <div class="brand-title">PDH Injection</div>
                <div class="brand-subtitle">ระบบบัตรฉีดยาตามนัด</div>
            </div>
        </div>
        
        <!-- Navigation Container -->
        <div class="sidebar-nav-container">
            
            <div class="nav-category">บริการผู้ป่วย (Patient Services)</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'dashboard') ? 'active' : '' ?>" href="<?= url('/dashboard') ?>">
                        <i class="fas fa-chart-pie nav-icon"></i>
                        <span>Dashboard ภาพรวม</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'search') ? 'active' : '' ?>" href="<?= url('/patient/search') ?>">
                        <i class="fas fa-search-plus nav-icon"></i>
                        <span>ค้นหาผู้ป่วย / ประวัติ</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'create_card') ? 'active' : '' ?>" href="<?= url('/injection/create') ?>">
                        <i class="fas fa-file-medical nav-icon"></i>
                        <span>สร้างบัตรฉีดยา</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'record') ? 'active' : '' ?>" href="<?= url('/injection/record') ?>">
                        <i class="fas fa-syringe nav-icon"></i>
                        <span>บันทึกการฉีดยา</span>
                    </a>
                </li>
            </ul>

            <div class="nav-category">ตารางนัด & ติดตาม (Appointments)</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'calendar') ? 'active' : '' ?>" href="<?= url('/calendar') ?>">
                        <i class="fas fa-calendar-alt nav-icon"></i>
                        <span>ปฏิทินนัดหมาย</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'noshow') ? 'active' : '' ?>" href="<?= url('/noshow') ?>">
                        <i class="fas fa-user-clock nav-icon"></i>
                        <span>ผู้ป่วยขาดนัด (No Show)</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'print_card') ? 'active' : '' ?>" href="<?= url('/print') ?>">
                        <i class="fas fa-print nav-icon"></i>
                        <span>พิมพ์บัตรฉีดยา (A5)</span>
                    </a>
                </li>
            </ul>

            <div class="nav-category">ข้อมูลหลัก & สถิติ (Master & Stats)</div>
            <ul class="nav flex-column">
                <?php if (in_array($_SESSION['role_name'] ?? '', ['Super Admin', 'Pharmacist'])): ?>
                <li class="nav-item">
                    <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'drug_master') ? 'active' : '' ?>" href="<?= url('/drug') ?>">
                        <i class="fas fa-pills nav-icon"></i>
                        <span>ทะเบียนยาฉีด (Master)</span>
                    </a>
                </li>
                <?php endif; ?>
                
                <li class="nav-item">
                    <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'reports') ? 'active' : '' ?>" href="<?= url('/reports') ?>">
                        <i class="fas fa-chart-line nav-icon"></i>
                        <span>รายงาน & สถิติ</span>
                    </a>
                </li>
            </ul>

            <?php if (in_array($_SESSION['role_name'] ?? '', ['Super Admin'])): ?>
            <div class="nav-category">การดูแลระบบ (System Admin)</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'users') ? 'active' : '' ?>" href="<?= url('/users') ?>">
                        <i class="fas fa-users-cog nav-icon"></i>
                        <span>จัดการผู้ใช้งาน</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (isset($activeMenu) && $activeMenu == 'audit_log') ? 'active' : '' ?>" href="<?= url('/audit-log') ?>">
                        <i class="fas fa-shield-alt nav-icon"></i>
                        <span>ประวัติการใช้งาน</span>
                    </a>
                </li>
            </ul>
            <?php endif; ?>

            <div class="mt-4 pt-3 border-top border-secondary border-opacity-25">
                <a class="nav-link text-danger-emphasis bg-danger bg-opacity-10 rounded" href="<?= url('/logout') ?>">
                    <i class="fas fa-sign-out-alt nav-icon text-danger"></i>
                    <span>ออกจากระบบ</span>
                </a>
            </div>

        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-grow-1 d-flex flex-column min-w-0" style="min-width: 0;">
        
        <!-- Topbar -->
        <header class="topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light border-0 d-lg-none" id="sidebarToggleBtn" type="button" title="เมนู">
                    <i class="fas fa-bars fs-5"></i>
                </button>
                
                <div class="d-none d-md-flex align-items-center gap-2">
                    <a href="<?= url('/patient/search') ?>" class="topbar-search-trigger" title="ค้นหาผู้ป่วยด่วน (Ctrl+K)">
                        <i class="fas fa-search me-2 text-muted"></i>
                        <span>ค้นหา HN หรือชื่อผู้ป่วย...</span>
                        <kbd>Ctrl+K</kbd>
                    </a>
                </div>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                
                <!-- Thai Live Digital Clock -->
                <div class="digital-clock-badge d-none d-sm-flex">
                    <i class="far fa-clock text-primary"></i>
                    <span id="liveClockDisplay"><?= date('d/m/Y H:i:s') ?></span>
                </div>

                <!-- User Dropdown -->
                <div class="dropdown">
                    <div class="user-avatar-pill" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="avatar-circle">
                            <?= mb_substr($_SESSION['fullname'] ?? 'U', 0, 1, 'UTF-8') ?>
                        </div>
                        <div class="d-none d-md-block text-start" style="line-height: 1.2;">
                            <div class="fw-bold text-dark" style="font-size: 0.85rem;"><?= htmlspecialchars($_SESSION['fullname'] ?? 'User') ?></div>
                            <small class="text-muted" style="font-size: 0.72rem;"><?= htmlspecialchars($_SESSION['role_name'] ?? 'Staff') ?></small>
                        </div>
                        <i class="fas fa-chevron-down ms-1 text-muted" style="font-size: 0.7rem;"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow-md border-0 mt-2">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold text-dark"><?= htmlspecialchars($_SESSION['fullname'] ?? 'User') ?></div>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= htmlspecialchars($_SESSION['role_name'] ?? 'Role') ?></span>
                        </li>
                        <li><a class="dropdown-item py-2" href="<?= url('/profile') ?>"><i class="fas fa-user-cog me-2 text-primary"></i> โปรไฟล์ของฉัน</a></li>
                        <?php if (($_SESSION['role_name'] ?? '') === 'Super Admin'): ?>
                        <li><a class="dropdown-item py-2" href="#" onclick="openSettingsModal()"><i class="fas fa-sliders-h me-2 text-secondary"></i> ตั้งค่าระบบ</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2 text-danger" href="<?= url('/logout') ?>"><i class="fas fa-sign-out-alt me-2"></i> ออกจากระบบ</a></li>
                    </ul>
                </div>
            </div>
        </header>
        
        <!-- Main Page Content -->
        <main class="main-content flex-grow-1">
            <?= $content ?? '' ?>
        </main>
        
        <!-- Footer -->
        <?php
            $dbPdo = \App\Core\Database::getInstance()->getConnection();
            $stmtSet = $dbPdo->query("SELECT setting_key, setting_value FROM system_settings WHERE setting_key IN ('system_version', 'developer_name')");
            $sysSettings = $stmtSet->fetchAll(\PDO::FETCH_KEY_PAIR);
            $sysVersion = $sysSettings['system_version'] ?? '1.0.0';
            $devName = $sysSettings['developer_name'] ?? 'ศูนย์คอมพิวเตอร์ โรงพยาบาลปลวกแดง';
        ?>
        <footer class="mt-auto py-3 bg-white border-top">
            <div class="container-fluid px-4">
                <div class="row align-items-center justify-content-between text-muted small">
                    <div class="col-12 col-md-auto mb-2 mb-md-0">
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <i class="fas fa-hospital-alt text-primary"></i>
                            <span>&copy; <?= date('Y') ?> <strong>โรงพยาบาลปลวกแดง</strong> (Pluak Daeng Hospital)</span>
                            <span class="text-muted">|</span>
                            <a href="<?= url('/pdpa') ?>" class="text-primary fw-semibold text-decoration-none">
                                <i class="fas fa-user-shield me-1"></i> นโยบายคุ้มครองข้อมูลส่วนบุคคล (PDPA)
                            </a>
                        </div>
                    </div>
                    <div class="col-12 col-md-auto">
                        <div class="text-md-end">
                            <span class="badge bg-light text-dark border me-2">v<?= htmlspecialchars($sysVersion) ?></span>
                            <span>พัฒนาโดย <?= htmlspecialchars($devName) ?></span>
                            <?php if (($_SESSION['role_name'] ?? '') === 'Super Admin'): ?>
                            <a href="#" class="ms-2 text-primary text-decoration-none" onclick="openSettingsModal()" title="ตั้งค่าระบบ"><i class="fas fa-cog"></i></a>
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
        <div class="modal-content border-0 shadow-lg">
            <form id="frmSettings">
                <div class="modal-header bg-pdh-subtle text-primary border-bottom">
                    <h5 class="modal-title fw-bold"><i class="fas fa-sliders-h me-2"></i> ตั้งค่าระบบ (System Settings)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">System Version (เวอร์ชันระบบ)</label>
                        <input type="text" class="form-control" id="sys_version" value="<?= htmlspecialchars($sysVersion) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ผู้พัฒนาระบบ (Developer Name)</label>
                        <input type="text" class="form-control" id="dev_name" value="<?= htmlspecialchars($devName) ?>" required>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> บันทึกการตั้งค่า</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- Bootstrap Datepicker Thai -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/locales/bootstrap-datepicker.th.min.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Live Digital Thai Clock
    function updateClock() {
        const now = new Date();
        const thMonths = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
        const day = String(now.getDate()).padStart(2, '0');
        const month = thMonths[now.getMonth()];
        const year = now.getFullYear() + 543;
        const time = now.toLocaleTimeString('th-TH', { hour12: false });
        const clockEl = document.getElementById('liveClockDisplay');
        if (clockEl) {
            clockEl.textContent = `${day} ${month} ${year} ${time}`;
        }
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Responsive Sidebar Toggle
    const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
    const appSidebar = document.getElementById('appSidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggleBtn && appSidebar && sidebarOverlay) {
        sidebarToggleBtn.addEventListener('click', function() {
            appSidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        });
        sidebarOverlay.addEventListener('click', function() {
            appSidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        });
    }

    // Global Keyboard Shortcut: Ctrl + K -> Go to Patient Search
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            window.location.href = '<?= url('/patient/search') ?>';
        }
    });

    $(document).ready(function() {
        // Initialize Select2 with Bootstrap 5 theme
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });
        
        // Initialize DataTables with Thai language translation
        if ($.fn.DataTable) {
            $('.datatable').DataTable({
                language: {
                    emptyTable: "ไม่พบข้อมูลในตาราง",
                    info: "แสดง _START_ ถึง _END_ จากทั้งหมด _TOTAL_ รายการ",
                    infoEmpty: "แสดง 0 ถึง 0 จาก 0 รายการ",
                    infoFiltered: "(กรองจากทั้งหมด _MAX_ รายการ)",
                    lengthMenu: "แสดง _MENU_ รายการ",
                    search: "ค้นหา:",
                    zeroRecords: "ไม่พบข้อมูลที่ตรงกัน",
                    paginate: {
                        first: "หน้าแรก",
                        last: "หน้าสุดท้าย",
                        next: "ถัดไป",
                        previous: "ก่อนหน้า"
                    }
                },
                pageLength: 10,
                responsive: true
            });
        }
        
        // Initialize Datepicker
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
                url: '<?= url('/api/settings/save') ?>',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(res) {
                    if(res.success) {
                        Swal.fire({
                            title: 'บันทึกสำเร็จ',
                            text: 'อัปเดตการตั้งค่าระบบเรียบร้อยแล้ว',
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

    // PDPA Consent Check on page load
    $(document).ready(function() {
        if (!localStorage.getItem('pdh_pdpa_accepted')) {
            setTimeout(function() {
                var pdpaModal = new bootstrap.Modal(document.getElementById('pdpaConsentModal'), {
                    backdrop: 'static',
                    keyboard: false
                });
                pdpaModal.show();
            }, 600);
        }
    });

    function acceptPdpaConsent() {
        localStorage.setItem('pdh_pdpa_accepted', 'true');
        localStorage.setItem('pdh_pdpa_accepted_date', new Date().toISOString());
        var modalEl = document.getElementById('pdpaConsentModal');
        var modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) {
            modal.hide();
        }
        Swal.fire({
            title: 'รับทราบข้อกำหนด',
            text: 'ยินดีต้อนรับเข้าสู่ระบบ PDH Injection Card',
            icon: 'success',
            timer: 1200,
            showConfirmButton: false
        }).then(() => {
            window.location.href = '<?= url('/dashboard') ?>';
        });
    }
</script>

<!-- PDPA Consent Modal -->
<div class="modal fade" id="pdpaConsentModal" tabindex="-1" aria-labelledby="pdpaConsentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-pdh-subtle text-primary border-bottom py-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-shield-alt fs-4"></i>
                    <h5 class="modal-title fw-bold mb-0" id="pdpaConsentModalLabel">ประกาศการคุ้มครองข้อมูลส่วนบุคคลและข้อมูลสุขภาพ (PDPA Notice)</h5>
                </div>
            </div>
            <div class="modal-body p-4" style="max-height: 60vh; overflow-y: auto;">
                <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 mb-3 border">
                    <img src="/pdhinjcard/public/img/pdh.png" alt="PDH" style="max-height: 40px;" onerror="this.src='/pdhinjcard/img/pdh.png'">
                    <div>
                        <h6 class="fw-bold text-dark mb-0">โรงพยาบาลปลวกแดง (Pluakdaeng Hospital)</h6>
                        <small class="text-muted">ระบบบริหารจัดการบัตรฉีดยาตามนัด (PDH Injection Card)</small>
                    </div>
                </div>

                <p class="text-dark small mb-3">
                    เพื่อปฏิบัติตาม <strong>พระราชบัญญัติคุ้มครองข้อมูลส่วนบุคคล พ.ศ. 2562 (PDPA)</strong> โรงพยาบาลปลวกแดง ขอแจ้งให้บุคลากรผู้ใช้งานระบบทราบถึงนโยบายและมาตรการการคุ้มครองข้อมูลส่วนบุคคล ดังนี้:
                </p>

                <div class="p-3 bg-white border rounded-3 mb-3 small text-muted">
                    <div class="mb-2"><strong class="text-dark">1. วัตถุประสงค์:</strong> เพื่อการบันทึกประวัติ วางแผนการให้ยาฉีด บริหารจัดการนัดหมาย และเฝ้าระวังอาการไม่พึงประสงค์ของผู้ป่วย</div>
                    <div class="mb-2"><strong class="text-dark">2. การรักษาความลับ:</strong> บุคลากรผู้มีสิทธิ์เข้าถึงข้อมูลจะต้องรักษาความลับของเวชระเบียนผู้ป่วยอย่างเคร่งครัดตามจรรยาบรรณวิชาชีพและกฎหมาย</div>
                    <div class="mb-2"><strong class="text-dark">3. การเก็บบันทึกประวัติ:</strong> ระบบมีการบันทึก Audit Log ทุกกิจกรรมการเข้าถึงข้อมูลเพื่อความโปร่งใสและตรวจสอบได้</div>
                    <div><strong class="text-dark">4. ความปลอดภัยของบัญชี:</strong> ห้ามเปิดเผยรหัสผ่าน หรือให้ผู้อื่นใช้บัญชีของตนเองโดยเด็ดขาด</div>
                </div>

                <div class="form-check p-3 bg-light rounded border">
                    <input class="form-check-input" type="checkbox" id="chkPdpaAgree" onchange="$('#btnAcceptPdpaModal').prop('disabled', !this.checked);">
                    <label class="form-check-label text-dark fw-semibold small" for="chkPdpaAgree">
                        ข้าพเจ้าได้อ่านและเข้าใจข้อกำหนดการคุ้มครองข้อมูลส่วนบุคคล และยินยอมปฏิบัติตามนโยบายความมั่นคงปลอดภัยของโรงพยาบาลอย่างเคร่งครัด
                    </label>
                </div>
            </div>
            <div class="modal-footer bg-light border-0 py-3 d-flex justify-content-between">
                <a href="<?= url('/pdpa') ?>" target="_blank" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-external-link-alt me-1"></i> อ่านประกาศฉบับเต็ม
                </a>
                <button type="button" class="btn btn-primary px-4" id="btnAcceptPdpaModal" onclick="acceptPdpaConsent()" disabled>
                    <i class="fas fa-check-circle me-1"></i> ยอมรับข้อตกลงและเข้าสู่ระบบ
                </button>
            </div>
        </div>
    </div>
</div>

<?php if (isset($extraJs)) echo $extraJs; ?>

</body>
</html>
