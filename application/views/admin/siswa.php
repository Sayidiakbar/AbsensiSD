<?php $this->load->view('admin/layout_header', ['title' => 'Data Siswa']); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Siswa</h2>
    <a href="<?= site_url('admin/add_siswa'); ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Siswa</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama Lengkap</th>
                    <th>Kelas</th>
                    <th>Alamat</th>
                    <th>QR Code</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($siswa as $s): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $s->nis; ?></td>
                    <td><?= $s->nama; ?></td>
                    <td><?= $s->nama_kelas ?? 'Belum Diatur'; ?></td>
                    <td><?= $s->alamat ?? '-'; ?></td>
                    <td>
                        <?php if($s->qr_code): ?>
                            <img src="<?= base_url('assets/qrcode_siswa/'.$s->qr_code); ?>" width="80" alt="QR Code">
                            <br>
                            <a href="<?= base_url('assets/qrcode_siswa/'.$s->qr_code); ?>" download="<?= $s->nis; ?>.png" class="btn btn-sm btn-outline-info mt-1"><i class="fas fa-download"></i> Unduh</a>
                        <?php else: ?>
                            <span class="badge badge-secondary">Tidak ada QR</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?= site_url('admin/edit_siswa/'.$s->id); ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                        <a href="<?= site_url('admin/delete_siswa/'.$s->id); ?>" class="btn btn-sm btn-danger btn-delete" data-confirm-text="Yakin ingin menghapus siswa ini? QR code juga akan terhapus."><i class="fas fa-trash"></i> Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($siswa)): ?>
                <tr><td colspan="7" class="text-center">Belum ada data siswa.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->load->view('admin/layout_footer'); ?>
