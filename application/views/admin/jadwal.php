<?php $this->load->view('admin/layout_header', ['title' => 'Data Jadwal Mengajar']); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Jadwal Mengajar</h2>
    <a href="<?= site_url('admin/add_jadwal'); ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Jadwal</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Guru</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($jadwal as $j): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $j->nama_guru; ?></td>
                    <td><?= $j->nama_mapel ? $j->nama_mapel . ' (' . $j->kode_mapel . ')' : '-'; ?></td>
                    <td><?= $j->nama_kelas; ?></td>
                    <td><?= $j->hari; ?></td>
                    <td><?= substr($j->jam_mulai, 0, 5); ?> - <?= substr($j->jam_selesai, 0, 5); ?></td>
                    <td>
                        <a href="<?= site_url('admin/edit_jadwal/'.$j->id); ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                        <a href="<?= site_url('admin/delete_jadwal/'.$j->id); ?>" class="btn btn-sm btn-danger btn-delete" data-confirm-text="Yakin ingin menghapus jadwal mengajar ini?"><i class="fas fa-trash"></i> Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($jadwal)): ?>
                <tr><td colspan="7" class="text-center">Belum ada data jadwal.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->load->view('admin/layout_footer'); ?>
