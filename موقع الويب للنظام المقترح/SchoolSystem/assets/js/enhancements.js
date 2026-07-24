/**
 * البحث الفوري والترقيم
 * Live Search and Pagination
 */

// البحث الفوري في الجداول
function setupLiveSearch(inputSelector, tableSelector) {
    const input = document.querySelector(inputSelector);
    const table = document.querySelector(tableSelector);

    if (!input || !table) return;

    let debounceTimer;

    input.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            const searchTerm = this.value.toLowerCase().trim();
            const rows = table.querySelectorAll('tbody tr');
            let visibleCount = 0;

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const isMatch = text.includes(searchTerm);
                row.style.display = isMatch ? '' : 'none';
                if (isMatch) visibleCount++;
            });

            // تحديث عداد النتائج
            const counter = document.querySelector('.results-counter');
            if (counter) {
                counter.textContent = `${visibleCount} نتيجة`;
            }
        }, 300);
    });
}

// تهيئة الترقيم
function setupPagination(tableSelector, itemsPerPage = 20) {
    const table = document.querySelector(tableSelector);
    if (!table) return;

    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const totalPages = Math.ceil(rows.length / itemsPerPage);
    let currentPage = 1;

    // إنشاء عناصر الترقيم
    const paginationContainer = document.createElement('div');
    paginationContainer.className = 'pagination-container';
    paginationContainer.innerHTML = `
        <div class="pagination-info">
            عرض <span class="page-start">1</span> - <span class="page-end">${itemsPerPage}</span> 
            من <span class="total-items">${rows.length}</span>
        </div>
        <div class="pagination-buttons"></div>
    `;
    table.parentNode.appendChild(paginationContainer);

    function renderPagination() {
        const buttonsContainer = paginationContainer.querySelector('.pagination-buttons');
        buttonsContainer.innerHTML = '';

        // زر السابق
        const prevBtn = document.createElement('button');
        prevBtn.className = 'pagination-btn';
        prevBtn.innerHTML = '<i class="fas fa-chevron-right"></i>';
        prevBtn.disabled = currentPage === 1;
        prevBtn.onclick = () => goToPage(currentPage - 1);
        buttonsContainer.appendChild(prevBtn);

        // أرقام الصفحات
        for (let i = 1; i <= totalPages; i++) {
            if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
                const btn = document.createElement('button');
                btn.className = 'pagination-btn' + (i === currentPage ? ' active' : '');
                btn.textContent = i;
                btn.onclick = () => goToPage(i);
                buttonsContainer.appendChild(btn);
            } else if (i === currentPage - 3 || i === currentPage + 3) {
                const dots = document.createElement('span');
                dots.className = 'pagination-dots';
                dots.textContent = '...';
                buttonsContainer.appendChild(dots);
            }
        }

        // زر التالي
        const nextBtn = document.createElement('button');
        nextBtn.className = 'pagination-btn';
        nextBtn.innerHTML = '<i class="fas fa-chevron-left"></i>';
        nextBtn.disabled = currentPage === totalPages;
        nextBtn.onclick = () => goToPage(currentPage + 1);
        buttonsContainer.appendChild(nextBtn);
    }

    function goToPage(page) {
        currentPage = page;
        const start = (page - 1) * itemsPerPage;
        const end = start + itemsPerPage;

        rows.forEach((row, index) => {
            row.style.display = (index >= start && index < end) ? '' : 'none';
        });

        // تحديث المعلومات
        paginationContainer.querySelector('.page-start').textContent = start + 1;
        paginationContainer.querySelector('.page-end').textContent = Math.min(end, rows.length);

        renderPagination();
    }

    // التهيئة
    goToPage(1);
}

// تهيئة اختيار متعدد
function setupBulkSelection(tableSelector) {
    const table = document.querySelector(tableSelector);
    if (!table) return;

    const selectAll = table.querySelector('.select-all');
    const checkboxes = table.querySelectorAll('.select-row');

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(cb => {
                if (cb.closest('tr').style.display !== 'none') {
                    cb.checked = this.checked;
                }
            });
            updateBulkActions();
        });
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateBulkActions);
    });

    function updateBulkActions() {
        const selected = table.querySelectorAll('.select-row:checked').length;
        const bulkActions = document.querySelector('.bulk-actions');
        if (bulkActions) {
            bulkActions.style.display = selected > 0 ? 'flex' : 'none';
            bulkActions.querySelector('.selected-count').textContent = selected;
        }
    }
}

// تصدير إلى Excel
function exportTableToExcel(tableSelector, filename) {
    const table = document.querySelector(tableSelector);
    if (!table) return;

    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = [];
        cols.forEach(col => {
            // تجاهل أعمدة الاختيار والإجراءات
            if (!col.querySelector('input[type="checkbox"]') && !col.querySelector('.btn-icon')) {
                rowData.push('"' + col.textContent.trim().replace(/"/g, '""') + '"');
            }
        });
        csv.push(rowData.join(','));
    });

    const csvContent = '\ufeff' + csv.join('\n'); // BOM for Arabic support
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename + '.csv';
    link.click();
}

// تأكيد الحذف
function confirmDelete(message, callback) {
    if (confirm(message || 'هل أنت متأكد من الحذف؟')) {
        callback();
    }
}

// إظهار رسالة نجاح
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
    `;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('show');
    }, 100);

    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// تهيئة تلقائية عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function () {
    // تهيئة البحث الفوري
    setupLiveSearch('input[name="search"]', '.data-table');

    // تهيئة الاختيار المتعدد
    setupBulkSelection('.data-table');

    // إخفاء رسائل التنبيه بعد 5 ثواني
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});
