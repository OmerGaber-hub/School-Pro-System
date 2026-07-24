<?php
/**
 * لوحة التحكم الرئيسية - ديناميكية
 * Dashboard - Dynamic with Database
 */
$pageTitle = 'لوحة التحكم';
require_once '../config/database.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// جلب الإحصائيات من قاعدة البيانات
$stats = [
    'total_students' => getStudentsCount('active'),
    'basic_students' => getStudentsCountByStage('basic'),
    'secondary_students' => getStudentsCountByStage('secondary'),
    'teachers' => getTeachersCount('active'),
    'classes' => getClassesCount(),
    'revenue' => getTotalFees(),
    'collected' => getTotalPayments()
];

// حساب نسبة التحصيل
$collectionRate = $stats['revenue'] > 0 ? ($stats['collected'] / $stats['revenue']) * 100 : 0;

// جلب آخر الطلاب المسجلين
$recentStudents = getRecentStudents(5);
?>

<style>
    .welcome-banner {
        background: var(--gradient-primary);
        border-radius: var(--border-radius-lg);
        padding: 25px 30px;
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .welcome-banner h1 {
        margin: 0 0 5px;
        font-size: 1.5rem;
    }
    .welcome-banner p {
        margin: 0;
        opacity: 0.9;
    }
    .quick-stats {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 15px;
        margin-bottom: 25px;
    }
    @media (max-width: 1200px) {
        .quick-stats { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 768px) {
        .quick-stats { grid-template-columns: repeat(2, 1fr); }
    }
    .quick-stat {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
    }
    .quick-stat:hover {
        transform: translateY(-3px);
        border-color: var(--primary);
    }
    .quick-stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        font-size: 1.3rem;
    }
    .quick-stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 5px;
    }
    .quick-stat-label {
        color: var(--text-secondary);
        font-size: 0.85rem;
    }
    .dashboard-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
        margin-bottom: 25px;
    }
    @media (max-width: 1024px) {
        .dashboard-grid { grid-template-columns: 1fr; }
    }
</style>

<!-- ترحيب -->
<div class="welcome-banner">
    <div>
        <h1>مرحباً، <?php echo $_SESSION['user_name'] ?? 'مدير النظام'; ?> 👋</h1>
        <p>أهلاً بك في نظام إدارة مدرسة مكة الأهلية</p>
    </div>
    <div style="text-align: left;">
        <div style="font-size: 0.9rem; opacity: 0.9;">التاريخ</div>
        <div style="font-size: 1.2rem; font-weight: 600;"><?php echo date('Y/m/d'); ?></div>
    </div>
</div>

<!-- إحصائيات سريعة -->
<div class="quick-stats">
    <div class="quick-stat">
        <div class="quick-stat-icon" style="background: rgba(102, 126, 234, 0.15); color: var(--primary);">
            <i class="fas fa-user-graduate"></i>
        </div>
        <div class="quick-stat-value"><?php echo number_format($stats['total_students']); ?></div>
        <div class="quick-stat-label">إجمالي الطلاب</div>
    </div>
    
    <div class="quick-stat">
        <div class="quick-stat-icon" style="background: rgba(16, 185, 129, 0.15); color: var(--success);">
            <i class="fas fa-book"></i>
        </div>
        <div class="quick-stat-value"><?php echo number_format($stats['basic_students']); ?></div>
        <div class="quick-stat-label">المرحلة الأساسية</div>
    </div>
    
    <div class="quick-stat">
        <div class="quick-stat-icon" style="background: rgba(245, 158, 11, 0.15); color: var(--warning);">
            <i class="fas fa-award"></i>
        </div>
        <div class="quick-stat-value"><?php echo number_format($stats['secondary_students']); ?></div>
        <div class="quick-stat-label">المرحلة الثانوية</div>
    </div>
    
    <div class="quick-stat">
        <div class="quick-stat-icon" style="background: rgba(0, 217, 255, 0.15); color: var(--accent);">
            <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <div class="quick-stat-value"><?php echo number_format($stats['teachers']); ?></div>
        <div class="quick-stat-label">المعلمين</div>
    </div>
    
    <div class="quick-stat">
        <div class="quick-stat-icon" style="background: rgba(139, 92, 246, 0.15); color: var(--secondary);">
            <i class="fas fa-door-open"></i>
        </div>
        <div class="quick-stat-value"><?php echo number_format($stats['classes']); ?></div>
        <div class="quick-stat-label">الفصول</div>
    </div>
