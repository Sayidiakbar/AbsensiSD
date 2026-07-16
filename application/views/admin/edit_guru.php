<?php $this->load->view('admin/layout_header', ['title' => 'Edit Guru']); ?>

<h2 class="mb-4">Edit Data Guru</h2>

<div class="card">
    <div class="card-body">
        <form action="<?= site_url('admin/edit_guru/'.$guru->id); ?>" method="post">
            <div class="form-group">
                <label>NIP</label>
                <input type="text" name="nip" class="form-control numeric-input" value="<?= $guru->nip; ?>">
                <small class="text-danger font-weight-bold numeric-warning" style="display:none; margin-top:5px;"><i class="fas fa-exclamation-circle mr-1"></i>Hanya boleh diisi angka!</small>
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="<?= $guru->name; ?>" required>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"><?= $guru->alamat; ?></textarea>
            </div>
            <div class="form-group">
                <label>No. Telp</label>
                <input type="text" name="no_telp" class="form-control numeric-input" value="<?= $guru->no_telp; ?>">
                <small class="text-danger font-weight-bold numeric-warning" style="display:none; margin-top:5px;"><i class="fas fa-exclamation-circle mr-1"></i>Hanya boleh diisi angka!</small>
            </div>
            <div class="form-group">
                <label>Email / Username</label>
                <input type="text" name="email" class="form-control" value="<?= $guru->email; ?>" required>
            </div>
            <div class="form-group">
                <label>Password (Kosongkan jika tidak ingin mengubah)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="<?= site_url('admin/guru'); ?>" class="btn btn-secondary">Batal</a>
        </form>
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

<?php $this->load->view('admin/layout_footer'); ?>
