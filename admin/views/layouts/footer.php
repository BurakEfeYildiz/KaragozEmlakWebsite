<?php
/**
 * Admin Panel - Ortak Footer
 */
?>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <!-- Admin Scripts -->
    <script src="<?php echo ADMIN_URL; ?>public/js/admin-script.js"></script>

    <script>
        'use strict';

        // ==================== Alert Auto-Close ====================
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
            alerts.forEach(alert => {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });

        // ==================== DataTables Initialization ====================
        if (typeof $ !== 'undefined' && $.fn.DataTable) {
            document.addEventListener('DOMContentLoaded', function() {
                if (document.querySelector('#dataTable') && !$.fn.dataTable.isDataTable('#dataTable')) {
                    $('#dataTable').DataTable({
                        language: {
                            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/tr.json'
                        },
                        pageLength: 10,
                        order: [[0, 'desc']],
                        columnDefs: [
                            { orderable: false, targets: -1 }
                        ],
                        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"row"<"col-sm-12"t>><"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>'
                    });
                }
            });
        }

        // ==================== Select2 Initialization ====================
        if (typeof $ !== 'undefined' && $.fn.select2) {
            document.addEventListener('DOMContentLoaded', function() {
                $('.select2').select2({
                    placeholder: 'Seçiniz...',
                    allowClear: true,
                    language: 'tr'
                });
            });
        }

        // ==================== Form Validation ====================
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                const forms = document.querySelectorAll('.needs-validation');
                Array.prototype.slice.call(forms).forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();

        // ==================== Confirm Delete ====================
        function confirmDelete(message = 'Bu işlemi geri alamazsınız. Emin misiniz?') {
            return confirm(message);
        }

        // ==================== Toast Notifications ====================
        function showToast(message, type = 'info') {
            const toastHtml = `
                <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true" style="position: fixed; bottom: 20px; right: 20px; z-index: 9999;">
                    <div class="toast-header">
                        <i class="fas fa-${type === 'success' ? 'check-circle text-success' : type === 'error' ? 'exclamation-circle text-danger' : 'info-circle text-info'} me-2"></i>
                        <strong class="me-auto">${type === 'success' ? 'Başarılı' : type === 'error' ? 'Hata' : 'Bilgi'}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
                    </div>
                    <div class="toast-body">
                        ${message}
                    </div>
                </div>
            `;
            const toastContainer = document.createElement('div');
            toastContainer.innerHTML = toastHtml;
            document.body.appendChild(toastContainer);
            
            const toast = new bootstrap.Toast(toastContainer.querySelector('.toast'));
            toast.show();
            
            setTimeout(() => {
                toastContainer.remove();
            }, 5000);
        }

        // ==================== Loading State ====================
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form.classList.contains('form-submit')) {
                const submitBtn = form.querySelector('[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Yükleniyor...';
                }
            }
        });
    </script>

    <?php if (isset($additional_scripts)): ?>
        <?php foreach ($additional_scripts as $script): ?>
            <script src="<?php echo ADMIN_URL; ?>public/js/<?php echo htmlspecialchars($script); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
