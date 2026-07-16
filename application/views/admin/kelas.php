<?php $this->load->view('admin/layout_header', ['title' => 'Data Kelas']); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Kelas</h2>
    <a href="<?= site_url('admin/add_kelas'); ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Kelas</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($kelas as $k): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $k->nama_kelas; ?></td>
                    <td>
                        <a href="<?= site_url('admin/edit_kelas/'.$k->id); ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                        <a href="<?= site_url('admin/delete_kelas/'.$k->id); ?>" class="btn btn-sm btn-danger btn-delete" data-confirm-text="Yakin ingin menghapus kelas ini?"><i class="fas fa-trash"></i> Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($kelas)): ?>
                <tr><td colspan="3" class="text-center">Belum ada data kelas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->load->view('admin/layout_footer'); ?>
