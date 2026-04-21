<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Jadwal - Absensi SD</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body { background: #f4f6f9; margin:0; padding:0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .headbar {
            position: fixed; top: 0; left: 0; right: 0;
            height: 60px; background: #007bff; color: #fff;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 20px; z-index: 1000;
            box-shadow: 0 2px 5px rgba(0,0,0,.1);
        }
        .headbar .brand { font-weight: bold; font-size: 22px; }
        .sidebar {
            position: fixed; top: 60px; left: 0; bottom: 0;
            width: 250px; background: #343a40; color: #fff; padding-top: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,.1);
        }
        .sidebar a { display: block; color: #c2c7d0; padding: 12px 20px; text-decoration: none; font-size: 16px; transition: 0.3s; }
        .sidebar a:hover { background: #007bff; color: #fff; }
        .sidebar a i { margin-right: 10px; width: 20px; text-align: center; }
        .content { margin-top: 80px; margin-left: 270px; padding: 20px; padding-right: 40px; }
    </style>
</head>
<body>

<!-- Headbar -->
<div class="headbar">
  <div class="brand"><i class="fas fa-school mr-2"></i>Absensi SD</div>
  <div>
    <span class="mr-3">Halo, <?= $this->session->userdata('name') ?? 'Admin'; ?></span>
    <a href="<?= site_url('auth/logout'); ?>" class="btn btn-light btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</div>

<!-- Sidebar -->
<div class="sidebar">
    <a href="<?= site_url('admin/dashboard'); ?>"><i class="fas fa-home"></i> Dashboard</a>
    <a href="<?= site_url('admin/guru'); ?>"><i class="fas fa-chalkboard-teacher"></i> Data Guru</a>
    <a href="<?= site_url('admin/kelas'); ?>"><i class="fas fa-chalkboard"></i> Data Kelas</a>
    <a href="<?= site_url('admin/siswa'); ?>"><i class="fas fa-user-graduate"></i> Data Siswa</a>
    <a href="<?= site_url('admin/log_scan'); ?>"><i class="fas fa-qrcode"></i> Log Scan</a>
    <a href="<?= site_url('admin/jadwal'); ?>"><i class="fas fa-calendar-alt"></i> Data Jadwal</a>
</div>

<!-- Content -->
<div class="content">
    <h2 class="mb-4">Edit Data Jadwal</h2>

    <div class="card">
        <div class="card-body">
            <form action="<?= site_url('admin/edit_jadwal/'.$jadwal->id); ?>" method="post">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Pilih Guru</label>
                        <select name="id_guru" class="form-control" required>
                            <option value="">-- Pilih Guru --</option>
                            <?php foreach($guru as $g): ?>
                                <option value="<?= $g->id; ?>" <?= ($jadwal->id_guru == $g->id) ? 'selected' : ''; ?>><?= $g->name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group col-md-6">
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
</div>

</body>
</html>
