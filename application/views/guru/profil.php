<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="text-primary"><i class="fas fa-user-cog"></i> Profil Saya</h3>
            <p class="text-muted">Kelola informasi akun Anda di sini.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
            <?php endif; ?>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="<?= site_url('guru/update_profil'); ?>" method="post">
                        <div class="form-group">
                            <label class="font-weight-bold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="<?= $guru->name; ?>" required>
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
