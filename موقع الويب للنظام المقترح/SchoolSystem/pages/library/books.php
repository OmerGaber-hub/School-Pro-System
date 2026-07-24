<?php
/**
 * المكتبة - الكتب
 * Library - Books Management
 */
$pageTitle = 'المكتبة - الكتب';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$successMsg = $_GET['success'] ?? '';

// البحث
$search = $_GET['search'] ?? '';
$sql = "SELECT b.*, u.full_name as added_by_name FROM books b LEFT JOIN users u ON b.added_by = u.id WHERE 1=1";
$params = [];
if ($search) {
    $sql .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.category LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$sql .= " ORDER BY b.title";
$books = fetchAll($sql, $params);
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-book" style="margin-left: 10px; color: var(--primary);"></i>إدارة الكتب</h2>
        <div style="display: flex; gap: 10px;">
            <form method="GET" style="display: flex;">
                <input type="text" name="search" class="form-control" placeholder="بحث عن كتاب..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-secondary" style="margin-right: 5px;"><i class="fas fa-search"></i></button>
            </form>
            <button class="btn btn-primary" onclick="openModal('bookModal')">
                <i class="fas fa-plus"></i> إضافة كتاب
            </button>
        </div>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>العنوان</th>
                <th>المؤلف</th>
                <th>التصنيف</th>
                <th>الموقع</th>
                <th>النسخ (الكل/المتاح)</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $b): ?>
            <tr id="book-row-<?php echo $b['id']; ?>">
                <td><strong><?php echo htmlspecialchars($b['title']); ?></strong></td>
                <td><?php echo htmlspecialchars($b['author']); ?></td>
                <td><span class="badge badge-info"><?php echo htmlspecialchars($b['category']); ?></span></td>
                <td><?php echo htmlspecialchars($b['shelf_location']); ?></td>
                <td>
                    <span class="badge badge-<?php echo $b['available_copies'] > 0 ? 'success' : 'danger'; ?>">
                        <?php echo $b['available_copies']; ?> / <?php echo $b['copies_count']; ?>
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="borrowBook(<?php echo $b['id']; ?>, '<?php echo htmlspecialchars(addslashes($b['title'])); ?>')">
                        <i class="fas fa-hand-holding"></i> إعارة
                    </button>
                    <button class="btn-icon sm btn-secondary" style="color: var(--danger);" onclick="deleteBook(<?php echo $b['id']; ?>)">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal Add Book -->
<div class="modal-overlay" id="bookModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-book-medical"></i> إضافة كتاب جديد</h3>
            <button class="modal-close" onclick="closeModal('bookModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="bookForm" onsubmit="saveBook(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label class="required">عنوان الكتاب</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>المؤلف</label>
                    <input type="text" name="author" class="form-control">
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>التصنيف</label>
                        <input type="text" name="category" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>موقع الرف</label>
                        <input type="text" name="shelf_location" class="form-control">
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="required">عدد النسخ</label>
                        <input type="number" name="copies_count" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="form-group">
                        <label>سنة النشر</label>
                        <input type="number" name="publish_year" class="form-control" min="1900" max="<?php echo date('Y'); ?>">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">حفظ</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('bookModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function saveBook(e) {
    e.preventDefault();
    const form = document.getElementById('bookForm');
    const formData = new FormData(form);
    
    fetch('/ERD/api/library/add-book.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) location.reload();
            else alert(data.message);
        });
}

function deleteBook(id) {
    if (!confirm('هل أنت متأكد من الحذف؟')) return;
    fetch('/ERD/api/library/delete-book.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) document.getElementById('book-row-' + id).remove();
            else alert(data.message);
        });
}

function borrowBook(id, title) {
    location.href = 'borrow.php?book_id=' + id;
}
</script>

<?php require_once '../../includes/footer.php'; ?>
