<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="text-primary"><i class="fas fa-list-check"></i> Input Absensi Kelas <?= $jadwal->nama_kelas; ?></h3>
                    <p class="text-muted">Jadwal: <?= $jadwal->hari; ?>, <?= substr($jadwal->jam_mulai, 0, 5); ?> - <?= substr($jadwal->jam_selesai, 0, 5); ?></p>
                </div>
                <a href="<?= site_url('guru/absensi'); ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </div>
    </div>

    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="<?= site_url('guru/input_absensi/'.$jadwal->id); ?>" method="get" class="form-inline mb-4">
                <label class="mr-2 font-weight-bold">Tanggal Absensi:</label>
                <input type="date" name="tanggal" class="form-control mr-2" value="<?= $tanggal; ?>" required>
                <button type="submit" class="btn btn-info">Tampilkan</button>
            </form>

            <form action="<?= site_url('guru/input_absensi/'.$jadwal->id.'?tanggal='.$tanggal); ?>" method="post">
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">NIS</th>
                            <th width="40%">Nama Siswa</th>
                            <th width="40%">Status Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($siswa as $s): ?>
                        <?php 
                            // Default status is 'alpha' or fetch from existing record
                            $current_status = 'alpha';
                            if (isset($absensi_hari_ini[$s->id])) {
                                $current_status = $absensi_hari_ini[$s->id]->status;
                            }
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $s->nis; ?></td>
                            <td><?= $s->nama; ?></td>
                            <td>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status[<?= $s->id; ?>]" id="hadir_<?= $s->id; ?>" value="hadir" <?= ($current_status == 'hadir') ? 'checked' : ''; ?>>
                                    <label class="form-check-label text-success font-weight-bold" for="hadir_<?= $s->id; ?>">Hadir</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status[<?= $s->id; ?>]" id="izin_<?= $s->id; ?>" value="izin" <?= ($current_status == 'izin') ? 'checked' : ''; ?>>
                                    <label class="form-check-label text-info font-weight-bold" for="izin_<?= $s->id; ?>">Izin/Sakit</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status[<?= $s->id; ?>]" id="telat_<?= $s->id; ?>" value="telat" <?= ($current_status == 'telat') ? 'checked' : ''; ?>>
                                    <label class="form-check-label text-warning font-weight-bold" for="telat_<?= $s->id; ?>">Telat</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status[<?= $s->id; ?>]" id="alpha_<?= $s->id; ?>" value="alpha" <?= ($current_status == 'alpha') ? 'checked' : ''; ?>>
                                    <label class="form-check-label text-danger font-weight-bold" for="alpha_<?= $s->id; ?>">Alpha</label>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                        <?php if(empty($siswa)): ?>
                        <tr><td colspan="4" class="text-center">Belum ada siswa di kelas ini.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                
                <?php if(!empty($siswa)): ?>
                <div class="mt-3 text-right">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Simpan Absensi</button>
                </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>
