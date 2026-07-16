<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="text-primary"><i class="fas fa-calendar-alt"></i> Pilih Jadwal Mengajar</h3>
            <p class="text-muted">Pilih jadwal kelas Anda untuk melakukan input absensi siswa.</p>
        </div>
    </div>

    <div class="row">
        <?php 
        $hari_indonesia = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
        $hari_ini = $hari_indonesia[date('N')];
        $jam_sekarang = date('H:i:s');
        
        foreach($jadwal as $j): 
            $is_active = ($j->hari === $hari_ini && $jam_sekarang >= $j->jam_mulai && $jam_sekarang <= $j->jam_selesai);
        ?>
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100 <?= !$is_active ? 'card-locked' : 'card-active'; ?>" style="border-radius: 12px; transition: 0.3s; <?= !$is_active ? 'opacity: 0.75;' : ''; ?>">
                <div class="card-body text-center d-flex flex-column justify-content-between p-4" style="background: #ffffff; border-radius: 12px;">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge badge-pill <?= $is_active ? 'badge-success' : 'badge-secondary'; ?> font-weight-bold px-2 py-1">
                                <?= $is_active ? '● Aktif Sekarang' : '○ Terkunci'; ?>
                            </span>
                            <?php if(!$is_active): ?>
                                <span class="text-muted" title="Belum waktunya masuk kelas"><i class="fas fa-lock text-secondary"></i></span>
                            <?php else: ?>
                                <span class="text-success" title="Kelas sedang berlangsung"><i class="fas fa-lock-open text-success"></i></span>
                            <?php endif; ?>
                        </div>
                        <h4 class="card-title font-weight-bold mt-2 text-dark">Kelas <?= $j->nama_kelas; ?></h4>
                        <p class="font-weight-bold text-info mb-1" style="font-size: 15px;">
                            <i class="fas fa-book mr-1"></i> <?= $j->nama_mapel ? $j->nama_mapel . ' (' . $j->kode_mapel . ')' : '-'; ?>
                        </p>
                        <p class="card-text text-muted mb-3" style="font-size: 14px;">
                            <i class="fas fa-clock text-primary mr-1"></i> <?= $j->hari; ?>, <?= substr($j->jam_mulai, 0, 5); ?> - <?= substr($j->jam_selesai, 0, 5); ?>
                        </p>
                    </div>
                    <hr class="w-100">
                    <?php if($is_active): ?>
                        <a href="<?= site_url('guru/input_absensi/'.$j->id); ?>" class="btn btn-primary btn-block py-2 font-weight-bold" style="border-radius: 20px;">
                            <i class="fas fa-edit mr-1"></i> Input Absensi
                        </a>
                    <?php else: ?>
                        <a href="javascript:void(0);" class="btn btn-secondary btn-block btn-locked py-2 font-weight-bold" style="border-radius: 20px;">
                            <i class="fas fa-lock mr-1"></i> Input Absensi
                        </a>
                    <?php endif; ?>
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


<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Event click untuk tombol kelas terkunci
        document.querySelectorAll('.btn-locked').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Akses Ditolak',
                    text: 'Maaf anda belum waktunya masuk kelas',
                    confirmButtonColor: '#dc3545'
                });
            });
        });
    });
</script>

<?php if($this->session->flashdata('error_lock')): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: 'error',
                title: 'Akses Ditolak',
                text: 'Maaf anda belum waktunya masuk kelas',
                confirmButtonColor: '#dc3545'
            });
        });
    </script>
<?php endif; ?>
