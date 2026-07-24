/**
 * ملف JavaScript الرئيسي
 * Main Application JavaScript
 */

// ==========================================
// عمليات CRUD العامة
// ==========================================

/**
 * حذف عنصر
 */
function deleteItem(type, id, name) {
    if (!confirm(`هل أنت متأكد من حذف "${name}"؟`)) {
        return;
    }
    
    window.location.href = `/ERD/api/${type}/delete.php?id=${id}`;
}

/**
 * تعديل عنصر - فتح المودال
 */
function editItem(type, id) {
    // جلب البيانات
    fetch(`/ERD/api/${type}/get.php?id=${id}`)
        .then(r => r.json())
        .then(data => {
            if (data.success && data.data) {
                // ملء النموذج
                const form = document.querySelector(`#edit${capitalize(type)}Modal form`);
                if (form) {
                    Object.keys(data.data).forEach(key => {
                        const input = form.querySelector(`[name="${key}"]`);
                        if (input) {
                            input.value = data.data[key];
                        }
                    });
                    // إضافة ID للنموذج
                    let idInput = form.querySelector('input[name="id"]');
                    if (!idInput) {
                        idInput = document.createElement('input');
                        idInput.type = 'hidden';
                        idInput.name = 'id';
                        form.appendChild(idInput);
                    }
                    idInput.value = id;
                    
                    // فتح المودال
                    openModal(`edit${capitalize(type)}Modal`);
                }
            } else {
                alert(data.message || 'خطأ في جلب البيانات');
            }
        })
        .catch(() => {
            alert('خطأ في الاتصال');
        });
}

/**
 * عرض عنصر
 */
function viewItem(type, id) {
    window.location.href = `/ERD/pages/${getTypePath(type)}/${type}-profile.php?id=${id}`;
}

// Helper: Get path for type
function getTypePath(type) {
    const paths = {
        'student': 'academic',
        'teacher': 'academic',
        'employee': 'admin',
        'payment': 'finance'
    };
    return paths[type] || 'academic';
}

// Helper: Capitalize first letter
function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

// ==========================================
// Modal Functions
// ==========================================

function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
    }
}

function closeModal(modal) {
    if (typeof modal === 'string') {
        modal = document.getElementById(modal);
    }
    if (modal) {
        modal.classList.remove('active');
    }
}

// ==========================================
// تهيئة الصفحة
// ==========================================

document.addEventListener('DOMContentLoaded', function() {
    // Modal triggers
    document.querySelectorAll('[data-modal]').forEach(btn => {
        btn.addEventListener('click', function() {
            const modalId = this.getAttribute('data-modal');
            openModal(modalId);
        });
    });
    
    // Modal close buttons
    document.querySelectorAll('.modal-close').forEach(btn => {
        btn.addEventListener('click', function() {
            const modal = this.closest('.modal-overlay');
            closeModal(modal);
        });
    });
    
    // Click outside modal to close
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal(this);
            }
        });
    });
    
    // Select all checkboxes
    const selectAll = document.querySelector('.select-all');
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            document.querySelectorAll('.select-row').forEach(cb => {
                cb.checked = this.checked;
            });
            updateBulkActions();
        });
    }
    
    // Individual checkboxes
    document.querySelectorAll('.select-row').forEach(cb => {
        cb.addEventListener('change', updateBulkActions);
    });
    
    // Sidebar toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('collapsed');
        });
    }
});

// Update bulk actions visibility
function updateBulkActions() {
    const selected = document.querySelectorAll('.select-row:checked').length;
    const bulk = document.querySelector('.bulk-actions');
    const countEl = document.querySelector('.selected-count');
    
    if (bulk) {
        bulk.style.display = selected > 0 ? 'flex' : 'none';
    }
    if (countEl) {
        countEl.textContent = selected;
    }
}

// ==========================================
// تصدير Excel
// ==========================================

function exportToExcel(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = [];
        cols.forEach(col => {
            // Skip checkbox column
            if (!col.querySelector('input[type="checkbox"]')) {
                rowData.push('"' + col.innerText.replace(/"/g, '""') + '"');
            }
        });
        csv.push(rowData.join(','));
    });
    
    // Create download
    const blob = new Blob(['\ufeff' + csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `${filename}_${new Date().toISOString().split('T')[0]}.csv`;
    link.click();
}

// ==========================================
// تنبيهات
// ==========================================

function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${message}`;
    alertDiv.style.cssText = 'position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; animation: fadeIn 0.3s ease;';
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}

// ==========================================
// دوال مساعدة للصفحات
// ==========================================

// تعديل طالب
function editStudent(id) {
    window.location.href = `students.php?edit=${id}`;
}

// تعديل معلم
function editTeacher(id) {
    window.location.href = `teachers.php?edit=${id}`;
}

// تعديل موظف
function editEmployee(id) {
    window.location.href = 'employees.php?edit=' + id;
}
