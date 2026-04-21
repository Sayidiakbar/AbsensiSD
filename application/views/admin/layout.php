<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel - Absensi Sekolah</title>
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
        .headbar .brand {
            font-weight: bold;
            font-size: 20px;
        }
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
        .sidebar a:hover {
            background: #28a745;
            color: #fff;
        }
        .content {
            margin-top: 80px;
            margin-left: 240px; /* biar ga ketiban sidebar */
            padding: 20px;
        }
    </style>
</head>
<body>

<!-- Headbar -->
<div class="headbar">
  <div class="brand">Admin Panel - Absensi Sekolah</div>
  <div>
    <span class="mr-3">Halo, <?= $this->session->userdata('name'); ?></span>
    <a href="<?= site_url('auth/logout'); ?>" class="btn btn-danger btn-sm">Logout</a>
  </div>
</div>

<!-- Sidebar -->
<div class="sidebar">
    <a href="<?= site_url('admin/dashboard'); ?>">🏠 Dashboard</a>
    <a href="<?= site_url('admin/guru'); ?>">👨‍🏫 Data Guru</a>
    <a href="<?= site_url('admin/siswa'); ?>">👦 Data Siswa</a>
    <a href="<?= site_url('admin/kelas'); ?>">🏫 Data Kelas</a>
    <a href="<?= site_url('admin/jadwal'); ?>">📅 Jadwal</a>
    <a href="<?= site_url('admin/rekap_absensi'); ?>">📊 Rekap Absensi</a>
</div>

<!-- Content -->
<div class="content">
  <?php $this->load->view($content); ?>
</div>

</body>
</html>
