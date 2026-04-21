<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="text-primary"><i class="fas fa-calendar-alt"></i> Pilih Jadwal Mengajar</h3>
            <p class="text-muted">Pilih jadwal kelas Anda untuk melakukan input absensi siswa.</p>
        </div>
    </div>

    <div class="row">
        <?php foreach($jadwal as $j): ?>
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <h4 class="card-title text-dark"><?= $j->nama_kelas; ?></h4>
                    <p class="card-text text-muted mb-1">
                        <i class="fas fa-clock"></i> <?= $j->hari; ?>, <?= substr($j->jam_mulai, 0, 5); ?> - <?= substr($j->jam_selesai, 0, 5); ?>
                    </p>
                    <hr>
                    <a href="<?= site_url('guru/input_absensi/'.$j->id); ?>" class="btn btn-primary btn-block">
                        <i class="fas fa-edit"></i> Input Absensi
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if(empty($jadwal)): ?>
        <div class="col-12">
            <div class="alert alert-warning">
                Anda belum memiliki jadwal mengajar yang diatur oleh Admin.
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
