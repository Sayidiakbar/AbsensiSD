</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Delete confirm event listener using delegation
    document.addEventListener('click', function(e) {
        if (e.target && (e.target.classList.contains('btn-delete') || e.target.closest('.btn-delete'))) {
            e.preventDefault();
            const button = e.target.classList.contains('btn-delete') ? e.target : e.target.closest('.btn-delete');
            const href = button.getAttribute('href');
            const text = button.getAttribute('data-confirm-text') || 'Data ini akan dihapus secara permanen!';
            
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        }
    });

    // Global SweetAlert check for success/error flashdata
    <?php if($this->session->flashdata('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= htmlspecialchars($this->session->flashdata('success'), ENT_QUOTES); ?>',
            timer: 2000,
            showConfirmButton: false
        });
    <?php endif; ?>
    <?php if($this->session->flashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '<?= htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES); ?>',
            confirmButtonColor: '#0061f2'
        });
    <?php endif; ?>

    // Sidebar toggle for mobile
    const toggleBtn = document.getElementById('toggleSidebarBtn');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (toggleBtn && sidebar && overlay) {
        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('show-sidebar');
            if (sidebar.classList.contains('show-sidebar')) {
                overlay.style.display = 'block';
            } else {
                overlay.style.display = 'none';
            }
        });

        overlay.addEventListener('click', function() {
            sidebar.classList.remove('show-sidebar');
            overlay.style.display = 'none';
        });

        // Close sidebar on link click
        sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                sidebar.classList.remove('show-sidebar');
                overlay.style.display = 'none';
            });
        });
    }
</script>
</body>
</html>
