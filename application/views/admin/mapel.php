<?php $this->load->view('admin/layout_header', ['title' => 'Data Mata Pelajaran']); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Mata Pelajaran</h2>
    <a href="<?= site_url('admin/add_mapel'); ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Mapel</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th width="10%">No</th>
                    <th width="30%">Kode Mapel</th>
                    <th width="40%">Nama Mata Pelajaran</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($mapel as $m): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><span class="badge badge-secondary" style="font-size: 13px;"><?= $m->kode_mapel; ?></span></td>
                    <td><strong><?= $m->nama_mapel; ?></strong></td>
                    <td>
                        <a href="<?= site_url('admin/edit_mapel/'.$m->id); ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                        <a href="<?= site_url('admin/delete_mapel/'.$m->id); ?>" class="btn btn-sm btn-danger btn-delete" data-confirm-text="Yakin ingin menghapus mata pelajaran ini?"><i class="fas fa-trash"></i> Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($mapel)): ?>
                <tr><td colspan="4" class="text-center">Belum ada data mata pelajaran.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->load->view('admin/layout_footer'); ?>
