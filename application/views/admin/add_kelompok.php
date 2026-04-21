<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tambah Kunjungan Kelompok</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
        body { background: #f8f9fa; margin:0; padding:0; }
        .headbar { position: fixed; top:0; left:0; right:0; height:60px; background:#28a745; color:#fff; display:flex; align-items:center; justify-content:space-between; padding:0 20px; z-index:1000; box-shadow:0 2px 5px rgba(0,0,0,.2);}
        .headbar .brand { font-weight:bold; font-size:20px; }
        .sidebar { position:fixed; top:60px; left:0; bottom:0; width:220px; background:#343a40; color:#fff; padding-top:20px; }
        .sidebar a { display:block; color:#ddd; padding:10px 20px; text-decoration:none; }
        .sidebar a:hover { background:#28a745; color:#fff; }
        .content { margin-top:80px; margin-left:240px; padding:20px; }
  </style>
</head>
<body>

<div class="headbar">
  <div class="brand">Admin Panel - Tambah Kelompok</div>
  <div>
    <span class="mr-3">Halo, <?= $this->session->userdata('admin_name'); ?></span>
    <a href="<?= site_url('admin/logout'); ?>" class="btn btn-danger btn-sm">Logout</a>
  </div>
</div>

<div class="sidebar">
    
    <a href="<?= site_url('admin'); ?>">🏠 Dashboard</a>
    <a href="<?= site_url('admin/individu'); ?>">👤 Data Individu</a>
    <a href="<?= site_url('admin/kelompok'); ?>">👥 Data Kelompok</a>
    <a href="<?= site_url('admin/destinasi'); ?>">📍 Destinasi</a>
    <a href="<?= site_url('admin/profil'); ?>">⚙️ Profil</a>
</div>

<div class="content">
  <h3>Tambah Kunjungan Kelompok</h3>

  <form method="post" action="<?= site_url('admin/add_kelompok'); ?>">
    <div class="form-group">
        <label>Nama Kelompok</label>
        <input type="text" name="nama_kelompok" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Jumlah Peserta</label>
        <input type="number" name="jumlah_peserta" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Destinasi</label>
        <select name="id_destinasi" class="form-control" required>
            <?php foreach($destinasi as $d): ?>
                <option value="<?= $d->id_destinasi ?>"><?= $d->nama_destinasi ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="<?= site_url('admin/kelompok'); ?>" class="btn btn-secondary">Batal</a>
  </form>
</div>

</body>
</html>
