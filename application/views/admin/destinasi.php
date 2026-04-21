<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data Destinasi</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
        body { background: #f8f9fa; margin:0; padding:0; }
        .headbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 60px;
            background: #28a745;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0,0,0,.2);
        }
        .headbar .brand { font-weight: bold; font-size: 20px; }
        .sidebar {
            position: fixed;
            top: 60px; left: 0; bottom: 0;
            width: 220px;
            background: #343a40;
            color: #fff;
            padding-top: 20px;
        }
        .sidebar a {
            display: block;
            color: #ddd;
            padding: 10px 20px;
            text-decoration: none;
        }
        .sidebar a:hover { background: #28a745; color: #fff; }
        .content {
            margin-top: 80px;
            margin-left: 240px;
            padding: 20px;
        }
  </style>
</head>
<body>

<!-- Headbar -->
<div class="headbar">
  <div class="brand">Admin Panel - Kunjungan Wisata</div>
  <div>
    <span class="mr-3">Halo, <?= $this->session->userdata('admin_name'); ?></span>
    <a href="<?= site_url('admin/logout'); ?>" class="btn btn-danger btn-sm">Logout</a>
  </div>
</div>

<!-- Sidebar -->
<div class="sidebar">
    <a href="<?= site_url('admin'); ?>">🏠 Dashboard</a>
    <a href="<?= site_url('admin/individu'); ?>">👤 Data Individu</a>
    <a href="<?= site_url('admin/kelompok'); ?>">👥 Data Kelompok</a>
    <a href="<?= site_url('admin/destinasi'); ?>">📍 Destinasi</a>
    <a href="<?= site_url('admin/profil'); ?>">⚙️ Profil</a>
</div>

<!-- Content -->
<div class="content">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Destinasi</h3>
    <div>
      <a href="<?= site_url('admin/export_destinasi'); ?>" class="btn btn-success btn-sm">⬇️ Excel</a>
      <a href="<?= site_url('admin/add_destinasi'); ?>" class="btn btn-primary btn-sm">➕ Tambah Destinasi</a>
    </div>
  </div>

  <table class="table table-bordered table-striped">
    <thead class="thead-dark">
      <tr>
        <th>ID</th>
        <th>Nama Destinasi</th>
        <th>Lokasi</th>
        <th>Link</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($destinasi as $d): 
          $url = site_url('kunjungan/'.$d->id_destinasi);
          $qr = 'https://chart.googleapis.com/chart?chs=150x150&cht=qr&chl=' . urlencode($url);
      ?>
      <tr>
        <td><?= $d->id_destinasi ?></td>
        <td><?= $d->nama_destinasi ?></td>
        <td><?= $d->lokasi ?></td>
        <td class="text-center">
          <img src="<?= $d->qr_image ?>" alt="QR <?= $d->nama_destinasi ?>" width="100">
          <br>
          <a href="<?= $d->qr_image ?>" download class="btn btn-sm btn-outline-primary mt-1">
            Download QR
          </a>
        </td>

        <td>
          <a href="<?= site_url('admin/edit_destinasi/'.$d->id_destinasi) ?>" 
             class="btn btn-sm btn-warning">Edit</a>
          <a href="<?= site_url('admin/delete_destinasi/'.$d->id_destinasi) ?>" 
             class="btn btn-sm btn-danger"
             onclick="return confirm('Hapus data ini?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

</body>
</html>
