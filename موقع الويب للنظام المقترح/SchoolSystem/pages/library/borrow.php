<?php
/**
 * المكتبة - الاستعارة
 * Library - Borrowing
 */
$pageTitle = 'المكتبة - الاستعارة';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$bookId = $_GET['book_id'] ?? null;
$selectedBook = null;
if ($bookId) {
    $selectedBook = fetchOne("SELECT * FROM books WHERE id = ?", [$bookId]);
}

// جلب الكتب المتاحة
$books = fetchAll("SELECT * FROM books WHERE available_copies > 0 ORDER BY title");

// جلب الطلاب
$students = fetchAll("SELECT id, full_name, student_code FROM students WHERE status = 'active' ORDER BY full_name");

// جلب الاستعارات النشطة
$activeBorrowings = fetchAll("SELECT br.*, b.title, s.full_name as student_name 
                              FROM borrowings br 
                              JOIN books b ON br.book_id = b.id
                              LEFT JOIN students s ON br.student_id = s.id
                              WHERE br.status != 'returned'
                              ORDER BY br.due_date");
?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 25px;">
    <!-- نموذج الاستعارة -->
    <div class="table-container" style="padding: 25px;">
        <h3 style="margin-bottom: 20px;"><i class="fas fa-hand-holding" style="margin-left: 10px; color: var(--primary);"></i>استعارة كتاب</h3>
        <form id="borrowForm" onsubmit="saveBorrow(event)">
            <div class="form-group">
                <label class="required">الكتاب</label>
                <select name="book_id" class="form-control" required>
                    <option value="">-- اختر الكتاب --</option>
                    <?php foreach ($books as $b): ?>
                    <option value="<?php echo $b['id']; ?>" <?php echo ($selectedBook && $selectedBook['id'] == $b['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($b['title']); ?> (متاح: <?php echo $b['available_copies']; ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="required">الطالب</label>
                <select name="student_id" class="form-control" required>
                    <option value="">-- اختر الطالب --</option>
                    <?php foreach ($students as $s): ?>
                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['full_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="required">تاريخ الاستعارة</label>
                <input type="date" name="borrow_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="form-group">
                <label class="required">تاريخ الإرجاع المتوقع</label>
                <input type="date" name="due_date" class="form-control" value="<?php echo date('Y-m-d', strtotime('+1 week')); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">تسجيل الاستعارة</button>
        </form>
    </div>
    
    <!-- الاستعارات النشطة -->
    <div class="table-container">
        <div class="table-header">
            <h3><i class="fas fa-clock" style="margin-left: 10px; color: var(--warning);"></i>استعارات جارية</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>الكتاب</th>
                    <th>الطالب</th>
                    <th>تاريخ الإرجاع</th>
                    <th>الحالة</th>
                    <th>إجراء</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($activeBorrowings as $br): 
                    $isOverdue = strtotime($br['due_date']) < time() && $br['status'] == 'active';
                ?>
                <tr id="borrow-row-<?php echo $br['id']; ?>">
                    <td><?php echo htmlspecialchars($br['title']); ?></td>
                    <td><?php echo htmlspecialchars($br['student_name']); ?></td>
                    <td style="color: <?php echo $isOverdue ? 'var(--danger)' : 'inherit'; ?>;">
                        <?php echo $br['due_date']; ?>
                        <?php if ($isOverdue): ?><i class="fas fa-exclamation-circle"></i><?php endif; ?>
                    </td>
                    <td>
                        <span class="badge badge-<?php echo $isOverdue ? 'danger' : 'info'; ?>">
                            <?php echo $isOverdue ? 'متأخر' : 'نشط'; ?>
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-success" onclick="returnBook(<?php echo $br['id']; ?>)">
                            <i class="fas fa-check"></i> إرجاع
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (count($activeBorrowings) == 0): ?>
                <tr><td colspan="5" style="text-align: center; padding: 30px; color: var(--text-muted);">لا توجد استعارات نشطة</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function saveBorrow(e) {
    e.preventDefault();
    const form = document.getElementById('borrowForm');
    const formData = new FormData(form);
    
    fetch('/ERD/api/library/borrow.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) location.reload();
            else alert(data.message);
        });
}

function returnBook(id) {
    if (!confirm('تأكيد إرجاع الكتاب؟')) return;
    fetch('/ERD/api/library/return.php', { 
        method: 'POST', 
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'id=' + id 
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) location.reload();
        else alert(data.message);
    });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
