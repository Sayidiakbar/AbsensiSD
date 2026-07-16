<?php $this->load->view('admin/layout_header', ['title' => 'Tambah Mata Pelajaran']); ?>

<h2 class="mb-4">Tambah Data Mata Pelajaran</h2>

<div class="card">
    <div class="card-body">
        <form action="<?= site_url('admin/add_mapel'); ?>" method="post">
            <div class="form-group">
                <label class="font-weight-bold">Kode Mata Pelajaran</label>
                <input type="text" name="kode_mapel" class="form-control" required placeholder="Contoh: MTK, IPA, IND">
                <small class="form-text text-muted">Kode mata pelajaran harus unik.</small>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Nama Mata Pelajaran</label>
                <input type="text" name="nama_mapel" class="form-control" required placeholder="Contoh: Matematika, Ilmu Pengetahuan Alam">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="<?= site_url('admin/mapel'); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php $this->load->view('admin/layout_footer'); ?>
