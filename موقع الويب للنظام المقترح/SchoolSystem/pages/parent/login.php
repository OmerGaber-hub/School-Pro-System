<?php
/**
 * بوابة أولياء الأمور - تسجيل الدخول
 * Parent Portal - Login
 */
session_start();
if (isset($_SESSION['parent_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة أولياء الأمور - تسجيل الدخول</title>
    <link rel="stylesheet" href="/ERD/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: var(--bg-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .login-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .logo-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <i class="fas fa-user-shield logo-icon"></i>
        <h2 style="margin-bottom: 10px;">بوابة أولياء الأمور</h2>
        <p style="color: var(--text-secondary); margin-bottom: 30px;">تتبع أداء أبنائك الدراسي والمالي</p>
        
        <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form action="/ERD/api/parent/login.php" method="POST">
            <div class="form-group" style="text-align: right;">
                <label>رقم الهاتف المسجل</label>
                <input type="text" name="phone" class="form-control" placeholder="05xxxxxxxx" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px;">
                <i class="fas fa-sign-in-alt"></i> دخول
            </button>
            <p style="margin-top: 15px; font-size: 0.9rem;">
                <a href="/ERD/login.php" style="color: var(--text-muted);">دخول الموظفين</a>
            </p>
        </form>
    </div>
</body>
</html>
