<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Guru Panel - Absensi Sekolah</title>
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

        /* Locked Card Styling */
        .card-locked {
            border: 2px dashed #a0aec0 !important;
            background: #edf2f7 !important;
            opacity: 0.8;
        }
        .card-locked .card-title {
            color: #718096 !important;
        }
        .card-active {
            border-top: 5px solid #4f46e5 !important;
            box-shadow: 0 8px 16px rgba(79, 70, 229, 0.08) !important;
            transition: all 0.3s ease;
        }
        .card-active:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(79, 70, 229, 0.16) !important;
        }

        .headbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 70px;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.15);
        }
        .headbar .brand {
            font-weight: 700;
            font-size: 22px;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
        }
        .sidebar {
            position: fixed;
            top: 70px; left: 0; bottom: 0;
            width: 260px;
            background: #ffffff;
            color: #333;
            padding-top: 25px;
            box-shadow: 4px 0 15px rgba(0,0,0,.03);
            transition: all 0.3s;
        }
        .sidebar a {
            display: flex;
            align-items: center;
            color: #4a5568;
            padding: 14px 24px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            border-left: 4px solid transparent;
            transition: all 0.2s ease-in-out;
        }
        .sidebar a:hover {
            background: #f7fafc;
            color: #4f46e5;
            border-left-color: #4f46e5;
        }
        .sidebar a.active {
            background: #eef2ff;
            color: #4f46e5;
            border-left-color: #4f46e5;
            font-weight: 600;
        }
        .sidebar a i {
            margin-right: 14px;
            font-size: 18px;
            width: 22px;
            text-align: center;
        }
        .content {
            margin-top: 70px;
            margin-left: 260px;
            padding: 40px 30px;
            transition: all 0.3s;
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

<?php 
$segment = $this->uri->segment(2); 
?>

<!-- Headbar -->
<div class="headbar">
  <div class="brand">
    <button class="toggle-sidebar-btn" id="toggleSidebarBtn"><i class="fas fa-bars"></i></button>
    <i class="fas fa-school mr-2"></i> Absensi SD
  </div>
  <div>
    <span class="mr-3 font-weight-bold"><i class="fas fa-user-circle mr-1"></i> Halo, <?= $this->session->userdata('name'); ?></span>
    <a href="<?= site_url('auth/logout'); ?>" class="btn btn-light btn-sm text-primary font-weight-bold shadow-sm" style="border-radius: 30px;"><i class="fas fa-sign-out-alt mr-1"></i> Logout</a>
  </div>
</div>

<!-- Backdrop Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<div class="sidebar">
    <a href="<?= site_url('guru/dashboard'); ?>" class="<?= $segment == 'dashboard' ? 'active' : ''; ?>"><i class="fas fa-home"></i> Dashboard</a>
    <a href="<?= site_url('guru/absensi'); ?>" class="<?= $segment == 'absensi' ? 'active' : ''; ?>"><i class="fas fa-edit"></i> Input Absensi</a>
    <a href="<?= site_url('guru/scan'); ?>" class="<?= $segment == 'scan' ? 'active' : ''; ?>"><i class="fas fa-qrcode"></i> Scan QR Code</a>
    <a href="<?= site_url('guru/laporan'); ?>" class="<?= $segment == 'laporan' ? 'active' : ''; ?>"><i class="fas fa-chart-bar"></i> Laporan Absensi</a>
    <a href="<?= site_url('guru/profil'); ?>" class="<?= $segment == 'profil' ? 'active' : ''; ?>"><i class="fas fa-user-cog"></i> Profil Saya</a>
</div>

<!-- Content -->
<div class="content">
  <?php $this->load->view($content); ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
<?php if($this->session->flashdata('success')): ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= htmlspecialchars($this->session->flashdata('success'), ENT_QUOTES); ?>',
        timer: 2000,
        showConfirmButton: false
    });
<?php endif; ?>
<?php if($this->session->flashdata('error')): ?>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '<?= htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES); ?>',
        confirmButtonColor: '#4f46e5'
    });
<?php endif; ?>

    // Sidebar toggle for mobile
    const toggleBtn = document.getElementById('toggleSidebarBtn');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (toggleBtn && sidebar && overlay) {
        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('show-sidebar');
            if (sidebar.classList.contains('show-sidebar')) {
                overlay.style.display = 'block';
            } else {
                overlay.style.display = 'none';
            }
        });

        overlay.addEventListener('click', function() {
            sidebar.classList.remove('show-sidebar');
            overlay.style.display = 'none';
        });

        // Close sidebar on link click
        sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                sidebar.classList.remove('show-sidebar');
                overlay.style.display = 'none';
            });
        });
    }
</script>
</body>
</html>
