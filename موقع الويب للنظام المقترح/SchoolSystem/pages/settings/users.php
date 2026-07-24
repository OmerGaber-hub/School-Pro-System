<?php
/**
 * إدارة المستخدمين - كاملة الصلاحيات
 * Users Management
 */
$pageTitle = 'إدارة المستخدمين';
require_once '../../config/database.php';
require_once '../../config/permissions.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// التحقق من الصلاحية
requirePermission('manage_users');

$successMsg = $_GET['success'] ?? '';
$errorMsg = $_GET['error'] ?? '';

// جلب المستخدمين
$users = fetchAll("SELECT * FROM users ORDER BY created_at DESC");

// الأدوار المتاحة
$roles = [
    'admin' => 'مدير النظام',
    'teacher' => 'معلم',
    'accountant' => 'محاسب',
    'viewer' => 'مشاهد'
];
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-users-cog" style="margin-left: 10px; color: var(--primary);"></i>المستخدمين والصلاحيات</h2>
        <button class="btn btn-primary" onclick="openUserModal()">
            <i class="fas fa-plus"></i> إضافة مستخدم
        </button>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>اسم المستخدم</th>
                <th>الاسم الكامل</th>
                <th>الدور</th>
                <th>الحالة</th>
                <th>آخر دخول</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr id="user-row-<?php echo $u['id']; ?>">
                <td><code><?php echo htmlspecialchars($u['username']); ?></code></td>
                <td><?php echo htmlspecialchars($u['full_name']); ?></td>
                <td>
                    <span class="badge badge-info"><?php echo $roles[$u['role']] ?? $u['role']; ?></span>
                </td>
                <td>
                    <span class="badge badge-<?php echo $u['status'] == 'active' ? 'success' : 'danger'; ?>">
                        <?php echo $u['status'] == 'active' ? 'نشط' : 'موقف'; ?>
                    </span>
                </td>
                <td><?php echo $u['last_login'] ?? '-'; ?></td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick='editUser(<?php echo json_encode($u); ?>)'>
                        <i class="fas fa-edit"></i>
                    </button>
                    <?php if ($u['username'] !== 'admin' && $u['id'] != $_SESSION['user_id']): ?>
                    <button class="btn btn-sm btn-secondary" style="color: var(--danger);" onclick="deleteUser(<?php echo $u['id']; ?>)">
                        <i class="fas fa-trash"></i>
                    </button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div class="modal-overlay" id="userModal">
    <div class="modal">
        <div class="modal-header">
            <h3 id="modalTitle">إضافة مستخدم</h3>
            <button class="modal-close" onclick="closeModal('userModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="userForm" onsubmit="saveUser(event)">
            <input type="hidden" name="id" id="userId">
            <div class="modal-body">
                <div class="form-group">
                    <label class="required">الاسم الكامل</label>
                    <input type="text" name="full_name" id="full_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="required">اسم المستخدم</label>
                    <input type="text" name="username" id="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label id="passwordLabel" class="required">كلمة المرور</label>
                    <input type="password" name="password" id="password" class="form-control">
                    <small style="color: var(--text-muted);" id="passwordHint">اتركه فارغاً إذا كنت لا تريد تغيير كلمة المرور عند التعديل</small>
                </div>
                <div class="form-group">
                    <label class="required">الدور</label>
                    <select name="role" id="role" class="form-control" required>
                        <?php foreach ($roles as $key => $label): ?>
                        <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>الحالة</label>
                    <select name="status" id="status" class="form-control">
                        <option value="active">نشط</option>
                        <option value="inactive">موقف</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">حفظ</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('userModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
function openUserModal() {
    document.getElementById('userForm').reset();
    document.getElementById('userId').value = '';
    document.getElementById('modalTitle').textContent = 'إضافة مستخدم';
    document.getElementById('password').required = true;
    document.getElementById('passwordHint').style.display = 'none';
    document.getElementById('userModal').classList.add('active');
}

function editUser(user) {
    document.getElementById('userId').value = user.id;
    document.getElementById('full_name').value = user.full_name;
    document.getElementById('username').value = user.username;
    document.getElementById('role').value = user.role;
    document.getElementById('status').value = user.status;
    document.getElementById('password').value = '';
    document.getElementById('password').required = false;
    
    document.getElementById('modalTitle').textContent = 'تعديل مستخدم: ' + user.username;
    document.getElementById('passwordHint').style.display = 'block';
    
    document.getElementById('userModal').classList.add('active');
}

function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function saveUser(e) {
    e.preventDefault();
    const form = document.getElementById('userForm');
    const formData = new FormData(form);
    
    fetch('/ERD/api/users/save.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) location.reload();
            else alert(data.message);
        });
}

function deleteUser(id) {
    if (!confirm('هل أنت متأكد من حذف المستخدم؟')) return;
    fetch('/ERD/api/users/delete.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) document.getElementById('user-row-' + id).remove();
            else alert(data.message);
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
