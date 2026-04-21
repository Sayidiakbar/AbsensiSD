<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Destinasi</title>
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
  <div class="brand">Admin Panel - Kunjungan Wisata</div>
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
  <h3>Edit Destinasi</h3>

  <form method="post" action="<?= site_url('admin/edit_destinasi/'.$destinasi->id_destinasi); ?>">
    <div class="form-group">
        <label>Nama Destinasi</label>
        <input type="text" name="nama_destinasi" class="form-control" value="<?= $destinasi->nama_destinasi ?>" required>
    </div>
    <div class="form-group">
        <label>Lokasi</label>
        <input type="text" name="lokasi" class="form-control" value="<?= $destinasi->lokasi ?>" required>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="<?= site_url('admin/destinasi'); ?>" class="btn btn-secondary">Batal</a>
  </form>
</div>

</body>
</html>
