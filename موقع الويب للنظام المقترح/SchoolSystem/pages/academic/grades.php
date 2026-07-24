<?php
/**
 * إدخال الدرجات - منظم
 * Grades Entry - Organized
 * 
 * نظام الدرجات:
 * - يتم إدخال الدرجات لكل طالب في كل مادة
 * - يختار المعلم: الفصل ← المادة ← نوع الاختبار ← ثم يدخل الدرجات
 */
$pageTitle = 'إدخال الدرجات';
require_once '../../config/database.php';
require_once '../../config/permissions.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// جلب الفصول
$classes = getClasses();
$selectedClass = $_GET['class'] ?? '';

// جلب المواد حسب الفصل المختار (أو جميعها إذا لم يختر)
if ($selectedClass) {
    $subjects = getSubjectsByClass($selectedClass);
} else {
    $subjects = fetchAll("SELECT * FROM subjects ORDER BY subject_name");
}
$selectedSubject = $_GET['subject'] ?? '';

// أنواع الاختبارات
$examTypes = [
    'monthly' => 'اختبار شهري',
    'midterm' => 'اختبار نصف الفصل',
    'final' => 'اختبار نهائي',
    'quiz' => 'اختبار قصير'
];
$selectedExamType = $_GET['exam_type'] ?? 'monthly';

