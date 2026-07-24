<?php
/**
 * القائمة الجانبية
 * نظام إدارة مدرسة مكة الأهلية
 */

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
?>
<!-- القائمة الجانبية -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="/ERD/assets/images/logo.png" alt="شعار المدرسة" class="logo" style="width: 50px; height: 50px; border-radius: 10px;">
        <div class="school-name">
            <h2>مكة الأهلية</h2>
            <span>نظام الإدارة المدرسية</span>
        </div>
    </div>
    
    <nav class="nav-menu">
        <!-- لوحة التحكم -->
        <div class="nav-section">
            <a href="/ERD/pages/dashboard.php" class="nav-item <?php echo $currentPage === 'dashboard' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i>
                <span>لوحة التحكم</span>
            </a>
        </div>
        
        <!-- الشؤون الأكاديمية -->
        <div class="nav-section">
            <div class="nav-section-title">الشؤون الأكاديمية</div>
            
            <a href="/ERD/pages/academic/students.php" class="nav-item <?php echo $currentPage === 'students' ? 'active' : ''; ?>">
                <i class="fas fa-user-graduate"></i>
                <span>الطلاب</span>
            </a>
            
            <a href="/ERD/pages/academic/teachers.php" class="nav-item <?php echo $currentPage === 'teachers' ? 'active' : ''; ?>">
                <i class="fas fa-chalkboard-teacher"></i>
                <span>المعلمين</span>
            </a>
            
            <a href="/ERD/pages/academic/classes.php" class="nav-item <?php echo $currentPage === 'classes' ? 'active' : ''; ?>">
                <i class="fas fa-door-open"></i>
                <span>الفصول</span>
            </a>
            
            <a href="/ERD/pages/academic/subjects.php" class="nav-item <?php echo $currentPage === 'subjects' ? 'active' : ''; ?>">
                <i class="fas fa-book"></i>
                <span>المواد الدراسية</span>
            </a>
            
            <a href="/ERD/pages/academic/schedule.php" class="nav-item <?php echo $currentPage === 'schedule' ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i>
                <span>الجدول الدراسي</span>
            </a>
            
            <a href="/ERD/pages/academic/grades.php" class="nav-item <?php echo $currentPage === 'grades' ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i>
                <span>الدرجات</span>
            </a>
            
            <a href="/ERD/pages/academic/student-attendance.php" class="nav-item <?php echo $currentPage === 'student-attendance' ? 'active' : ''; ?>">
                <i class="fas fa-clipboard-check"></i>
                <span>حضور الطلاب</span>
            </a>
            
            <a href="/ERD/pages/academic/behavior.php" class="nav-item <?php echo $currentPage === 'behavior' ? 'active' : ''; ?>">
                <i class="fas fa-star"></i>
                <span>السلوك</span>
            </a>
        </div>
        
        <!-- الشؤون الإدارية -->
        <div class="nav-section">
            <div class="nav-section-title">الشؤون الإدارية</div>
            
            <a href="/ERD/pages/admin/employees.php" class="nav-item <?php echo $currentPage === 'employees' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>الموظفين</span>
            </a>
            
            <a href="/ERD/pages/admin/salaries.php" class="nav-item <?php echo $currentPage === 'salaries' ? 'active' : ''; ?>">
                <i class="fas fa-money-bill-wave"></i>
                <span>الرواتب</span>
            </a>
            
            <a href="/ERD/pages/admin/attendance.php" class="nav-item <?php echo $currentPage === 'attendance' ? 'active' : ''; ?>">
                <i class="fas fa-fingerprint"></i>
                <span>الحضور والانصراف</span>
            </a>
            
            <a href="/ERD/pages/admin/vacations.php" class="nav-item <?php echo $currentPage === 'vacations' ? 'active' : ''; ?>">
                <i class="fas fa-umbrella-beach"></i>
                <span>الإجازات</span>
            </a>
            
            <a href="/ERD/pages/admin/evaluations.php" class="nav-item <?php echo $currentPage === 'evaluations' ? 'active' : ''; ?>">
                <i class="fas fa-clipboard-list"></i>
                <span>التقييمات</span>
            </a>
            
            <a href="/ERD/pages/admin/gbs.php" class="nav-item <?php echo $currentPage === 'gbs' ? 'active' : ''; ?>">
                <i class="fas fa-network-wired"></i>
                <span>GBS</span>
                <span class="badge">جديد</span>
            </a>
        </div>
        
        <!-- الشؤون المالية -->
        <div class="nav-section">
            <div class="nav-section-title">الشؤون المالية</div>
            
            <a href="/ERD/pages/finance/fees.php" class="nav-item <?php echo $currentPage === 'fees' ? 'active' : ''; ?>">
                <i class="fas fa-file-invoice-dollar"></i>
                <span>الرسوم الدراسية</span>
            </a>
            
            <a href="/ERD/pages/finance/payments.php" class="nav-item <?php echo $currentPage === 'payments' ? 'active' : ''; ?>">
                <i class="fas fa-cash-register"></i>
                <span>المدفوعات</span>
            </a>
            
            <a href="/ERD/pages/finance/arrears.php" class="nav-item <?php echo $currentPage === 'arrears' ? 'active' : ''; ?>">
                <i class="fas fa-exclamation-triangle"></i>
                <span>المتأخرات</span>
            </a>
            
            <a href="/ERD/pages/finance/expenses.php" class="nav-item <?php echo $currentPage === 'expenses' ? 'active' : ''; ?>">
                <i class="fas fa-receipt"></i>
                <span>المصروفات</span>
            </a>
            
            <a href="/ERD/pages/finance/bank.php" class="nav-item <?php echo $currentPage === 'bank' ? 'active' : ''; ?>">
                <i class="fas fa-university"></i>
                <span>البنك</span>
                <span class="badge">جديد</span>
            </a>
            
            <a href="/ERD/pages/finance/reports.php" class="nav-item <?php echo $currentPage === 'reports' ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie"></i>
                <span>التقارير المالية</span>
            </a>
        </div>
        
        <!-- الإشعارات والإعدادات -->
        <div class="nav-section">
            <div class="nav-section-title">النظام</div>
            
            <a href="/ERD/pages/notifications/index.php" class="nav-item <?php echo $currentDir === 'notifications' ? 'active' : ''; ?>">
                <i class="fas fa-bell"></i>
                <span>الإشعارات</span>
                <span class="badge">جديد</span>
            </a>
            
            <a href="/ERD/pages/settings/school-info.php" class="nav-item <?php echo $currentPage === 'school-info' ? 'active' : ''; ?>">
                <i class="fas fa-school"></i>
                <span>بيانات المدرسة</span>
            </a>
            
            <a href="/ERD/pages/settings/academic-year.php" class="nav-item <?php echo $currentPage === 'academic-year' ? 'active' : ''; ?>">
                <i class="fas fa-calendar"></i>
                <span>السنة الدراسية</span>
            </a>
            
            <a href="/ERD/pages/settings/users.php" class="nav-item <?php echo $currentPage === 'users' ? 'active' : ''; ?>">
                <i class="fas fa-user-cog"></i>
                <span>المستخدمين</span>
            </a>
            
            <a href="/ERD/pages/settings/backup.php" class="nav-item <?php echo $currentPage === 'backup' ? 'active' : ''; ?>">
                <i class="fas fa-database"></i>
                <span>النسخ الاحتياطي</span>
            </a>
        </div>
        
        <!-- تسجيل الخروج -->
        <div class="nav-section" style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border-color);">
            <a href="/ERD/api/auth/logout.php" class="nav-item" style="color: var(--danger);">
                <i class="fas fa-sign-out-alt"></i>
                <span>تسجيل الخروج</span>
            </a>
        </div>
    </nav>