</div>

<div class="dashboard-grid">
    <!-- توزيع الطلاب -->
    <div class="table-container">
        <div class="table-header">
            <h2><i class="fas fa-chart-pie" style="margin-left: 10px; color: var(--primary);"></i>توزيع الطلاب حسب المراحل</h2>
        </div>
        <div style="padding: 25px;">
            <!-- استخدام Chart.js بدلاً من Progress Bars -->
            <div style="height: 300px; position: relative;">
                <canvas id="studentsChart"></canvas>
            </div>
            
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('studentsChart').getContext('2d');
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['المرحلة الأساسية', 'المرحلة الثانوية'],
                        datasets: [{
                            data: [<?php echo $stats['basic_students']; ?>, <?php echo $stats['secondary_students']; ?>],
                            backgroundColor: ['#667eea', '#10b981'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: { color: getComputedStyle(document.body).getPropertyValue('--text-primary') }
                            }
                        }
                    }
                });
            });
            </script>
        </div>
    </div>
    
    <!-- التنبيهات -->
    <div class="table-container">
        <div class="table-header">
            <h2><i class="fas fa-bell" style="margin-left: 10px; color: var(--warning);"></i>التنبيهات</h2>
        </div>
        <div style="padding: 15px;">
            <?php 
            // جلب عدد المتأخرات
            $arrearsCount = fetchOne("SELECT COUNT(*) as count FROM student_fees WHERE status = 'overdue'")['count'] ?? 0;
            
            // جلب طلبات الإجازات المعلقة
            $pendingVacations = fetchOne("SELECT COUNT(*) as count FROM vacations WHERE status = 'pending'")['count'] ?? 0;
            ?>
            
            <?php if ($arrearsCount > 0): ?>
            <div style="display: flex; gap: 12px; padding: 12px; background: rgba(239, 68, 68, 0.1); border-radius: var(--border-radius); margin-bottom: 12px; border-right: 3px solid var(--danger);">
                <div style="color: var(--danger);"><i class="fas fa-exclamation-circle"></i></div>
                <div style="flex: 1;">
                    <strong style="display: block; margin-bottom: 3px; font-size: 0.9rem;">رسوم متأخرة</strong>
                    <span style="color: var(--text-secondary); font-size: 0.85rem;"><?php echo $arrearsCount; ?> طالب</span>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($pendingVacations > 0): ?>
            <div style="display: flex; gap: 12px; padding: 12px; background: rgba(245, 158, 11, 0.1); border-radius: var(--border-radius); margin-bottom: 12px; border-right: 3px solid var(--warning);">
                <div style="color: var(--warning);"><i class="fas fa-calendar-times"></i></div>
                <div style="flex: 1;">
                    <strong style="display: block; margin-bottom: 3px; font-size: 0.9rem;">طلبات إجازة</strong>
                    <span style="color: var(--text-secondary); font-size: 0.85rem;"><?php echo $pendingVacations; ?> طلب معلق</span>
                </div>
            </div>
            <?php endif; ?>
            
            <div style="display: flex; gap: 12px; padding: 12px; background: rgba(16, 185, 129, 0.1); border-radius: var(--border-radius); border-right: 3px solid var(--success);">
                <div style="color: var(--success);"><i class="fas fa-check-circle"></i></div>
                <div style="flex: 1;">
                    <strong style="display: block; margin-bottom: 3px; font-size: 0.9rem;">النظام يعمل</strong>
                    <span style="color: var(--text-secondary); font-size: 0.85rem;">متصل بقاعدة البيانات</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- صف الإجراءات السريعة -->
