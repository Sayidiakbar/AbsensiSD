<?php
$nama_bulan = [
    '01' => 'Januari',
    '02' => 'Februari',
    '03' => 'Maret',
    '04' => 'April',
    '05' => 'Mei',
    '06' => 'Juni',
    '07' => 'Juli',
    '08' => 'Agustus',
    '09' => 'September',
    '10' => 'Oktober',
    '11' => 'November',
    '12' => 'Desember'
];
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="text-primary"><i class="fas fa-chart-line"></i> Laporan Absensi Siswa</h3>
            <p class="text-muted">Pantau dan filter riwayat kehadiran siswa per kelas secara terstruktur.</p>
        </div>
    </div>

    <?php if (!$selected_jadwal): ?>
        <!-- === FLOW 1: PILIH KELAS (BAGAN PER KELAS) === -->
        
        <!-- Search Bar Kelas -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <div class="card-body p-3">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-right-0" style="border-radius: 8px 0 0 8px; border-color: #cbd5e0; color: #a0aec0;">
                            <i class="fas fa-search"></i>
                        </span>
                    </div>
                    <input type="text" id="search-kelas-input" class="form-control border-left-0" style="border-radius: 0 8px 8px 0; border-color: #cbd5e0; height: 45px; font-size: 15px;" placeholder="Cari berdasarkan nama kelas atau mata pelajaran (misal: I-A, Matematika)...">
                </div>
            </div>
        </div>

        <div class="row">
            <?php foreach ($jadwal_list as $j): ?>
                <div class="col-md-4 mb-4 class-card" data-kelas="<?= strtolower($j->nama_kelas); ?>" data-mapel="<?= strtolower($j->nama_mapel ? $j->nama_mapel : ''); ?>">
                    <div class="card shadow-sm border-0 h-100" style="border-radius: 15px; transition: all 0.3s; border-left: 5px solid #088d80;">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <h4 class="font-weight-bold text-dark mb-2">Kelas <?= $j->nama_kelas; ?></h4>
                                <h5 class="text-info font-weight-bold mb-3" style="font-size: 15px;">
                                    <i class="fas fa-book mr-2"></i><?= $j->nama_mapel ? $j->nama_mapel . ' (' . $j->kode_mapel . ')' : '-'; ?>
                                </h5>
                                <p class="text-muted mb-0" style="font-size: 13.5px;">
                                    <i class="fas fa-clock text-secondary mr-2"></i><?= $j->hari; ?>, <?= substr($j->jam_mulai, 0, 5); ?> - <?= substr($j->jam_selesai, 0, 5); ?>
                                </p>
                            </div>
                            <div class="mt-4">
                                <a href="<?= site_url('guru/laporan?id_jadwal=' . $j->id); ?>" class="btn btn-outline-primary btn-block font-weight-bold py-2" style="border-radius: 20px;">
                                    <i class="fas fa-eye mr-1"></i> Lihat Laporan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (empty($jadwal_list)): ?>
                <div class="col-12">
                    <div class="alert alert-warning shadow-sm border-0" style="border-radius: 10px;">
                        <i class="fas fa-exclamation-triangle mr-2"></i> Anda belum memiliki jadwal mengajar yang diatur oleh Admin.
                    </div>
                </div>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <!-- === FLOW 2: LAPORAN DETAIL KELAS YANG DIPILIH === -->
        <a href="<?= site_url('guru/laporan'); ?>" class="btn btn-outline-secondary mb-4 shadow-sm" style="border-radius: 20px; font-weight: 600;">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Pilih Kelas
        </a>

        <!-- Ringkasan Kelas -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px; background: linear-gradient(135deg, #088d80 0%, #0ea599 100%); color: #ffffff;">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="font-weight-bold mb-1">Laporan Absensi Kelas <?= $selected_jadwal->nama_kelas; ?></h4>
                        <p class="mb-0 opacity-90" style="font-size: 15px;">
                            Mata Pelajaran: <strong><?= $selected_jadwal->nama_mapel ? $selected_jadwal->nama_mapel . ' (' . $selected_jadwal->kode_mapel . ')' : '-'; ?></strong> &bull; 
                            Jadwal: <strong><?= $selected_jadwal->hari; ?>, <?= substr($selected_jadwal->jam_mulai, 0, 5); ?> - <?= substr($selected_jadwal->jam_selesai, 0, 5); ?></strong>
                        </p>
                    </div>
                    <div class="col-md-4 text-md-right mt-3 mt-md-0">
                        <i class="fas fa-school fa-3x opacity-30"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Navigasi Filter -->
        <div class="d-flex mb-4 bg-white p-2 shadow-sm rounded-pill align-items-center" style="max-width: 450px;">
            <a href="<?= site_url('guru/laporan?id_jadwal=' . $selected_jadwal->id . '&filter_type=bulanan'); ?>" class="flex-fill text-center py-2 px-3 rounded-pill font-weight-bold transition-all text-decoration-none <?= $filter_type === 'bulanan' ? 'bg-primary text-white' : 'text-muted'; ?>">
                <i class="fas fa-calendar-alt mr-2"></i>Laporan Bulanan
            </a>
            <a href="<?= site_url('guru/laporan?id_jadwal=' . $selected_jadwal->id . '&filter_type=harian'); ?>" class="flex-fill text-center py-2 px-3 rounded-pill font-weight-bold transition-all text-decoration-none <?= $filter_type === 'harian' ? 'bg-primary text-white' : 'text-muted'; ?>">
                <i class="fas fa-calendar-day mr-2"></i>Laporan Harian
            </a>
        </div>

        <!-- Card Filter Parameter -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 15px;">
            <div class="card-body p-4">
                <?php if ($filter_type === 'bulanan'): ?>
                    <!-- Form Filter Bulanan -->
                    <form action="<?= site_url('guru/laporan'); ?>" method="get" class="form-row align-items-end">
                        <input type="hidden" name="id_jadwal" value="<?= $selected_jadwal->id; ?>">
                        <input type="hidden" name="filter_type" value="bulanan">
                        
                        <div class="form-group col-md-3 mb-0">
                            <label class="font-weight-bold text-dark mb-2">Bulan</label>
                            <select name="bulan" class="form-control" style="border-radius: 8px;">
                                <?php foreach ($nama_bulan as $num => $name): ?>
                                    <option value="<?= $num; ?>" <?= $num == $bulan ? 'selected' : ''; ?>><?= $name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group col-md-3 mb-0">
                            <label class="font-weight-bold text-dark mb-2">Tahun</label>
                            <select name="tahun" class="form-control" style="border-radius: 8px;">
                                <?php 
                                $currentYear = date('Y');
                                for ($i = $currentYear - 2; $i <= $currentYear + 1; $i++): 
                                ?>
                                    <option value="<?= $i; ?>" <?= $i == $tahun ? 'selected' : ''; ?>><?= $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        
                        <div class="form-group col-md-3 mb-0">
                            <button type="submit" class="btn btn-primary btn-block font-weight-bold" style="border-radius: 8px; height: 43px;">
                                <i class="fas fa-filter mr-1"></i> Terapkan Filter
                            </button>
                        </div>

                        <div class="form-group col-md-3 mb-0">
                            <a href="<?= site_url('guru/export_laporan_pdf?id_jadwal=' . $selected_jadwal->id . '&filter_type=bulanan&bulan=' . $bulan . '&tahun=' . $tahun); ?>" class="btn btn-danger btn-block font-weight-bold" style="border-radius: 8px; height: 43px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-file-pdf mr-2"></i> Export PDF
                            </a>
                        </div>
                    </form>
                <?php else: ?>
                    <!-- Form Filter Harian -->
                    <form action="<?= site_url('guru/laporan'); ?>" method="get" class="form-row align-items-end">
                        <input type="hidden" name="id_jadwal" value="<?= $selected_jadwal->id; ?>">
                        <input type="hidden" name="filter_type" value="harian">
                        
                        <div class="form-group col-md-6 mb-0">
                            <label class="font-weight-bold text-dark mb-2">Pilih Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= $tanggal; ?>" style="border-radius: 8px; height: 43px;" required>
                        </div>
                        
                        <div class="form-group col-md-3 mb-0">
                            <button type="submit" class="btn btn-primary btn-block font-weight-bold" style="border-radius: 8px; height: 43px;">
                                <i class="fas fa-filter mr-1"></i> Terapkan Filter
                            </button>
                        </div>

                        <div class="form-group col-md-3 mb-0">
                            <a href="<?= site_url('guru/export_laporan_pdf?id_jadwal=' . $selected_jadwal->id . '&filter_type=harian&tanggal=' . $tanggal); ?>" class="btn btn-danger btn-block font-weight-bold" style="border-radius: 8px; height: 43px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-file-pdf mr-2"></i> Export PDF
                            </a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Card Hasil Laporan -->
        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-body p-4">
                
                <?php if ($filter_type === 'bulanan'): ?>
                    <!-- === LAPORAN BULANAN (GRID 30 HARI) === -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="font-weight-bold text-dark mb-0">Realisasi Kehadiran Bulanan: <?= $nama_bulan[$bulan] . ' ' . $tahun; ?></h5>
                        <div class="small text-muted d-flex align-items-center gap-3">
                            <span class="mr-2"><i class="fas fa-check text-success"></i> Hadir</span>
                            <span class="mr-2"><span class="badge badge-info" style="padding: 1px 4px; font-size: 9px;">I</span> Izin</span>
                            <span><i class="fas fa-times text-danger"></i> Alpha</span>
                        </div>
                    </div>

                    <?php 
                    $num_days = date('t', mktime(0, 0, 0, $bulan, 1, $tahun)); 
                    ?>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-center" style="font-size: 13.5px; min-width: 1000px;">
                            <thead class="bg-light text-dark">
                                <tr>
                                    <th width="4%" class="align-middle">No</th>
                                    <th width="20%" class="text-left align-middle">Nama Siswa</th>
                                    <?php for ($d = 1; $d <= $num_days; $d++): ?>
                                        <th style="padding: 8px 4px; font-weight: 700; width: 2.2%;" class="<?= in_array($d, $class_days) ? 'bg-info text-white' : ''; ?>" title="<?= in_array($d, $class_days) ? 'Ada Pertemuan Kelas' : 'Tidak Ada Pertemuan'; ?>">
                                            <?= $d; ?>
                                        </th>
                                    <?php endfor; ?>
                                    <th width="8%" class="align-middle bg-success text-white">Total Hadir</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($siswa as $s): ?>
                                    <tr>
                                        <td class="align-middle font-weight-bold"><?= $no++; ?></td>
                                        <td class="text-left align-middle font-weight-bold text-dark"><?= $s->nama; ?></td>
                                        
                                        <?php 
                                        $total_hadir_siswa = 0;
                                        for ($d = 1; $d <= $num_days; $d++):
                                            $status = isset($absensi_map[$s->id][$d]) ? $absensi_map[$s->id][$d] : null;
                                            $has_class = in_array($d, $class_days);
                                            
                                            if ($status === 'hadir' || $status === 'telat') {
                                                $total_hadir_siswa++;
                                            }
                                        ?>
                                            <td class="align-middle font-weight-bold" style="padding: 8px 4px;">
                                                <?php if ($status === 'hadir' || $status === 'telat'): ?>
                                                    <i class="fas fa-check text-success" title="<?= ucfirst($status); ?>"></i>
                                                <?php elseif ($status === 'izin'): ?>
                                                    <span class="badge badge-info" title="Izin/Sakit" style="font-size: 9px; padding: 2px 4px;">I</span>
                                                <?php elseif ($status === 'alpha'): ?>
                                                    <i class="fas fa-times text-danger" title="Alpha"></i>
                                                <?php else: ?>
                                                    <!-- Jika tidak ada record absensi -->
                                                    <?php if ($has_class): ?>
                                                        <!-- Jika kelas diselenggarakan tapi siswa tidak absen, default dihitung Alpha -->
                                                        <i class="fas fa-times text-danger" title="Alpha (Tidak Absen)"></i>
                                                    <?php else: ?>
                                                        <span class="text-muted opacity-30">-</span>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </td>
                                        <?php endfor; ?>
                                        
                                        <td class="align-middle font-weight-bold bg-light-green text-success" style="font-size: 15px;">
                                            <?= $total_hadir_siswa; ?> Hari
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                
                                <?php if (empty($siswa)): ?>
                                    <tr>
                                        <td colspan="<?= $num_days + 3; ?>" class="text-center py-4 text-muted">Belum ada data siswa di kelas ini.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                <?php else: ?>
                    <!-- === LAPORAN HARIAN (DAFTAR KEHADIRAN) === -->
                    <div class="mb-3">
                        <h5 class="font-weight-bold text-dark">Daftar Kehadiran Harian: <?= date('d M Y', strtotime($tanggal)); ?></h5>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="bg-light">
                                <tr>
                                    <th width="6%">No</th>
                                    <th width="15%">NIS</th>
                                    <th width="40%">Nama Siswa</th>
                                    <th width="15%">Jam Masuk</th>
                                    <th width="24%">Status Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1; 
                                $class_recorded = !empty($absensi_hari_ini);
                                foreach ($siswa as $s): 
                                    $status = 'alpha';
                                    $jam_masuk = '-';
                                    
                                    if (isset($absensi_hari_ini[$s->id])) {
                                        $status = $absensi_hari_ini[$s->id]->status;
                                        $jam_masuk = substr($absensi_hari_ini[$s->id]->jam_masuk, 0, 5);
                                    }
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $s->nis; ?></td>
                                        <td class="font-weight-bold text-dark"><?= $s->nama; ?></td>
                                        <td><?= $jam_masuk; ?></td>
                                        <td>
                                            <?php if (!$class_recorded): ?>
                                                <span class="text-muted" style="font-size: 13.5px;"><i class="fas fa-minus mr-1"></i> Belum Diabsen</span>
                                            <?php else: ?>
                                                <?php if ($status == 'hadir'): ?>
                                                    <span class="badge badge-success px-3 py-2 font-weight-bold" style="border-radius: 20px;"><i class="fas fa-check-circle mr-1"></i> Hadir</span>
                                                <?php elseif ($status == 'telat'): ?>
                                                    <span class="badge badge-warning px-3 py-2 font-weight-bold text-dark" style="border-radius: 20px;"><i class="fas fa-clock mr-1"></i> Telat</span>
                                                <?php elseif ($status == 'izin'): ?>
                                                    <span class="badge badge-info px-3 py-2 font-weight-bold" style="border-radius: 20px;"><i class="fas fa-info-circle mr-1"></i> Izin/Sakit</span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger px-3 py-2 font-weight-bold" style="border-radius: 20px;"><i class="fas fa-times-circle mr-1"></i> Alpha</span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                
                                <?php if (empty($siswa)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data siswa di kelas ini.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    /* Styling customizations for high-end look */
    .bg-light-green {
        background-color: rgba(25, 135, 84, 0.08) !important;
    }
    .opacity-90 {
        opacity: 0.9;
    }
    .opacity-30 {
        opacity: 0.3;
    }
    .transition-all {
        transition: all 0.25s ease;
    }
    .rounded-pill {
        border-radius: 50rem !important;
    }
    .bg-primary {
        background-color: #088d80 !important;
    }
    .text-primary {
        color: #088d80 !important;
    }
    .btn-outline-primary {
        color: #088d80;
        border-color: #088d80;
    }
    .btn-outline-primary:hover {
        background-color: #088d80;
        border-color: #088d80;
        color: #ffffff;
    }
    .btn-primary {
        background-color: #088d80;
        border-color: #088d80;
    }
    .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
        background-color: #055e55 !important;
        border-color: #055e55 !important;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(8, 141, 128, 0.03);
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById('search-kelas-input');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();
                const cards = document.querySelectorAll('.class-card');
                
                cards.forEach(card => {
                    const kelas = card.getAttribute('data-kelas') || '';
                    const mapel = card.getAttribute('data-mapel') || '';
                    
                    if (kelas.includes(query) || mapel.includes(query)) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }
    });
</script>
