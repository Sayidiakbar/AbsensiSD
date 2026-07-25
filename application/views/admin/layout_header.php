<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - Absensi SD' : 'Admin Panel - Absensi SD'; ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            background: #f8f9fa; 
            margin: 0; 
            padding: 0; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #2D3748;
        }
        
        .headbar {
            position: fixed; top: 0; left: 0; right: 0;
            height: 70px; 
            background: linear-gradient(135deg, #0061f2 0%, #00a3ff 100%); 
            color: #fff;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 30px; z-index: 1000;
            box-shadow: 0 4px 12px rgba(0, 97, 242, 0.15);
        }
        .headbar .brand { 
            font-weight: 700; 
            font-size: 22px; 
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
        }
        
        .sidebar {
            position: fixed; top: 70px; left: 0; bottom: 0;
            width: 260px; background: #1a202c; color: #fff; padding-top: 25px;
            box-shadow: 4px 0 15px rgba(0,0,0,.05);
            transition: all 0.3s;
        }
        .sidebar a { 
            display: flex; 
            align-items: center;
            color: #a0aec0; 
            padding: 14px 24px; 
            text-decoration: none; 
            font-size: 15px; 
            font-weight: 500;
            transition: all 0.2s ease-in-out;
            border-left: 4px solid transparent;
        }
        .sidebar a:hover { 
            background: rgba(255, 255, 255, 0.05); 
            color: #fff; 
            border-left-color: #00a3ff;
        }
        .sidebar a.active {
            background: rgba(0, 97, 242, 0.1);
            color: #00a3ff;
            border-left-color: #0061f2;
            font-weight: 600;
        }
        .sidebar a i { margin-right: 14px; font-size: 18px; width: 22px; text-align: center; }
        
        .content { 
            margin-top: 95px; 
            margin-left: 280px; 
            padding: 20px 40px 40px 20px; 
        }

        /* Responsive adjustments */
        .toggle-sidebar-btn {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 20px;
            margin-right: 15px;
            cursor: pointer;
            outline: none !important;
        }
        .toggle-sidebar-btn:hover {
            color: #e2e8f0;
        }
        
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 998;
            backdrop-filter: blur(2px);
            transition: opacity 0.3s ease;
        }

        @media (max-width: 768px) {
            .toggle-sidebar-btn {
                display: inline-block;
            }
            .sidebar {
                transform: translateX(-100%);
                z-index: 999;
                box-shadow: 4px 0 15px rgba(0,0,0,0.15);
                transition: transform 0.3s cubic-bezier(0.32, 0.72, 0, 1);
            }
            .sidebar.show-sidebar {
                transform: translateX(0);
            }
            .content {
                margin-left: 0 !important;
                padding: 15px !important;
            }
            .headbar {
                padding: 0 15px;
            }
            .headbar .brand {
                font-size: 18px;
            }
            .headbar div span {
                display: none; /* Hide greeting on mobile */
            }
            
            /* Auto responsive tables */
            table {
                display: block;
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }
    </style>
</head>
<body>

<!-- Headbar -->
<div class="headbar">
  <div class="brand">
    <button class="toggle-sidebar-btn" id="toggleSidebarBtn"><i class="fas fa-bars"></i></button>
    <i class="fas fa-school mr-2"></i> Absensi SD
  </div>
  <div>
    <span class="mr-3 font-weight-bold"><i class="fas fa-user-circle mr-1"></i> Halo, <?= $this->session->userdata('name') ?? 'Admin'; ?></span>
    <a href="<?= site_url('auth/logout'); ?>" class="btn btn-light btn-sm text-primary font-weight-bold shadow-sm" style="border-radius: 30px;"><i class="fas fa-sign-out-alt mr-1"></i> Logout</a>
  </div>
</div>

<!-- Backdrop Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<?php 
$segment = $this->uri->segment(2); 
?>

<!-- Sidebar -->
<div class="sidebar">
    <a href="<?= site_url('admin/dashboard'); ?>" class="<?= $segment == 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-home"></i> Dashboard</a>
    <a href="<?= site_url('admin/guru'); ?>" class="<?= in_array($segment, ['guru', 'add_guru', 'edit_guru']) ? 'active' : ''; ?>"><i class="fas fa-chalkboard-teacher"></i> Data Guru</a>
    <a href="<?= site_url('admin/mapel'); ?>" class="<?= in_array($segment, ['mapel', 'add_mapel', 'edit_mapel']) ? 'active' : ''; ?>"><i class="fas fa-book"></i> Data Mapel</a>
    <a href="<?= site_url('admin/kelas'); ?>" class="<?= in_array($segment, ['kelas', 'add_kelas', 'edit_kelas']) ? 'active' : ''; ?>"><i class="fas fa-chalkboard"></i> Data Kelas</a>
    <a href="<?= site_url('admin/siswa'); ?>" class="<?= in_array($segment, ['siswa', 'add_siswa', 'edit_siswa']) ? 'active' : ''; ?>"><i class="fas fa-user-graduate"></i> Data Siswa</a>
    <a href="<?= site_url('admin/log_scan'); ?>" class="<?= in_array($segment, ['log_scan', 'log_scan_detail']) ? 'active' : ''; ?>"><i class="fas fa-qrcode"></i> Log Scan</a>
    <a href="<?= site_url('admin/jadwal'); ?>" class="<?= in_array($segment, ['jadwal', 'add_jadwal', 'edit_jadwal']) ? 'active' : ''; ?>"><i class="fas fa-calendar-alt"></i> Data Jadwal</a>
    <a href="<?= site_url('admin/profil'); ?>" class="<?= $segment == 'profil' ? 'active' : ''; ?>"><i class="fas fa-user-cog"></i> Profil Admin</a>
</div>

<!-- Content -->
<div class="content">
