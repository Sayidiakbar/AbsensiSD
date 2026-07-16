<?php $this->load->view('admin/layout_header', ['title' => 'Edit Jadwal']); ?>

<h2 class="mb-4">Edit Data Jadwal</h2>

<div class="card">
    <div class="card-body">
        <form action="<?= site_url('admin/edit_jadwal/'.$jadwal->id); ?>" method="post">
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Mata Pelajaran</label>
                    <select name="id_mapel" class="form-control" required>
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        <?php foreach($mapel as $m): ?>
                            <option value="<?= $m->id; ?>" <?= ($jadwal->id_mapel == $m->id) ? 'selected' : ''; ?>><?= $m->nama_mapel; ?> (<?= $m->kode_mapel; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Pilih Guru</label>
                    <select name="id_guru" class="form-control" required>
                        <option value="">-- Pilih Guru --</option>
                        <?php foreach($guru as $g): ?>
                            <option value="<?= $g->id; ?>" <?= ($jadwal->id_guru == $g->id) ? 'selected' : ''; ?>><?= $g->name; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Pilih Kelas</label>
                    <select name="id_kelas" class="form-control" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach($kelas as $k): ?>
                            <option value="<?= $k->id; ?>" <?= ($jadwal->id_kelas == $k->id) ? 'selected' : ''; ?>><?= $k->nama_kelas; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Hari</label>
                    <select name="hari" class="form-control" required>
                        <option value="">-- Pilih Hari --</option>
                        <?php 
                            $hari_list = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                            foreach($hari_list as $h) {
                                $selected = ($jadwal->hari == $h) ? 'selected' : '';
                                echo "<option value='$h' $selected>$h</option>";
                            }
                        ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control" value="<?= substr($jadwal->jam_mulai, 0, 5); ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control" value="<?= substr($jadwal->jam_selesai, 0, 5); ?>" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
            <a href="<?= site_url('admin/jadwal'); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php $this->load->view('admin/layout_footer'); ?>
