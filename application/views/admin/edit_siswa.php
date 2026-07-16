<?php $this->load->view('admin/layout_header', ['title' => 'Edit Siswa']); ?>

<h2 class="mb-4">Edit Data Siswa</h2>

<div class="card">
    <div class="card-body">
        <form action="<?= site_url('admin/edit_siswa/'.$siswa->id); ?>" method="post">
            <div class="form-group">
                <label>Nomor Induk Siswa (NIS)</label>
                <input type="text" name="nis" class="form-control numeric-input" value="<?= $siswa->nis; ?>" required>
                <small class="text-danger font-weight-bold numeric-warning" style="display:none; margin-top:5px;"><i class="fas fa-exclamation-circle mr-1"></i>Hanya boleh diisi angka!</small>
                <small class="form-text text-muted">Mengubah NIS akan otomatis men-generate ulang QR Code.</small>
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" value="<?= $siswa->nama; ?>" required>
            </div>
            <div class="form-group">
                <label>Kelas</label>
                <select name="id_kelas" class="form-control" required>
                    <option value="">Pilih Kelas</option>
                    <?php foreach($kelas as $k): ?>
                        <option value="<?= $k->id; ?>" <?= ($siswa->id_kelas == $k->id) ? 'selected' : ''; ?>><?= $k->nama_kelas; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"><?= $siswa->alamat; ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="<?= site_url('admin/siswa'); ?>" class="btn btn-secondary">Batal</a>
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
