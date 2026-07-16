<?php $this->load->view('admin/layout_header', ['title' => 'Edit Mata Pelajaran']); ?>

<h2 class="mb-4">Edit Data Mata Pelajaran</h2>

<div class="card">
    <div class="card-body">
        <form action="<?= site_url('admin/edit_mapel/'.$mapel->id); ?>" method="post">
            <div class="form-group">
                <label class="font-weight-bold">Kode Mata Pelajaran</label>
                <input type="text" name="kode_mapel" class="form-control" value="<?= $mapel->kode_mapel; ?>" required>
                <small class="form-text text-muted">Kode mata pelajaran harus unik.</small>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Nama Mata Pelajaran</label>
                <input type="text" name="nama_mapel" class="form-control" value="<?= $mapel->nama_mapel; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="<?= site_url('admin/mapel'); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php $this->load->view('admin/layout_footer'); ?>