</aside>

<!-- المحتوى الرئيسي -->
<main class="main-content">
    <!-- الهيدر -->
    <header class="header">
        <div class="header-right">
            <button class="btn-icon" id="sidebarToggle" style="display: none;">
                <i class="fas fa-bars"></i>
            </button>
            <div class="page-title">
                <h1><?php echo $pageTitle ?? 'لوحة التحكم'; ?></h1>
                <div class="breadcrumb">
                    <a href="/ERD/pages/dashboard.php">الرئيسية</a>
                    <span>/</span>
                    <span><?php echo $pageTitle ?? 'لوحة التحكم'; ?></span>
                </div>
            </div>
        </div>
        
        <div class="header-left">
            <div class="search-box">
                <input type="text" placeholder="بحث...">
                <i class="fas fa-search"></i>
            </div>
            
            <div class="header-icons">
                <button class="header-icon btn-icon" id="themeToggle" onclick="toggleTheme()" title="تغيير المظهر" style="background: transparent; border: none; color: var(--text-secondary); cursor: pointer;">
                    <i class="fas fa-moon"></i>
                </button>

                <a href="/ERD/pages/notifications/index.php" class="header-icon">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </a>
                
                <a href="/ERD/pages/settings/school-info.php" class="header-icon">
                    <i class="fas fa-cog"></i>
                </a>
            </div>
            
            <script>
            function toggleTheme() {
                console.log('Toggling theme...');
                const html = document.documentElement;
                const current = html.getAttribute('data-theme');
                const next = current === 'light' ? 'dark' : 'light';
                html.setAttribute('data-theme', next);
                localStorage.setItem('theme', next);
                updateThemeIcon(next);
            }
            
            function updateThemeIcon(theme) {
                const icon = document.querySelector('#themeToggle i');
                if (theme === 'light') {
                    icon.className = 'fas fa-sun';
                } else {
                    icon.className = 'fas fa-moon';
                }
            }
            
            // Apply saved theme
            (function() {
                const saved = localStorage.getItem('theme') || 'dark';
                document.documentElement.setAttribute('data-theme', saved);
                // We need to wait for DOM to update icon, handled by inline check effectively or call update later.
                // For now, simpler to just set attribute. A document ready listener or footer script handles the icon best.
            })();
            
            document.addEventListener('DOMContentLoaded', () => {
                updateThemeIcon(localStorage.getItem('theme') || 'dark');
            });
            </script>
            
            <div class="user-profile">
                <div class="user-info">
                    <div class="user-name"><?php echo $_SESSION['user_name'] ?? 'مدير النظام'; ?></div>
                    <div class="user-role"><?php echo $_SESSION['user_role'] ?? 'مدير'; ?></div>
                </div>
                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_name'] ?? 'Admin'); ?>&background=667eea&color=fff" alt="User">
            </div>
        </div>
    </header>
    
    <!-- منطقة المحتوى -->
    <div class="content-area">
