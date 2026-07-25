<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="text-primary"><i class="fas fa-user-cog"></i> Profil Saya</h3>
            <p class="text-muted">Kelola informasi akun Anda di sini.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="<?= site_url('guru/update_profil'); ?>" method="post">
                        <div class="form-group">
                            <label class="font-weight-bold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="<?= $guru->name; ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Nomor Telephone</label>
                            <input type="text" name="no_telp" class="form-control numeric-input" value="<?= $guru->no_telp; ?>" required>
                            <small class="text-danger font-weight-bold numeric-warning" style="display:none; margin-top:5px;"><i class="fas fa-exclamation-circle mr-1"></i>Hanya boleh diisi angka!</small>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Email / Username</label>
                            <input type="text" name="email" class="form-control" value="<?= $guru->email; ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Password Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.numeric-input').forEach(input => {
            input.addEventListener('keypress', function(e) {
                if (e.key && !/^[0-9]$/.test(e.key) && e.key !== 'Enter' && e.keyCode !== 8 && e.keyCode !== 46) {
                    e.preventDefault();
                    showWarning(this);
                }
            });

            input.addEventListener('paste', function(e) {
                const text = (e.clipboardData || window.clipboardData).getData('text');
                if (!/^[0-9]*$/.test(text)) {
                    e.preventDefault();
                    showWarning(this);
                    const numericText = text.replace(/[^0-9]/g, '');
                    const start = this.selectionStart;
                    const end = this.selectionEnd;
                    this.value = this.value.substring(0, start) + numericText + this.value.substring(end);
                }
            });
            
            input.addEventListener('input', function() {
                if (/[^0-9]/.test(this.value)) {
                    this.value = this.value.replace(/[^0-9]/g, '');
                    showWarning(this);
                }
            });
        });

        function showWarning(element) {
            const warning = element.parentNode.querySelector('.numeric-warning');
            if (warning) {
                warning.style.display = 'block';
                clearTimeout(element.warningTimeout);
                element.warningTimeout = setTimeout(() => {
                    warning.style.display = 'none';
                }, 1500);
            }
        }
    });
</script>
