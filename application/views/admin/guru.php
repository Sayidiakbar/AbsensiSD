<?php $this->load->view('admin/layout_header', ['title' => 'Data Guru']); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Guru</h2>
    <a href="<?= site_url('admin/add_guru'); ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Guru</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No. Telp</th>
                    <th>Email / Username</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($guru as $g): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $g->nip ?? '-'; ?></td>
                    <td><?= $g->name; ?></td>
                    <td><?= $g->alamat ?? '-'; ?></td>
                    <td><?= $g->no_telp ?? '-'; ?></td>
                    <td><?= $g->email; ?></td>
                    <td>
                        <a href="<?= site_url('admin/edit_guru/'.$g->id); ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                        <a href="<?= site_url('admin/delete_guru/'.$g->id); ?>" class="btn btn-sm btn-danger btn-delete" data-confirm-text="Yakin ingin menghapus data guru ini?"><i class="fas fa-trash"></i> Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($guru)): ?>
                <tr><td colspan="7" class="text-center">Belum ada data guru.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->load->view('admin/layout_footer'); ?>
