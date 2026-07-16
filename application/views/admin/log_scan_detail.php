<?php $this->load->view('admin/layout_header', ['title' => 'Log Scan Kelas ' . $kelas_detail->nama_kelas]); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Riwayat Log Scan Kelas <?= $kelas_detail->nama_kelas; ?></h2>
        <p class="text-muted mb-0">Menampilkan semua riwayat scan QR Code siswa untuk kelas ini.</p>
    </div>
    <a href="<?= site_url('admin/log_scan'); ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <table class="table table-bordered table-striped table-hover">
            <thead class="thead-dark">
                <tr>
                    <th width="8%">No</th>
                    <th width="20%">NIS</th>
                    <th width="35%">Nama Siswa</th>
                    <th width="15%">Kelas</th>
                    <th width="22%">Waktu Scan</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; foreach($log_scan as $log): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $log->nis; ?></td>
                    <td><?= $log->nama; ?></td>
                    <td><span class="badge badge-info"><?= $log->nama_kelas; ?></span></td>
                    <td><i class="far fa-clock mr-1 text-muted"></i> <?= date('d M Y H:i:s', strtotime($log->waktu_scan)); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($log_scan)): ?>
                <tr><td colspan="5" class="text-center py-4">Belum ada riwayat scan untuk kelas ini.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->load->view('admin/layout_footer'); ?>