// جلب الطلاب إذا تم اختيار الفصل
$students = [];
if ($selectedClass) {
    $students = fetchAll("SELECT s.id, s.student_code, s.full_name 
                          FROM students s 
                          WHERE s.class_id = ? AND s.status = 'active'
                          ORDER BY s.full_name", [$selectedClass]);
}

// رسائل
$successMsg = $_GET['success'] ?? '';
$errorMsg = $_GET['error'] ?? '';
?>

<style>
    .filter-bar {
        display: flex;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
        align-items: flex-end;
    }
    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .filter-group label {
        font-size: 0.85rem;
        color: var(--text-secondary);
    }
    .grades-table input[type="number"] {
        width: 80px;
        padding: 8px;
        text-align: center;
        border: 1px solid var(--border-color);
        border-radius: var(--border-radius);
        background: var(--bg-tertiary);
        color: var(--text-primary);
    }
    .grades-table input[type="number"]:focus {
        border-color: var(--primary);
        outline: none;
    }
    .grade-status {
        padding: 3px 8px;
        border-radius: 4px;
        font-size: 0.8rem;
    }
    .grade-pass { background: rgba(16, 185, 129, 0.2); color: var(--success); }
    .grade-fail { background: rgba(239, 68, 68, 0.2); color: var(--danger); }
</style>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<?php if ($errorMsg): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($errorMsg); ?></div>
<?php endif; ?>

<!-- شريط الفلترة -->
<form method="GET" class="filter-bar">
    <div class="filter-group">
        <label>الفصل (الشُعبة)</label>
        <select name="class" class="form-control" style="width: 220px;" onchange="this.form.submit()" required>
            <option value="">-- اختر الفصل --</option>
            <?php foreach ($classes as $class): ?>
            <option value="<?php echo $class['id']; ?>" <?php echo $selectedClass == $class['id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars(($class['level_name'] ?? '') . ' - ' . ($class['section'] ?? 'أ')); ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="filter-group">
        <label>المادة</label>
        <select name="subject" class="form-control" style="width: 180px;" onchange="this.form.submit()">
            <option value="">-- اختر المادة --</option>
            <?php foreach ($subjects as $subject): ?>
            <option value="<?php echo $subject['id']; ?>" <?php echo $selectedSubject == $subject['id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($subject['subject_name']); ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="filter-group">
        <label>نوع الاختبار</label>
        <select name="exam_type" class="form-control" style="width: 160px;" onchange="this.form.submit()">
            <?php foreach ($examTypes as $key => $label): ?>
            <option value="<?php echo $key; ?>" <?php echo $selectedExamType == $key ? 'selected' : ''; ?>>
                <?php echo $label; ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-search"></i> عرض
    </button>
</form>

<?php if ($selectedClass && $selectedSubject): ?>
    <?php 
    // جلب الاختبار الموجود أو إنشاء جديد
    $exam = fetchOne("SELECT * FROM exams WHERE class_id = ? AND subject_id = ? AND exam_type = ? 
                      ORDER BY id DESC LIMIT 1", [$selectedClass, $selectedSubject, $selectedExamType]);
    
    // جلب الدرجات إذا وجد اختبار
    $grades = [];
    if ($exam) {
        $gradesData = fetchAll("SELECT * FROM grades WHERE exam_id = ?", [$exam['id']]);
        foreach ($gradesData as $g) {
            $grades[$g['student_id']] = $g['score'];
        }
    }
    
    // جلب معلومات المادة
    $subjectInfo = fetchOne("SELECT * FROM subjects WHERE id = ?", [$selectedSubject]);
    $maxScore = $subjectInfo['max_score'] ?? 100;
    $passScore = $subjectInfo['pass_score'] ?? 50;
    ?>
    
    <div class="table-container">
        <div class="table-header">
            <h2>
                <i class="fas fa-edit" style="margin-left: 10px; color: var(--primary);"></i>
                إدخال درجات: <?php echo htmlspecialchars($subjectInfo['subject_name'] ?? ''); ?> 
                (<?php echo $examTypes[$selectedExamType]; ?>)
            </h2>
            <div>
                <span class="badge badge-primary">الدرجة القصوى: <?php echo $maxScore; ?></span>
                <span class="badge badge-warning">درجة النجاح: <?php echo $passScore; ?></span>
            </div>
        </div>
        
        <form id="gradesForm" onsubmit="saveGrades(event)">
            <input type="hidden" name="class_id" value="<?php echo $selectedClass; ?>">
            <input type="hidden" name="subject_id" value="<?php echo $selectedSubject; ?>">
            <input type="hidden" name="exam_type" value="<?php echo $selectedExamType; ?>">
            <input type="hidden" name="max_score" value="<?php echo $maxScore; ?>">
            
            <table class="data-table grades-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>كود الطالب</th>
                        <th>اسم الطالب</th>
                        <th style="width: 120px;">الدرجة</th>
                        <th style="width: 100px;">الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($students) > 0): ?>
                        <?php foreach ($students as $index => $student): 
                            $studentGrade = $grades[$student['id']] ?? '';
                            $isPassing = $studentGrade !== '' && $studentGrade >= $passScore;
                        ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><code><?php echo htmlspecialchars($student['student_code']); ?></code></td>
                            <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                            <td>
                                <input type="number" 
                                       name="grades[<?php echo $student['id']; ?>]" 
                                       value="<?php echo $studentGrade; ?>"
                                       min="0" max="<?php echo $maxScore; ?>"
                                       step="0.5"
                                       oninput="validateGrade(this, <?php echo $maxScore; ?>)"
                                       onchange="updateStatus(this, <?php echo $passScore; ?>)">
                            </td>
                            <td id="status-<?php echo $student['id']; ?>">
                                <?php if ($studentGrade !== ''): ?>
                                <span class="grade-status <?php echo $isPassing ? 'grade-pass' : 'grade-fail'; ?>">
                                    <?php echo $isPassing ? 'ناجح' : 'راسب'; ?>
                                </span>
                                <?php else: ?>
                                <span style="color: var(--text-muted);">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">
                                لا يوجد طلاب في هذا الفصل
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <?php if (count($students) > 0): ?>
            <div style="padding: 20px; display: flex; gap: 15px;">
                <button type="submit" class="btn btn-success" id="saveBtn">
                    <i class="fas fa-save"></i> حفظ الدرجات
                </button>
                <button type="button" class="btn btn-secondary" onclick="clearAll()">
                    <i class="fas fa-eraser"></i> مسح الكل
                </button>
            </div>
            <?php endif; ?>
        </form>
    </div>

<?php elseif ($selectedClass): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i>
        اختر المادة لعرض قائمة الطلاب وإدخال الدرجات.
    </div>
<?php else: ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i>
        اختر الفصل والمادة ونوع الاختبار لبدء إدخال الدرجات.
    </div>
<?php endif; ?>

</script>
<script>
function validateGrade(input, maxScore) {
    let value = parseFloat(input.value);
    
    // التحقق من القيم
    if (value < 0) {
        input.setCustomValidity('الدرجة لا يمكن أن تكون سالبة');
        input.reportValidity();
        input.style.borderColor = 'var(--danger)';
    } else if (value > maxScore) {
        input.setCustomValidity('الدرجة لا يمكن أن تكون أكبر من ' + maxScore);
        input.reportValidity();
        input.style.borderColor = 'var(--danger)';
    } else {
        input.setCustomValidity('');
        input.style.borderColor = '';
        
        // تحديث الحالة
        const passScore = <?php echo $passScore ?? 50; ?>;
        updateStatus(input, passScore);
    }
}

function saveGrades(e) {
    e.preventDefault();
    const form = document.getElementById('gradesForm');
    const formData = new FormData(form);
    const btn = document.getElementById('saveBtn');
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...';
    
    fetch('/ERD/api/grades/save.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save"></i> حفظ الدرجات';
            
            if (data.success) {
                alert(data.message || 'تم حفظ الدرجات بنجاح');
                if (data.redirect) {
                    window.location.href = data.redirect;
                }
            } else {
                alert(data.message || 'حدث خطأ أثناء الحفظ');
            }
        })
        .catch(err => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save"></i> حفظ الدرجات';
            alert('حدث خطأ في الاتصال');
        });
}

function updateStatus(input, passScore) {
    const row = input.closest('tr');
    const statusCell = row.querySelector('td:last-child');
    const value = parseFloat(input.value);
    
    if (isNaN(value) || input.value === '') {
        statusCell.innerHTML = '<span style="color: var(--text-muted);">—</span>';
    } else if (value >= passScore) {
        statusCell.innerHTML = '<span class="grade-status grade-pass">ناجح</span>';
    } else {
        statusCell.innerHTML = '<span class="grade-status grade-fail">راسب</span>';
    }
}

function clearAll() {
    if (confirm('هل أنت متأكد من مسح جميع الدرجات؟')) {
        document.querySelectorAll('.grades-table input[type="number"]').forEach(input => {
            input.value = '';
            updateStatus(input, <?php echo $passScore ?? 50; ?>);
        });
    }
}
</script>

<?php require_once '../../includes/footer.php'; ?>
