<?php
/**
 * ملف الطالب الشخصي
 * Student Profile Page
 */
require_once '../../config/database.php';

$studentId = $_GET['id'] ?? null;

if (!$studentId) {
    header('Location: students.php?error=' . urlencode('معرف الطالب غير موجود'));
    exit;
}

// جلب بيانات الطالب
$student = getStudentById($studentId);

if (!$student) {
    header('Location: students.php?error=' . urlencode('الطالب غير موجود'));
    exit;
}

$pageTitle = 'ملف الطالب: ' . $student['full_name'];
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$statusLabels = [
    'active' => ['label' => 'نشط', 'class' => 'success'],
    'inactive' => ['label' => 'غير نشط', 'class' => 'danger'],
    'graduated' => ['label' => 'متخرج', 'class' => 'info'],
    'transferred' => ['label' => 'منتقل', 'class' => 'warning'],
];
?>

<style>
    .profile-header {
        background: var(--gradient-primary);
        border-radius: var(--border-radius-lg);
        padding: 30px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 25px;
    }
    .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 4px solid rgba(255,255,255,0.3);
    }
    .profile-info h1 {
        margin: 0 0 5px;
        font-size: 1.5rem;
    }
    .profile-info p {
        margin: 0;
        opacity: 0.9;
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    .info-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        padding: 20px;
    }
    .info-card h3 {
        margin: 0 0 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--border-color);
        font-size: 1rem;
        color: var(--text-secondary);
    }
    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid var(--border-color);
    }
    .info-row:last-child {
        border-bottom: none;
    }
    .info-label {
        color: var(--text-muted);
    }
</style>

<a href="students.php" class="btn btn-secondary" style="margin-bottom: 20px;">
    <i class="fas fa-arrow-right"></i> العودة لقائمة الطلاب
</a>

<!-- رأس الملف الشخصي -->
<div class="profile-header">
    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($student['full_name']); ?>&background=667eea&color=fff&size=200" 
         class="profile-avatar" alt="صورة الطالب">
    <div class="profile-info">
        <h1><?php echo htmlspecialchars($student['full_name']); ?></h1>
        <p><i class="fas fa-id-card" style="margin-left: 5px;"></i> <?php echo $student['student_code'] ?? 'N/A'; ?></p>
        <p style="margin-top: 10px;">
            <span class="badge badge-<?php echo $statusLabels[$student['status']]['class'] ?? 'secondary'; ?>" style="font-size: 0.9rem;">
                <?php echo $statusLabels[$student['status']]['label'] ?? $student['status']; ?>
            </span>
        </p>
    </div>
    <div style="margin-right: auto;">
        <button class="btn btn-secondary" style="background: rgba(255,255,255,0.2);">
            <i class="fas fa-edit"></i> تعديل
        </button>
        <button class="btn btn-secondary" style="background: rgba(255,255,255,0.2);">
            <i class="fas fa-print"></i> طباعة
        </button>
    </div>
</div>

<div class="info-grid">
    <!-- البيانات الشخصية -->
    <div class="info-card">
        <h3><i class="fas fa-user" style="margin-left: 8px; color: var(--primary);"></i>البيانات الشخصية</h3>
        <div class="info-row">
            <span class="info-label">الاسم الكامل</span>
            <span><?php echo htmlspecialchars($student['full_name']); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">رقم الهوية</span>
            <span><?php echo htmlspecialchars($student['national_id'] ?? 'غير محدد'); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">تاريخ الميلاد</span>
            <span><?php echo $student['birth_date'] ?? 'غير محدد'; ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">الجنس</span>
            <span><?php echo $student['gender'] === 'male' ? 'ذكر' : 'أنثى'; ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">تاريخ التسجيل</span>
            <span><?php echo $student['enrollment_date'] ?? 'غير محدد'; ?></span>
        </div>
    </div>
    
    <!-- البيانات الدراسية -->
    <div class="info-card">
        <h3><i class="fas fa-graduation-cap" style="margin-left: 8px; color: var(--success);"></i>البيانات الدراسية</h3>
        <div class="info-row">
            <span class="info-label">الصف</span>
            <span><?php echo htmlspecialchars($student['level_name'] ?? 'غير محدد'); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">الشُعبة</span>
            <span><?php echo htmlspecialchars($student['section'] ?? $student['class_name'] ?? 'غير محدد'); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">كود الطالب</span>
            <span><code><?php echo $student['student_code'] ?? 'N/A'; ?></code></span>
        </div>
    </div>
    
    <!-- بيانات ولي الأمر -->
    <div class="info-card">
        <h3><i class="fas fa-user-tie" style="margin-left: 8px; color: var(--warning);"></i>بيانات ولي الأمر</h3>
        <div class="info-row">
            <span class="info-label">اسم ولي الأمر</span>
            <span><?php echo htmlspecialchars($student['guardian_name'] ?? 'غير محدد'); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">صلة القرابة</span>
            <span><?php echo htmlspecialchars($student['guardian_relation'] ?? 'غير محدد'); ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">رقم الهاتف</span>
            <span dir="ltr"><?php echo htmlspecialchars($student['guardian_phone'] ?? $student['phone'] ?? 'غير محدد'); ?></span>
        </div>
    </div>
    
    <!-- العنوان -->
    <div class="info-card">
        <h3><i class="fas fa-map-marker-alt" style="margin-left: 8px; color: var(--danger);"></i>العنوان</h3>
        <div class="info-row">
            <span class="info-label">العنوان</span>
            <span><?php echo htmlspecialchars($student['address'] ?? 'غير محدد'); ?></span>
        </div>
    </div>
</div>

<!-- الإجراءات السريعة -->
<div class="table-container" style="margin-top: 25px;">
    <div class="table-header">
        <h2>إجراءات سريعة</h2>
    </div>
    <div style="padding: 20px; display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="/ERD/pages/academic/grades.php?student=<?php echo $student['id']; ?>" class="btn btn-secondary">
            <i class="fas fa-chart-line"></i> عرض الدرجات
        </a>
        <a href="/ERD/pages/academic/student-attendance.php?student=<?php echo $student['id']; ?>" class="btn btn-secondary">
            <i class="fas fa-clipboard-check"></i> سجل الحضور
        </a>
        <a href="/ERD/pages/finance/fees.php?student=<?php echo $student['id']; ?>" class="btn btn-secondary">
            <i class="fas fa-file-invoice-dollar"></i> الرسوم والمدفوعات
        </a>
        <a href="/ERD/pages/academic/behavior.php?student=<?php echo $student['id']; ?>" class="btn btn-secondary">
            <i class="fas fa-star"></i> السلوك
        </a>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
