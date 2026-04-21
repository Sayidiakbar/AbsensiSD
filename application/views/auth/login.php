<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | Sistem Absensi Sekolah Dasar</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    /* ===== Body Style ===== */
    body {
      background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      font-family: 'Inter', sans-serif;
      color: #fff;
    }

    /* ===== Card Style ===== */
    .login-box {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 20px;
      padding: 50px 40px;
      box-shadow: 0 15px 35px rgba(0,0,0,0.2);
      width: 400px;
      text-align: center;
      animation: fadeInUp 0.8s ease forwards;
    }

    h3.title {
      font-weight: 700;
      font-size: 1.8rem;
      margin-bottom: 10px;
      letter-spacing: 0.5px;
    }

    h5.subtitle {
      font-weight: 400;
      font-size: 0.95rem;
      color: #d1e8ff;
      margin-bottom: 30px;
    }

    .form-control {
      border-radius: 12px;
      padding: 15px 20px;
      border: none;
      background: rgba(255, 255, 255, 0.9);
      box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
      font-size: 0.95rem;
      color: #333;
      margin-bottom: 20px;
    }

    .form-control:focus {
      outline: none;
      box-shadow: 0 0 0 3px rgba(100, 150, 255, 0.5);
      background: #fff;
    }

    .btn-primary {
      border-radius: 12px;
      padding: 12px 0;
      background: linear-gradient(90deg, #4facfe, #00f2fe);
      border: none;
      font-weight: 600;
      font-size: 1rem;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(0, 242, 254, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0, 242, 254, 0.4);
    }

    .alert {
      border-radius: 12px;
      font-size: 0.9rem;
      margin-top: 10px;
      margin-bottom: 20px;
      text-align: left;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .footer-text {
      font-size: 0.8rem;
      color: rgba(255, 255, 255, 0.6);
      margin-top: 30px;
    }
  </style>
</head>
<body>

  <div class="login-box">
    <h3 class="title">Sistem Absensi</h3>
    <h5 class="subtitle">Sekolah Dasar</h5>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger">
        <?= $this->session->flashdata('error'); ?>
      </div>
    <?php endif; ?>

    <form action="<?php echo site_url('auth/do_login'); ?>" method="post">
      <div class="form-group text-left">
        <input type="email" name="email" class="form-control" placeholder="Email Address" required>
      </div>
      <div class="form-group text-left">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    </form>

    <div class="footer-text">
      © <?= date('Y'); ?> Sistem Absensi SD
    </div>
  </div>

</body>
</html>
