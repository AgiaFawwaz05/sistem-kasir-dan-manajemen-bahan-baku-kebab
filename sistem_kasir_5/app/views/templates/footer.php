            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // Add smooth animations to elements on load
        document.addEventListener('DOMContentLoaded', function() {
            // Tampilkan notifikasi ala SweetAlert dari flash message (success/error)
            const flash = document.querySelector('.alert-success, .alert-danger, .alert-info, .alert-warning');
            if (flash) {
                const text = flash.textContent.trim();
                const isSuccess = flash.classList.contains('alert-success');
                const isError = flash.classList.contains('alert-danger');
                const isInfo = flash.classList.contains('alert-info');
                const icon = isSuccess ? 'success' : isError ? 'error' : isInfo ? 'info' : 'warning';
                Swal.fire({
                    icon,
                    title: text || 'Informasi',
                    toast: true,
                    position: 'top',
                    showConfirmButton: false,
                    timer: 2800,
                    timerProgressBar: true
                });
                flash.remove(); // Hilangkan alert bootstrap agar tidak dobel
            }

            // Konfirmasi hapus/aksi penting memakai SweetAlert
            document.querySelectorAll('[data-confirm]').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const url = this.getAttribute('href');
                    const message = this.dataset.confirm || 'Yakin lanjut?';
                    Swal.fire({
                        title: 'Konfirmasi',
                        text: message,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then(result => {
                        if (result.isConfirmed && url) {
                            window.location.href = url;
                        }
                    });
                });
            });

            // Animate cards with staggered delay
            const cards = document.querySelectorAll('.card, .stat-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });

            // Add hover effects to interactive elements
            const interactiveElements = document.querySelectorAll('.btn, .card, .nav-link');
            interactiveElements.forEach(element => {
                element.addEventListener('mouseenter', function() {
                    this.style.transition = 'all 0.2s ease';
                });
            });

            // Add loading state to buttons on click
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!this.href && this.type !== 'submit') {
                        const originalText = this.innerHTML;
                        this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
                        this.disabled = true;
                        
                        setTimeout(() => {
                            this.innerHTML = originalText;
                            this.disabled = false;
                        }, 2000);
                    }
                });
            });
        });

        // Print functionality with better styling
        function printPage() {
            const originalStyles = document.querySelectorAll('style, link[rel="stylesheet"]');
            const printWindow = window.open('', '_blank');
            
            // Clone the main content
            const content = document.querySelector('.main-content').cloneNode(true);
            
            // Remove interactive elements for print
            content.querySelectorAll('.btn, .alert, .sidebar-trigger').forEach(el => el.remove());
            
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>${document.title}</title>
                    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; color: #000; }
                        .card { border: 1px solid #ddd; margin-bottom: 20px; }
                        .table { width: 100%; border-collapse: collapse; }
                        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        .text-center { text-align: center; }
                        @media print { 
                            .no-print { display: none !important; } 
                            body { margin: 0; }
                        }
                    </style>
                </head>
                <body>
                    ${content.innerHTML}
                </body>
                </html>
            `);
            
            printWindow.document.close();
            printWindow.focus();
            setTimeout(() => {
                printWindow.print();
                printWindow.close();
            }, 500);
        }

        // Enhanced print function
        window.print = printPage;
    </script>
</body>
</html>