/**
 * Admin Panel - Ana JavaScript Dosyası
 */

// Document Ready
document.addEventListener('DOMContentLoaded', function() {
    initializeComponents();
    initializeAlerts();
    initializeConfirmDialogs();
});

/**
 * Bileşenleri başlat
 */
function initializeComponents() {
    // Tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Select2
    if (typeof $ !== 'undefined' && $.fn.select2) {
        $('.select2').select2({
            placeholder: 'Seçiniz...',
            allowClear: true,
            language: 'tr'
        });
    }

    // DataTables
    if (typeof $ !== 'undefined' && $.fn.DataTable) {
        if (document.querySelector('#dataTable')) {
            $('#dataTable').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json'
                },
                pageLength: 10,
                order: [[0, 'desc']],
                columnDefs: [
                    { orderable: false, targets: -1 }
                ]
            });
        }
    }
}

/**
 * Alert mesajlarını başlat
 */
function initializeAlerts() {
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
}

/**
 * Onay diyalogları başlat
 */
function initializeConfirmDialogs() {
    // Silme işlemleri için onay
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Bu öğeyi silmek istediğinizden emin misiniz?')) {
                e.preventDefault();
            }
        });
    });
}

/**
 * Form doğrulama
 */
function validateForm(formId) {
    const form = document.getElementById(formId);
    
    if (!form) {
        console.error('Form bulunamadı: ' + formId);
        return false;
    }

    return form.checkValidity();
}

/**
 * AJAX istek gönder
 */
function sendAjaxRequest(url, method = 'POST', data = {}) {
    return fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: method !== 'GET' ? JSON.stringify(data) : undefined
    })
    .then(response => response.json())
    .then(data => data)
    .catch(error => {
        console.error('Hata:', error);
        return { success: false, error: 'Bir hata oluştu' };
    });
}

/**
 * Başarı mesajı göster
 */
function showSuccessAlert(message, container = 'alert-container') {
    const alertContainer = document.getElementById(container);
    
    if (!alertContainer) {
        console.error('Alert container bulunamadı: ' + container);
        return;
    }

    const alertHtml = `
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Başarılı:</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;

    alertContainer.innerHTML = alertHtml;

    // Alert'i otomatik gizle
    setTimeout(function() {
        const alert = alertContainer.querySelector('.alert');
        if (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 5000);
}

/**
 * Hata mesajı göster
 */
function showErrorAlert(message, container = 'alert-container') {
    const alertContainer = document.getElementById(container);
    
    if (!alertContainer) {
        console.error('Alert container bulunamadı: ' + container);
        return;
    }

    const alertHtml = `
        <div class="alert alert-danger alert-dismissible fade show alert-permanent" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Hata:</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;

    alertContainer.innerHTML = alertHtml;
}

/**
 * Uyarı mesajı göster
 */
function showWarningAlert(message, container = 'alert-container') {
    const alertContainer = document.getElementById(container);
    
    if (!alertContainer) {
        console.error('Alert container bulunamadı: ' + container);
        return;
    }

    const alertHtml = `
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Uyarı:</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;

    alertContainer.innerHTML = alertHtml;
}

/**
 * Slug oluştur
 */
function generateSlug(text) {
    return text
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '')
        .replace(/[\s_]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

/**
 * Slug input'u otomatik doldur
 */
function autoGenerateSlug(sourceId, targetId) {
    const sourceInput = document.getElementById(sourceId);
    const targetInput = document.getElementById(targetId);

    if (sourceInput && targetInput) {
        sourceInput.addEventListener('input', function() {
            targetInput.value = generateSlug(this.value);
        });
    }
}

/**
 * Resim önizlemesi göster
 */
function previewImage(inputId, previewId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);

    if (input && preview) {
        input.addEventListener('change', function() {
            const file = this.files[0];

            if (file) {
                const reader = new FileReader();

                reader.addEventListener('load', function() {
                    preview.src = this.result;
                    preview.style.display = 'block';
                });

                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        });
    }
}

/**
 * Sayfa yüklenişi göster
 */
function showLoading(text = 'Yükleniyor...') {
    const loadingHtml = `
        <div class="d-flex align-items-center justify-content-center" style="min-height: 400px;">
            <div class="text-center">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Yükleniyor...</span>
                </div>
                <p class="text-muted">${text}</p>
            </div>
        </div>
    `;
    return loadingHtml;
}

/**
 * İçeriği güncelle
 */
function updateContent(containerId, content) {
    const container = document.getElementById(containerId);
    
    if (container) {
        container.innerHTML = content;
        initializeComponents();
    }
}

/**
 * URL parametresi al
 */
function getUrlParameter(name) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(name);
}

/**
 * Silme onayı
 */
function confirmDelete(message = 'Bu öğeyi silmek istediğinizden emin misiniz?') {
    return confirm(message);
}

/**
 * Tarih formatla
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('tr-TR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
}

/**
 * Saat formatla
 */
function formatTime(dateString) {
    const date = new Date(dateString);
    return date.toLocaleTimeString('tr-TR', {
        hour: '2-digit',
        minute: '2-digit'
    });
}

/**
 * Export to CSV
 */
function exportToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    
    if (!table) {
        console.error('Tablo bulunamadı: ' + tableId);
        return;
    }

    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(row => {
        const cells = row.querySelectorAll('td, th');
        const rowData = [];

        cells.forEach(cell => {
            rowData.push('"' + cell.textContent.trim().replace(/"/g, '""') + '"');
        });

        csv.push(rowData.join(','));
    });

    const csvContent = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv.join('\n'));
    const link = document.createElement('a');
    link.setAttribute('href', csvContent);
    link.setAttribute('download', filename || 'export.csv');
    link.click();
}

/**
 * Print
 */
function printContent(elementId) {
    const element = document.getElementById(elementId);
    
    if (!element) {
        console.error('Öğe bulunamadı: ' + elementId);
        return;
    }

    const printWindow = window.open('', '', 'height=400,width=800');
    printWindow.document.write('<pre>' + element.innerHTML + '</pre>');
    printWindow.document.close();
    printWindow.print();
}

/**
 * Aktif/Deaktif toggle
 */
function toggleStatus(id, url) {
    if (confirmDelete('Durumu değiştirmek istediğinizden emin misiniz?')) {
        sendAjaxRequest(url, 'POST', { id: id })
            .then(response => {
                if (response.success) {
                    showSuccessAlert('Durum başarıyla değiştirildi');
                    location.reload();
                } else {
                    showErrorAlert(response.error || 'Bir hata oluştu');
                }
            });
    }
}
