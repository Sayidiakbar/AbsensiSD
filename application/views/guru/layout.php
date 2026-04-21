<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Guru Panel - Absensi Sekolah</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
        body { background: #f4f6f9; margin:0; padding:0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .headbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 60px;
            background: #007bff;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0,0,0,.1);
        }
        .headbar .brand {
            font-weight: 600;
            font-size: 20px;
        }
        .sidebar {
            position: fixed;
            top: 60px; left: 0; bottom: 0;
            width: 240px;
            background: #ffffff;
            color: #333;
            padding-top: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,.05);
        }
        .sidebar a {
            display: block;
            color: #555;
            padding: 12px 20px;
            text-decoration: none;
            font-weight: 500;
            border-left: 4px solid transparent;
            transition: all 0.3s;
        }
        .sidebar a:hover {
            background: #f8f9fa;
            color: #007bff;
            border-left-color: #007bff;
        }
        .content {
            margin-top: 60px;
            margin-left: 240px;
            padding: 30px;
        }
    </style>
</head>
<body>

<!-- Headbar -->
<div class="headbar">
  <div class="brand">Guru Panel - Absensi SD</div>
  <div>
    <span class="mr-3">Halo, <?= $this->session->userdata('name'); ?></span>
    <a href="<?= site_url('auth/logout'); ?>" class="btn btn-light btn-sm text-primary font-weight-bold">Logout</a>
  </div>
</div>

<!-- Sidebar -->
<div class="sidebar">
    <a href="<?= site_url('guru/dashboard'); ?>">🏠 Dashboard</a>
    <a href="<?= site_url('guru/absensi'); ?>">📝 Input Absensi</a>
    <a href="<?= site_url('guru/laporan'); ?>">📊 Laporan Absensi</a>
    <a href="<?= site_url('guru/profil'); ?>">⚙️ Profil Saya</a>
</div>

<!-- Content -->
<div class="content">
  <?php $this->load->view($content); ?>
</div>

</body>
</html>
