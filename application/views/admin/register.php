<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Admin | SDN KEREO 1</title>
  <!-- Bootstrap 4 -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <style>
    /* ===== Base Settings ===== */
    :root {
      --primary-teal: #088d80;
      --primary-orange: #f27b21;
      --hover-orange: #d96918;
      --dark-blue: #1a365d;
      --text-gray: #4a5568;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      min-height: 100vh;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      background-color: #f7fafc;
    }

    /* ===== Navigation Header ===== */
    .navbar-school {
      background: #ffffff;
      height: 80px;
      padding: 0 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
      z-index: 10;
    }

    .brand-section {
      display: flex;
      align-items: center;
      text-decoration: none;
    }

    .brand-logo {
      height: 50px;
      margin-right: 15px;
      object-fit: contain;
    }

    .brand-name {
      font-family: 'Fredoka', sans-serif;
      font-weight: 700;
      font-size: 24px;
      color: var(--dark-blue);
      letter-spacing: 0.5px;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 25px;
    }

    .nav-link-item {
      font-weight: 600;
      font-size: 16px;
      color: var(--text-gray);
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .nav-link-item:hover, .nav-link-item.active {
      color: var(--primary-teal);
      text-decoration: none;
    }

    /* ===== Main Visual Area ===== */
    .main-wrapper {
      flex: 1;
      position: relative;
      background: url('<?php echo base_url("assets/img/bg_school.png"); ?>') no-repeat center center;
      background-size: cover;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
    }

    .title-banner {
      text-align: center;
      margin-bottom: 20px;
      z-index: 2;
    }

    .title-banner h1 {
      font-family: 'Fredoka', sans-serif;
      font-weight: 700;
      font-size: 2.4rem;
      color: var(--dark-blue);
      text-transform: uppercase;
      margin: 0;
      text-shadow: 2px 2px 0px #ffffff, -2px -2px 0px #ffffff, 2px -2px 0px #ffffff, -2px 2px 0px #ffffff;
      letter-spacing: 1px;
    }

    .title-banner p {
      font-weight: 700;
      font-size: 1.8rem;
      color: var(--primary-orange);
      margin: 5px 0 0 0;
      text-shadow: 2px 2px 0px #ffffff, -2px -2px 0px #ffffff, 2px -2px 0px #ffffff, -2px 2px 0px #ffffff;
    }

    /* ===== Form Card ===== */
    .register-card {
      width: 420px;
      background: #ffffff;
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
      overflow: hidden;
      z-index: 2;
      border: none;
      animation: fadeInUp 0.6s ease-out;
    }

    .card-header-orange {
      background-color: var(--primary-orange);
      padding: 16px 20px;
      color: #ffffff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 16px;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      position: relative;
    }

    .card-header-orange i {
      font-size: 18px;
    }

    /* Cute dot patterns on header */
    .header-dots {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      display: flex;
      gap: 3px;
    }
    .header-dots span {
      width: 4px;
      height: 4px;
      background: rgba(255, 255, 255, 0.7);
      border-radius: 50%;
    }

    .card-body-content {
      padding: 25px 30px;
    }

    .card-body-content h3 {
      font-weight: 700;
      font-size: 18px;
      color: #333333;
      text-align: center;
      margin-bottom: 20px;
      letter-spacing: 0.5px;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      font-weight: 600;
      font-size: 13px;
      color: #4a5568;
      margin-bottom: 6px;
    }

    .form-control-custom {
      border-radius: 8px;
      padding: 10px 14px;
      border: 1px solid #cbd5e0;
      font-size: 14px;
      height: 42px;
      transition: all 0.2s ease;
    }

    .form-control-custom:focus {
      outline: none;
      border-color: var(--primary-orange);
      box-shadow: 0 0 0 3px rgba(242, 123, 33, 0.2);
    }

    .btn-submit {
      background-color: var(--primary-orange);
      color: #ffffff;
      border-radius: 8px;
      padding: 12px;
      font-weight: 700;
      font-size: 15px;
      border: none;
      width: 100%;
      transition: background-color 0.2s ease, transform 0.1s ease;
      box-shadow: 0 4px 10px rgba(242, 123, 33, 0.25);
    }

    .btn-submit:hover {
      background-color: var(--hover-orange);
      color: #ffffff;
      transform: translateY(-1px);
    }

    .btn-submit:active {
      transform: translateY(1px);
    }

    .helper-links {
      margin-top: 15px;
      text-align: center;
      font-size: 13px;
    }

    .helper-link {
      color: var(--primary-teal);
      font-weight: 600;
      text-decoration: none;
    }

    .helper-link:hover {
      color: #055e55;
      text-decoration: underline;
    }

    /* ===== Footer Area ===== */
    .footer-bar {
      background-color: var(--primary-teal);
      color: #ffffff;
      padding: 15px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      z-index: 10;
      font-size: 14px;
    }

    .footer-address {
      display: flex;
      align-items: center;
      gap: 8px;
      margin: 0;
      font-weight: 500;
    }

    .footer-address i {
      font-size: 15px;
    }

    .footer-copyright {
      margin: 0;
      font-weight: 500;
    }

    /* ===== Animations ===== */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .navbar-school {
        padding: 0 20px;
        height: 70px;
      }
      .brand-name {
        font-size: 20px;
      }
      .nav-links {
        display: none; /* Hide dummy nav on mobile for simplicity */
      }
      .title-banner h1 {
        font-size: 1.8rem;
      }
      .title-banner p {
        font-size: 1.4rem;
      }
      .register-card {
        width: 100%;
        max-width: 350px;
      }
      .footer-bar {
        flex-direction: column;
        text-align: center;
        gap: 10px;
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <!-- Top Navigation Header -->
  <header class="navbar-school">
    <a href="#" class="brand-section">
      <img src="https://upload.wikimedia.org/wikipedia/commons/9/9c/Logo_Kemendikbud.svg" alt="Logo Kemdikbud" class="brand-logo">
      <span class="brand-name">SDN KEREO 1</span>
    </a>
    <nav class="nav-links">
      <a href="#" class="nav-link-item">Home</a>
      <a href="#" class="nav-link-item">Tentang</a>
      <a href="#" class="nav-link-item active">Pendaftaran</a>
      <a href="#" class="nav-link-item">Kontak</a>
      <a href="#" class="nav-link-item">Bantuan</a>
    </nav>
  </header>

  <!-- Main School Background Banner & Form Section -->
  <main class="main-wrapper">
    <div class="title-banner">
      <h1>Panel Admin</h1>
      <p>SDN KEREO 1</p>
    </div>

    <!-- Register Card -->
    <div class="register-card">
      <div class="card-header-orange">
        <i class="fas fa-user-plus mr-2"></i>
        <span>Pendaftaran Admin Baru</span>
        <div class="header-dots">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </div>
      
      <div class="card-body-content">
        <h3>BUAT AKUN BARU (REGISTER)</h3>

        <!-- Session & Validation Error Handler via SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <?php if($this->session->flashdata('error')): ?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: '<?= htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES); ?>',
                    confirmButtonColor: '#f27b21'
                });
            </script>
        <?php endif; ?>
        <?php if(validation_errors()): ?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Validasi!',
                    html: '<?= str_replace(array("\r", "\n"), '', validation_errors()); ?>',
                    confirmButtonColor: '#f27b21'
                });
            </script>
        <?php endif; ?>

        <form action="<?php echo site_url('admin/register_submit'); ?>" method="post">
          <div class="form-group text-left">
            <label for="username-input">Username</label>
            <input type="text" name="username" id="username-input" class="form-control form-control-custom" required value="<?php echo set_value('username') ?>" placeholder="Pilih Username">
          </div>

          <div class="form-group text-left">
            <label for="nama-input">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" id="nama-input" class="form-control form-control-custom" required value="<?php echo set_value('nama_lengkap') ?>" placeholder="Nama Lengkap Anda">
          </div>
          
          <div class="form-group text-left">
            <label for="password-input">Password (min 6 karakter)</label>
            <input type="password" name="password" id="password-input" class="form-control form-control-custom" required placeholder="••••••••">
          </div>

          <div class="form-group text-left">
            <label for="confirm-input">Konfirmasi Password</label>
            <input type="password" name="password_confirm" id="confirm-input" class="form-control form-control-custom" required placeholder="••••••••">
          </div>

          <button type="submit" class="btn btn-submit mt-2">DAFTAR SEKARANG</button>
        </form>

        <div class="helper-links">
          <a href="<?php echo site_url('admin/login'); ?>" class="helper-link">Saya sudah punya akun — Login</a>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer Area without Social Media Icons -->
  <footer class="footer-bar">
    <div class="footer-address">
      <i class="fas fa-map-marker-alt"></i>
      <span>Jl. KH. Muchtar No. 1, Kereo, Larangan, Tangerang | Telp: (021) 123456 | support@sdnkereo1.sch.id</span>
    </div>
    <p class="footer-copyright">
      &copy; 2026 SDN Kereo 1. All rights reserved.
    </p>
  </footer>

</body>
</html>
