<?php
/**
 * إدارة الفصول والصفوف - ديناميكية
 * Classes Management - Dynamic
 */
$pageTitle = 'إدارة الفصول';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// جلب الصفوف من قاعدة البيانات
$levels = getLevels();
$allClasses = getClasses();

// تنظيم الفصول حسب المرحلة
$basicLevels = [];
$secondaryLevels = [];

foreach ($levels as $level) {
    $levelClasses = array_filter($allClasses, fn($c) => $c['level_id'] == $level['id']);
    $levelData = [
        'id' => $level['id'],
        'name' => $level['level_name'],
        'sections' => array_values($levelClasses)
    ];
    
    if ($level['level_order'] <= 9) {
        $basicLevels[] = $levelData;
    } else {
        $secondaryLevels[] = $levelData;
    }
}

// إحصائيات
$totalClasses = count($allClasses);
$totalStudents = getStudentsCount('active');
?>

<style>
    .stage-header {
        background: var(--gradient-primary);
        padding: 15px 25px;
        border-radius: var(--border-radius-lg);
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .stage-header.secondary {
        background: var(--gradient-success);
    }
    .stage-header h2 {
        margin: 0;
        font-size: 1.2rem;
    }
    .levels-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 15px;
        margin-bottom: 30px;
    }
    .level-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .level-card:hover {
        border-color: var(--primary);
        transform: translateY(-2px);
    }
    .level-card-header {
        background: var(--bg-tertiary);
        padding: 12px 15px;
        border-bottom: 1px solid var(--border-color);
        font-weight: 600;
    }
    .section-item {
        padding: 12px 15px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .section-item:last-child {
        border-bottom: none;
    }
    .section-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .section-badge {
        background: var(--primary);
        color: white;
        padding: 3px 10px;
        border-radius: var(--border-radius-full);
        font-size: 0.8rem;
    }
    .capacity-bar {
        width: 80px;
        height: 6px;
        background: var(--bg-glass);
        border-radius: 10px;
        overflow: hidden;
    }
    .capacity-fill {
        height: 100%;
        border-radius: 10px;
        transition: width 0.3s ease;
    }
    .empty-level {
        padding: 20px;
        text-align: center;
        color: var(--text-muted);
    }
</style>

<div style="display: flex; justify-content: space-between; margin-bottom: 25px;">
    <button class="btn btn-primary" data-modal="addClassModal">
        <i class="fas fa-plus"></i> إضافة فصل جديد
    </button>
    <div style="display: flex; gap: 15px; align-items: center;">
        <span><i class="fas fa-users" style="color: var(--primary);"></i> إجمالي الطلاب: <strong><?php echo number_format($totalStudents); ?></strong></span>
        <span><i class="fas fa-door-open" style="color: var(--success);"></i> إجمالي الفصول: <strong><?php echo number_format($totalClasses); ?></strong></span>
    </div>
</div>

<!-- المرحلة الأساسية -->
<div class="stage-header">
    <h2><i class="fas fa-graduation-cap" style="margin-left: 10px;"></i>المرحلة الأساسية (الصف 1-9)</h2>
    <span class="badge badge-primary" style="background: rgba(255,255,255,0.2); color: white;"><?php echo count($basicLevels); ?> صفوف</span>
</div>

<?php if (count($basicLevels) > 0): ?>
<div class="levels-grid">
    <?php foreach ($basicLevels as $level): ?>
    <div class="level-card">
        <div class="level-card-header">
            <i class="fas fa-book-open" style="margin-left: 8px; color: var(--primary);"></i>
            <?php echo htmlspecialchars($level['name']); ?>
        </div>
        <?php if (count($level['sections']) > 0): ?>
            <?php foreach ($level['sections'] as $section): 
                $studentsCount = $section['students_count'] ?? 0;
                $capacity = $section['capacity'] ?? 30;
                $percentage = $capacity > 0 ? ($studentsCount / $capacity) * 100 : 0;
                $color = $percentage >= 95 ? 'var(--danger)' : ($percentage >= 80 ? 'var(--warning)' : 'var(--success)');
            ?>
            <div class="section-item">
                <div class="section-info">
                    <span class="section-badge"><?php echo htmlspecialchars($section['section'] ?? 'أ'); ?></span>
                    <span><?php echo $studentsCount; ?>/<?php echo $capacity; ?></span>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div class="capacity-bar">
                        <div class="capacity-fill" style="width: <?php echo min($percentage, 100); ?>%; background: <?php echo $color; ?>;"></div>
                    </div>
                    <a href="/ERD/pages/academic/students.php?class=<?php echo $section['id']; ?>" class="btn-icon sm btn-secondary">
                        <i class="fas fa-users"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-level">
                <i class="fas fa-plus-circle" style="font-size: 1.5rem; margin-bottom: 10px; display: block;"></i>
                لا توجد شُعب
            </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="alert alert-info" style="margin-bottom: 30px;">
    <i class="fas fa-info-circle"></i>
    لا توجد صفوف في المرحلة الأساسية. قم بتنفيذ ملف <code>database/update_levels.sql</code> لإضافة الصفوف.
</div>
<?php endif; ?>

<!-- المرحلة الثانوية -->
<div class="stage-header secondary">
    <h2><i class="fas fa-user-graduate" style="margin-left: 10px;"></i>المرحلة الثانوية (الصف 1-3 ثانوي)</h2>
    <span class="badge badge-success" style="background: rgba(255,255,255,0.2); color: white;"><?php echo count($secondaryLevels); ?> صفوف</span>
</div>

<?php if (count($secondaryLevels) > 0): ?>
<div class="levels-grid">
    <?php foreach ($secondaryLevels as $level): ?>
    <div class="level-card">
        <div class="level-card-header">
            <i class="fas fa-award" style="margin-left: 8px; color: var(--success);"></i>
            <?php echo htmlspecialchars($level['name']); ?>
        </div>
        <?php if (count($level['sections']) > 0): ?>
            <?php foreach ($level['sections'] as $section): 
                $studentsCount = $section['students_count'] ?? 0;
                $capacity = $section['capacity'] ?? 25;
                $percentage = $capacity > 0 ? ($studentsCount / $capacity) * 100 : 0;
                $color = $percentage >= 95 ? 'var(--danger)' : ($percentage >= 80 ? 'var(--warning)' : 'var(--success)');
            ?>
            <div class="section-item">
                <div class="section-info">
                    <span class="section-badge" style="background: var(--success);"><?php echo htmlspecialchars($section['section'] ?? 'أ'); ?></span>
                    <span><?php echo $studentsCount; ?>/<?php echo $capacity; ?></span>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div class="capacity-bar">
                        <div class="capacity-fill" style="width: <?php echo min($percentage, 100); ?>%; background: <?php echo $color; ?>;"></div>
                    </div>
                    <a href="/ERD/pages/academic/students.php?class=<?php echo $section['id']; ?>" class="btn-icon sm btn-secondary">
                        <i class="fas fa-users"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-level">
                <i class="fas fa-plus-circle" style="font-size: 1.5rem; margin-bottom: 10px; display: block;"></i>
                لا توجد شُعب
            </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="alert alert-info">
    <i class="fas fa-info-circle"></i>
    لا توجد صفوف في المرحلة الثانوية. قم بتنفيذ ملف <code>database/update_levels.sql</code> لإضافة الصفوف.
</div>
<?php endif; ?>

<!-- مودال إضافة فصل -->
<div class="modal-overlay" id="addClassModal">
    <div class="modal">
        <div class="modal-header">
            <h3>إضافة فصل جديد</h3>
            <button class="modal-close"><i class="fas fa-times"></i></button>
        </div>
        <form action="/ERD/api/classes/add.php" method="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label class="required">الصف</label>
                    <select name="level_id" class="form-control" required>
                        <option value="">اختر الصف</option>
                        <?php foreach ($levels as $level): ?>
                        <option value="<?php echo $level['id']; ?>"><?php echo htmlspecialchars($level['level_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="required">الشُعبة</label>
                    <input type="text" name="section" class="form-control" placeholder="مثال: أ، ب، علمي، أدبي" required>
                </div>
                <div class="form-group">
                    <label>السعة القصوى</label>
                    <input type="number" name="capacity" class="form-control" value="30">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
                <button type="button" class="btn btn-secondary modal-close">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
