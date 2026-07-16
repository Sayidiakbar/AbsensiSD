<?php $this->load->view('admin/layout_header', ['title' => 'Tambah Kelas']); ?>

<h2 class="mb-4">Tambah Data Kelas</h2>

<div class="card">
    <div class="card-body">
        <form action="<?= site_url('admin/add_kelas'); ?>" method="post">
            <div class="form-group">
                <label>Nama Kelas</label>
                <input type="text" name="nama_kelas" class="form-control" required placeholder="Contoh: Kelas 1A">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="<?= site_url('admin/kelas'); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php $this->load->view('admin/layout_footer'); ?>