<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-bolt" style="margin-left: 10px; color: var(--accent);"></i>إجراءات سريعة</h2>
    </div>
    <div style="padding: 20px; display: grid; grid-template-columns: repeat(6, 1fr); gap: 15px;">
        <a href="/ERD/pages/academic/students.php?action=add" class="btn btn-primary" style="padding: 20px 15px; flex-direction: column; gap: 8px;">
            <i class="fas fa-user-plus" style="font-size: 1.3rem;"></i>
            <span style="font-size: 0.85rem;">إضافة طالب</span>
        </a>
        
        <a href="/ERD/pages/academic/teachers.php?action=add" class="btn btn-secondary" style="padding: 20px 15px; flex-direction: column; gap: 8px;">
            <i class="fas fa-chalkboard-teacher" style="font-size: 1.3rem;"></i>
            <span style="font-size: 0.85rem;">إضافة معلم</span>
        </a>
        
        <a href="/ERD/pages/finance/payments.php?action=add" class="btn btn-success" style="padding: 20px 15px; flex-direction: column; gap: 8px;">
            <i class="fas fa-cash-register" style="font-size: 1.3rem;"></i>
            <span style="font-size: 0.85rem;">تسجيل دفعة</span>
        </a>
        
        <a href="/ERD/pages/academic/student-attendance.php" class="btn btn-warning" style="padding: 20px 15px; flex-direction: column; gap: 8px;">
            <i class="fas fa-clipboard-check" style="font-size: 1.3rem;"></i>
            <span style="font-size: 0.85rem;">تسجيل حضور</span>
        </a>
        
        <a href="/ERD/pages/academic/grades.php" class="btn btn-secondary" style="padding: 20px 15px; flex-direction: column; gap: 8px;">
            <i class="fas fa-edit" style="font-size: 1.3rem;"></i>
            <span style="font-size: 0.85rem;">إدخال درجات</span>
        </a>
        
        <a href="/ERD/pages/notifications/sms.php" class="btn btn-secondary" style="padding: 20px 15px; flex-direction: column; gap: 8px;">
            <i class="fas fa-sms" style="font-size: 1.3rem;"></i>
            <span style="font-size: 0.85rem;">إرسال رسالة</span>
        </a>
    </div>
</div>

<!-- آخر الطلاب المسجلين -->
<div class="table-container" style="margin-top: 20px;">
    <div class="table-header">
        <h2><i class="fas fa-user-plus" style="margin-left: 10px; color: var(--primary);"></i>آخر الطلاب المسجلين</h2>
        <a href="/ERD/pages/academic/students.php" class="btn btn-secondary btn-sm">
            عرض الكل
            <i class="fas fa-arrow-left"></i>
        </a>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>اسم الطالب</th>
                <th>المرحلة</th>
                <th>الصف</th>
                <th>تاريخ التسجيل</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($recentStudents) > 0): ?>
                <?php foreach ($recentStudents as $student): ?>
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($student['full_name']); ?>&background=667eea&color=fff" style="width: 35px; height: 35px; border-radius: 50%;">
                            <span><?php echo htmlspecialchars($student['full_name']); ?></span>
                        </div>
                    </td>
                    <td>
                        <?php 
                        $levelOrder = fetchOne("SELECT level_order FROM levels WHERE id = (SELECT level_id FROM classes WHERE id = ?)", [$student['class_id']])['level_order'] ?? 0;
                        $stageBadge = $levelOrder <= 9 ? 'primary' : 'success';
                        $stageLabel = $levelOrder <= 9 ? 'أساسي' : 'ثانوي';
                        ?>
                        <span class="badge badge-<?php echo $stageBadge; ?>"><?php echo $stageLabel; ?></span>
                    </td>
                    <td><?php echo htmlspecialchars($student['class_name'] ?? 'غير محدد'); ?></td>
                    <td><?php echo $student['enrollment_date'] ?? date('Y-m-d', strtotime($student['created_at'])); ?></td>
                    <td>
                        <?php 
                        $statusLabels = ['active' => 'نشط', 'inactive' => 'غير نشط', 'graduated' => 'متخرج', 'transferred' => 'منتقل'];
                        $statusClasses = ['active' => 'success', 'inactive' => 'danger', 'graduated' => 'info', 'transferred' => 'warning'];
                        ?>
                        <span class="badge badge-<?php echo $statusClasses[$student['status']] ?? 'secondary'; ?>">
                            <?php echo $statusLabels[$student['status']] ?? $student['status']; ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        <i class="fas fa-users" style="font-size: 3rem; margin-bottom: 15px; display: block; opacity: 0.5;"></i>
                        لا يوجد طلاب مسجلين حالياً
                        <br><br>
                        <a href="/ERD/pages/academic/students.php?action=add" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> إضافة أول طالب
                        </a>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
