<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h4 class="card-title text-primary">Selamat Datang, <?= $this->session->userdata('name'); ?>!</h4>
                    <p class="card-text text-muted">Ini adalah halaman dashboard untuk Guru. Di sini Anda dapat mengelola absensi kelas Anda dan melihat laporannya.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <h5 class="card-title">Total Absensi Hari Ini</h5>
                    <p class="card-text display-4"><?= isset($statistik['total_absensi']) ? $statistik['total_absensi'] : 0; ?></p>
                    <a href="<?= site_url('guru/absensi'); ?>" class="btn btn-light btn-sm text-primary">Input Sekarang</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <h5 class="card-title">Siswa Hadir Hari Ini</h5>
                    <p class="card-text display-4"><?= isset($statistik['total_hadir']) ? $statistik['total_hadir'] : 0; ?></p>
                    <a href="<?= site_url('guru/laporan'); ?>" class="btn btn-light btn-sm text-success">Lihat Detail</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white shadow">
                <div class="card-body">
                    <h5 class="card-title">Siswa Absen/Izin Hari Ini</h5>
                    <p class="card-text display-4"><?= isset($statistik['total_absen']) ? $statistik['total_absen'] : 0; ?></p>
                    <a href="<?= site_url('guru/laporan'); ?>" class="btn btn-light btn-sm text-danger">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>
