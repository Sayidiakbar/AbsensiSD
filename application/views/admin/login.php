<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Admin | Kunjungan Wisatawan</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    /* ===== Body Style ===== */
    body {
      background: 
        linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
        url('<?php echo base_url("assets/img/bg_taman.png"); ?>') no-repeat center center fixed;
      background-size: cover;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
      color: #fff;
    }

    /* ===== Card Style ===== */
    .login-box {
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border-radius: 25px;
      padding: 45px 35px;
      box-shadow: 0 10px 35px rgba(0,0,0,0.35);
      width: 420px;
      text-align: center;
      animation: fadeInUp 0.9s ease forwards;
      transform: translateY(40px);
      opacity: 0;
    }

    .login-logo {
      width: 150px;
      margin-bottom: 10px;
      object-fit: contain;
    }

    h3.title {
      font-weight: 700;
      font-size: 1.5rem;
      margin-bottom: 5px;
      text-shadow: 0 2px 6px rgba(0,0,0,0.4);
      letter-spacing: 0.5px;
    }

    h5.subtitle {
      font-weight: 400;
      font-size: 0.95rem;
      color: #e8e8e8;
      margin-bottom: 25px;
    }

    .form-control {
      border-radius: 30px;
      padding: 12px 18px;
      border: none;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
      text-align: center;
      font-size: 0.95rem;
    }

    .form-control:focus {
      outline: none;
      box-shadow: 0 0 10px #28a745;
    }

    .btn-success {
      border-radius: 30px;
      padding: 12px 0;
      background: linear-gradient(90deg, #28a745, #56d77e);
      border: none;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }

    .btn-success:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 16px rgba(0,0,0,0.3);
    }

    .alert {
      border-radius: 20px;
      font-size: 0.9rem;
      margin-top: 10px;
    }

    @keyframes fadeInUp {
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .footer-text {
      font-size: 0.8rem;
      color: #ccc;
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <div class="login-box">
    <img src="<?php echo base_url('assets/img/logo_budpar.png'); ?>" alt="Logo Perusahaan" class="login-logo">

    <h3 class="title">Admin Login</h3>
    <h5 class="subtitle">Selamat Datang di Sistem Kunjungan Wisatawan</h5>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger">
        <?= $this->session->flashdata('error'); ?>
      </div>
    <?php endif; ?>

    <form action="<?php echo site_url('admin/do_login'); ?>" method="post">
      <div class="form-group">
        <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required>
      </div>
      <div class="form-group">
        <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
      </div>
      <button type="submit" class="btn btn-success btn-block">Masuk</button>
    </form>

    <div class="footer-text">
      © <?= date('Y'); ?> Dinas Kebudayaan dan Pariwisata Kota Tangerang
    </div>
  </div>

</body>
</html>
