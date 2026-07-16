<?php $this->load->view('admin/layout_header', ['title' => 'Tambah Jadwal']); ?>

<h2 class="mb-4">Tambah Data Jadwal</h2>

<div class="card">
    <div class="card-body">
        <form action="<?= site_url('admin/add_jadwal'); ?>" method="post">
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Mata Pelajaran</label>
                    <select name="id_mapel" class="form-control" required>
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        <?php foreach($mapel as $m): ?>
                            <option value="<?= $m->id; ?>"><?= $m->nama_mapel; ?> (<?= $m->kode_mapel; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Pilih Guru</label>
                    <select name="id_guru" class="form-control" required>
                        <option value="">-- Pilih Guru --</option>
                        <?php foreach($guru as $g): ?>
                            <option value="<?= $g->id; ?>"><?= $g->name; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Pilih Kelas</label>
                    <select name="id_kelas" class="form-control" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach($kelas as $k): ?>
                            <option value="<?= $k->id; ?>"><?= $k->nama_kelas; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Hari</label>
                    <select name="hari" class="form-control" required>
                        <option value="">-- Pilih Hari --</option>
                        <option value="Senin">Senin</option>
                        <option value="Selasa">Selasa</option>
                        <option value="Rabu">Rabu</option>
                        <option value="Kamis">Kamis</option>
                        <option value="Jumat">Jumat</option>
                        <option value="Sabtu">Sabtu</option>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="<?= site_url('admin/jadwal'); ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<?php $this->load->view('admin/layout_footer'); ?>
