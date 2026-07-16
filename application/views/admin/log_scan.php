<?php $this->load->view('admin/layout_header', ['title' => 'Log Scan per Kelas']); ?>

<style>
    /* Premium Card Styles */
    .class-card {
        border: none;
        border-radius: 16px;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        background: #ffffff;
        overflow: hidden;
        border-left: 6px solid #007bff;
    }
    .class-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.12);
    }
    .class-icon-wrapper {
        width: 70px;
        height: 70px;
        background: rgba(0, 123, 255, 0.1);
        color: #007bff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        margin: 0 auto 20px;
        transition: 0.3s;
    }
    .class-card:hover .class-icon-wrapper {
        background: #007bff;
        color: #ffffff;
    }
</style>

<div class="mb-4">
    <h2>Riwayat Log Scan Siswa</h2>
    <p class="text-muted">Pilih kelas di bawah ini untuk melihat riwayat log scan QR Code siswa.</p>
</div>

<div class="row">
    <?php foreach($kelas as $k): ?>
    <div class="col-md-4 col-sm-6 mb-4">
        <div class="card class-card h-100">
            <div class="card-body text-center p-4">
                <div class="class-icon-wrapper">
                    <i class="fas fa-school"></i>
                </div>
                <h4 class="font-weight-bold text-dark mb-3">Kelas <?= $k->nama_kelas; ?></h4>
                <div class="d-flex justify-content-around text-muted mb-4">
                    <div>
                        <small class="d-block text-uppercase font-weight-bold" style="font-size: 10px; letter-spacing: 1px;">Siswa</small>
                        <span class="badge badge-pill badge-primary font-weight-bold px-3 py-2 mt-1" style="font-size: 14px;"><?= $k->total_siswa; ?></span>
                    </div>
                    <div>
                        <small class="d-block text-uppercase font-weight-bold" style="font-size: 10px; letter-spacing: 1px;">Total Scan</small>
                        <span class="badge badge-pill badge-success font-weight-bold px-3 py-2 mt-1" style="font-size: 14px;"><?= $k->total_scan; ?></span>
                    </div>
                </div>
                <a href="<?= site_url('admin/log_scan?id_kelas='.$k->id); ?>" class="btn btn-primary btn-block py-2" style="border-radius: 20px; font-weight: 600;">
                    <i class="fas fa-eye mr-2"></i>Lihat Riwayat Scan
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <?php if(empty($kelas)): ?>
    <div class="col-12">
        <div class="alert alert-warning text-center py-4">
            <i class="fas fa-info-circle fa-2x mb-2 text-warning d-block"></i>
            Belum ada data kelas. Silakan tambah kelas di menu <strong>Data Kelas</strong> terlebih dahulu.
        </div>
    </div>
    <?php endif; ?>
</div>

<?php $this->load->view('admin/layout_footer'); ?>
