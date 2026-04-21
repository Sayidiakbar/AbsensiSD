<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h3 class="text-primary"><i class="fas fa-chart-bar"></i> Laporan Absensi</h3>
            <p class="text-muted">Laporan absensi untuk semua jadwal mengajar Anda.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="<?= site_url('guru/laporan'); ?>" method="get" class="form-inline">
                <label class="mr-2 font-weight-bold">Bulan:</label>
                <select name="bulan" class="form-control mr-3">
                    <?php 
                    for($i=1; $i<=12; $i++) {
                        $selected = ($i == $bulan) ? 'selected' : '';
                        echo "<option value='$i' $selected>".date('F', mktime(0,0,0,$i,10))."</option>";
                    }
                    ?>
                </select>

                <label class="mr-2 font-weight-bold">Tahun:</label>
                <select name="tahun" class="form-control mr-3">
                    <?php 
                    $currentYear = date('Y');
                    for($i=$currentYear-2; $i<=$currentYear+1; $i++) {
                        $selected = ($i == $tahun) ? 'selected' : '';
                        echo "<option value='$i' $selected>$i</option>";
                    }
                    ?>
                </select>

                <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Jadwal (Hari & Kelas)</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Jam Masuk</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($laporan as $lap): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= date('d M Y', strtotime($lap->tanggal)); ?></td>
                            <td><?= $lap->hari; ?> - <?= $lap->nama_kelas; ?></td>
                            <td><?= $lap->nis; ?></td>
                            <td><?= $lap->nama_siswa; ?></td>
                            <td><?= $lap->jam_masuk; ?></td>
                            <td>
                                <?php if($lap->status == 'hadir'): ?>
                                    <span class="badge badge-success">Hadir</span>
                                <?php elseif($lap->status == 'izin'): ?>
                                    <span class="badge badge-info">Izin</span>
                                <?php elseif($lap->status == 'telat'): ?>
                                    <span class="badge badge-warning">Telat</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Alpha</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                        <?php if(empty($laporan)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">Belum ada data absensi untuk bulan dan tahun yang dipilih.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
