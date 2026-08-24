<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - PDH Injection Card | โรงพยาบาลปลวกแดง</title>
    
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
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        /* Ambient Glow Circles */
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

        .login-card-container {
            width: 100%;
            max-width: 440px;
            position: relative;
            z-index: 10;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.6);
            overflow: hidden;
            backdrop-filter: blur(16px);
        }

        .login-header {
            padding: 2.25rem 2rem 1.5rem 2rem;
            text-align: center;
            background: linear-gradient(180deg, #f0f9ff 0%, #ffffff 100%);
            border-bottom: 1px solid #f1f5f9;
        }

        .login-logo-badge {
            width: 68px;
            height: 68px;
            border-radius: 18px;
            background: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 16px rgba(2, 132, 199, 0.15);
            margin-bottom: 1rem;
            border: 1px solid #e0f2fe;
            padding: 6px;
        }

        .login-body {
            padding: 2rem;
        }

        .form-floating > .form-control {
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            padding-top: 1.625rem;
            padding-bottom: 0.625rem;
            height: 58px;
        }

        .form-floating > .form-control:focus {
            border-color: #0284c7;
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.12);
        }

        .form-floating > label {
            padding: 1rem 1rem;
            color: #64748b;
        }

        .btn-login {
            height: 50px;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.35);
            border: none;
            transition: all 0.25s ease;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #0369a1 0%, #075985 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(2, 132, 199, 0.45);
        }
    </style>
</head>
<body>

<div class="ambient-glow"></div>
<div class="ambient-glow-2"></div>

<div class="login-card-container">
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo-badge">
                <img src="/pdhinjcard/public/img/pdh.png" alt="PDH Logo" style="max-height: 52px; max-width: 52px;" onerror="this.src='/pdhinjcard/img/pdh.png'">
            </div>
            <h4 class="fw-bold mb-1 text-dark">PDH Injection Card</h4>
            <div class="text-primary fw-medium" style="font-size: 0.95rem;">ระบบบัตรฉีดยาตามนัด โรงพยาบาลปลวกแดง</div>
            <small class="text-muted d-block mt-1">Pluakdaeng Hospital Injection Appointment System</small>
        </div>
        
        <div class="login-body">
            <?php if (isset($success) && $success): ?>
                <div class="alert alert-success d-flex align-items-center mb-4 border-0 shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2 fs-5"></i>
                    <div><?= htmlspecialchars($success) ?></div>
                </div>
            <?php endif; ?>

            <?php if (isset($error) && $error): ?>
                <div class="alert alert-danger d-flex align-items-center mb-4 border-0 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-circle me-2 fs-5"></i>
                    <div><?= htmlspecialchars($error) ?></div>
                </div>
            <?php endif; ?>
            
            <form action="<?= url('/login') ?>" method="POST">
                
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="username" name="username" placeholder="ชื่อผู้ใช้งาน" required autofocus>
                    <label for="username"><i class="fas fa-user-circle me-2 text-primary"></i> ชื่อผู้ใช้งาน (Username)</label>
                </div>
                
                <div class="form-floating mb-4">
                    <input type="password" class="form-control" id="password" name="password" placeholder="รหัสผ่าน" required>
                    <label for="password"><i class="fas fa-lock me-2 text-primary"></i> รหัสผ่าน (Password)</label>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 btn-login mb-3">
                    <i class="fas fa-sign-in-alt me-2"></i> เข้าสู่ระบบ
                </button>
            </form>
            
            <div class="text-center mt-3 pt-3 border-top">
                <span class="text-muted small">ยังไม่มีบัญชีผู้ใช้งาน?</span>
                <a href="<?= url('/register') ?>" class="text-primary fw-semibold small ms-1 text-decoration-none">
                    ลงทะเบียนผู้ใช้งานใหม่ &rarr;
                </a>
            </div>
            
            <div class="text-center mt-3 pt-2">
                <small class="text-muted" style="font-size: 0.75rem;">
                    <i class="fas fa-shield-alt text-success me-1"></i> ระบบสารสนเทศสำหรับเจ้าหน้าที่ รพ.ปลวกแดง เท่านั้น
                </small>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
