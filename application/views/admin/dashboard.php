<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Absensi SD</title>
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
        .stat-card { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,.1); transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 6px 12px rgba(0,0,0,.15); }
        .stat-card .card-body { padding: 30px; display: flex; justify-content: space-between; align-items: center; }
        .stat-card h3 { font-size: 36px; font-weight: bold; margin: 0; }
        .stat-card h5 { font-size: 18px; margin: 0; opacity: 0.8; }
        .stat-card .icon { font-size: 50px; opacity: 0.3; }
        .bg-gradient-primary { background: linear-gradient(45deg, #007bff, #00d2ff); color: white; }
        .bg-gradient-success { background: linear-gradient(45deg, #28a745, #a8e063); color: white; }
        .bg-gradient-warning { background: linear-gradient(45deg, #ffc107, #ffecd2); color: #333; }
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
    <h2 class="mb-4">Dashboard Statistik</h2>
    <div class="row">
        <!-- Card Guru -->
        <div class="col-md-4 mb-4">
            <div class="card stat-card bg-gradient-primary">
                <div class="card-body">
                    <div>
                        <h3><?= isset($total_guru) ? $total_guru : 0; ?></h3>
                        <h5>Total Guru</h5>
                    </div>
                    <div class="icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Kelas -->
        <div class="col-md-4 mb-4">
            <div class="card stat-card bg-gradient-success">
                <div class="card-body">
                    <div>
                        <h3><?= isset($total_kelas) ? $total_kelas : 0; ?></h3>
                        <h5>Total Kelas</h5>
                    </div>
                    <div class="icon">
                        <i class="fas fa-chalkboard"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Siswa -->
        <div class="col-md-4 mb-4">
            <div class="card stat-card bg-gradient-warning">
                <div class="card-body">
                    <div>
                        <h3><?= isset($total_siswa) ? $total_siswa : 0; ?></h3>
                        <h5>Total Siswa</h5>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
