<?php $this->load->view('admin/layout_header', ['title' => 'Edit Kelas']); ?>

<h2 class="mb-4">Edit Data Kelas</h2>

<div class="card">
    <div class="card-body">
        <form action="<?= site_url('admin/edit_kelas/'.$kelas->id); ?>" method="post">
            <div class="form-group">
                <label>Nama Kelas</label>
                <input type="text" name="nama_kelas" class="form-control" value="<?= $kelas->nama_kelas; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="<?= site_url('admin/kelas'); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php $this->load->view('admin/layout_footer'); ?>
