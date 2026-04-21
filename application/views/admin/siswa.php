<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa - Absensi SD</title>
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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Data Siswa</h2>
        <a href="<?= site_url('admin/add_siswa'); ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Siswa</a>
    </div>

    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas</th>
                        <th>QR Code</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; foreach($siswa as $s): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $s->nis; ?></td>
                        <td><?= $s->nama; ?></td>
                        <td><?= $s->nama_kelas; ?></td>
                        <td>
                            <?php if($s->qr_code && file_exists(FCPATH.'assets/qrcode_siswa/'.$s->qr_code)): ?>
                                <img src="<?= base_url('assets/qrcode_siswa/'.$s->qr_code); ?>" alt="QR Code" width="80">
                                <br>
                                <a href="<?= base_url('assets/qrcode_siswa/'.$s->qr_code); ?>" download="<?= $s->nis; ?>.png" class="btn btn-sm btn-outline-info mt-1"><i class="fas fa-download"></i> Unduh</a>
                            <?php else: ?>
                                <span class="badge badge-secondary">Tidak ada QR</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= site_url('admin/edit_siswa/'.$s->id); ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                            <a href="<?= site_url('admin/delete_siswa/'.$s->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus siswa ini? QR code juga akan terhapus.');"><i class="fas fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($siswa)): ?>
                    <tr><td colspan="6" class="text-center">Belum ada data siswa.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
