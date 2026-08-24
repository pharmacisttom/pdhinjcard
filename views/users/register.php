<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ลงทะเบียนผู้ใช้งานใหม่ - PDH Injection Card | โรงพยาบาลปลวกแดง</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link href="/pdhinjcard/public/assets/css/style.css?v=<?= time() ?>" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0369a1 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            position: relative;
        }

        .ambient-glow {
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(2, 132, 199, 0.25) 0%, rgba(2, 132, 199, 0) 70%);
            top: -100px;
            left: -100px;
            pointer-events: none;
        }

        .ambient-glow-2 {
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(13, 148, 136, 0.2) 0%, rgba(13, 148, 136, 0) 70%);
            bottom: -80px;
            right: -80px;
            pointer-events: none;
        }

        .register-card-container {
            width: 100%;
            max-width: 560px;
            position: relative;
            z-index: 10;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.6);
            overflow: hidden;
            backdrop-filter: blur(16px);
        }

        .register-header {
            padding: 2rem 2rem 1.25rem 2rem;
            text-align: center;
            background: linear-gradient(180deg, #f0f9ff 0%, #ffffff 100%);
            border-bottom: 1px solid #f1f5f9;
        }

        .register-logo-badge {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 16px rgba(2, 132, 199, 0.15);
            margin-bottom: 0.75rem;
            border: 1px solid #e0f2fe;
            padding: 5px;
        }

        .register-body {
            padding: 2rem;
        }
    </style>
</head>
<body>

<div class="ambient-glow"></div>
<div class="ambient-glow-2"></div>

<div class="register-card-container">
    <div class="register-card">
        <div class="register-header">
            <div class="register-logo-badge">
                <img src="/pdhinjcard/public/img/pdh.png" alt="PDH Logo" style="max-height: 44px; max-width: 44px;" onerror="this.src='/pdhinjcard/img/pdh.png'">
            </div>
            <h4 class="fw-bold mb-1 text-dark">ลงทะเบียนผู้ใช้งานใหม่</h4>
            <div class="text-primary fw-medium" style="font-size: 0.9rem;">ระบบบัตรฉีดยาตามนัด โรงพยาบาลปลวกแดง</div>
        </div>
        
        <div class="register-body">
            <?php if (isset($error) && $error): ?>
                <div class="alert alert-danger d-flex align-items-center mb-4 border-0 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-circle me-2 fs-5"></i>
                    <div><?= htmlspecialchars($error) ?></div>
                </div>
            <?php endif; ?>
            
            <form action="<?= url('/register') ?>" method="POST" id="frmRegister">
                
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">ชื่อผู้ใช้งาน (Username) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                            <input type="text" class="form-control" name="username" placeholder="เช่น nurse_somchai" required autofocus>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">ชื่อ-นามสกุล <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-id-card text-muted"></i></span>
                            <input type="text" class="form-control" name="fullname" placeholder="เช่น พว.สมชาย ใจดี" required>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">รหัสผ่าน (Password) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                            <input type="password" class="form-control" name="password" id="pwd" placeholder="อย่างน้อย 6 ตัวอักษร" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">ยืนยันรหัสผ่าน <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-check-circle text-muted"></i></span>
                            <input type="password" class="form-control" name="confirm_password" id="confirm_pwd" placeholder="กรอกรหัสผ่านอีกครั้ง" required>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">ตำแหน่ง / สิทธิ์การใช้งาน <span class="text-danger">*</span></label>
                        <select class="form-select" name="role_id" required>
                            <?php foreach($roles as $r): ?>
                                <option value="<?= $r['id'] ?>" <?= ($r['name'] == 'Nurse') ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($r['name']) ?> (<?= htmlspecialchars($r['description'] ?? '') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">แผนก / ห้องตรวจ</label>
                        <select class="form-select" name="department_id">
                            <option value="">-- ไม่ระบุ / อื่นๆ --</option>
                            <?php foreach($departments as $dept): ?>
                                <option value="<?= $dept['id'] ?>"><?= htmlspecialchars($dept['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">เลขที่ใบประกอบวิชาชีพ (ถ้ามี)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-certificate text-muted"></i></span>
                        <input type="text" class="form-control font-monospace" name="professional_license" placeholder="เช่น ว.12345 หรือ พย.67890">
                    </div>
                </div>

                <div class="form-check p-3 bg-light rounded border mb-4">
                    <input class="form-check-input" type="checkbox" id="chkPdpaReg" required>
                    <label class="form-check-label text-dark small" for="chkPdpaReg">
                        ข้าพเจ้ายินยอมและรับทราบ <a href="<?= url('/pdpa') ?>" target="_blank" class="text-primary fw-semibold text-decoration-none">นโยบายการคุ้มครองข้อมูลส่วนบุคคลและข้อมูลสุขภาพ (PDPA)</a> ของโรงพยาบาลปลวกแดง และจะรักษาความลับของเวชระเบียนผู้ป่วยตามกฎหมาย
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fs-6 shadow-sm">
                    <i class="fas fa-user-plus me-1"></i> ยืนยันการลงทะเบียน
                </button>
            </form>
            
            <div class="text-center mt-4 pt-3 border-top">
                <span class="text-muted small">มีบัญชีผู้ใช้งานอยู่แล้ว?</span>
                <a href="<?= url('/login') ?>" class="text-primary fw-semibold small ms-1 text-decoration-none">
                    เข้าสู่ระบบที่นี่ &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
