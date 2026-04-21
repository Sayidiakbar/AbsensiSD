<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil Admin</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <style>
    body {
        background: url('<?= base_url("assets/img/bg_welcome.jpg"); ?>') center/cover no-repeat fixed;
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
        min-height: 100vh;
    }

    /* Headbar */
    .headbar {
        position: fixed;
        top: 0; left: 0; right: 0;
        height: 60px;
        background: rgba(40, 167, 69, 0.9);
        backdrop-filter: blur(5px);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
        z-index: 1000;
        box-shadow: 0 2px 5px rgba(0,0,0,.2);
    }
    .headbar .brand {
        font-weight: 600;
        font-size: 20px;
        letter-spacing: 0.5px;
    }

    /* Sidebar */
    .sidebar {
        position: fixed;
        top: 60px; left: 0; bottom: 0;
        width: 220px;
        background: rgba(52, 58, 64, 0.9);
        backdrop-filter: blur(5px);
        color: #fff;
        padding-top: 20px;
        box-shadow: 2px 0 10px rgba(0,0,0,0.2);
    }
    .sidebar a {
        display: block;
        color: #ddd;
        padding: 12px 20px;
        text-decoration: none;
        transition: 0.3s;
    }
    .sidebar a:hover {
        background: #28a745;
        color: #fff;
        padding-left: 25px;
    }

    /* Main content */
    .content {
        margin-top: 100px;
        margin-left: 260px;
        padding: 30px;
    }

    /* Glass container */
    .glass-box {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        padding: 30px;
        backdrop-filter: blur(10px);
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .card-header {
        border-top-left-radius: 12px !important;
        border-top-right-radius: 12px !important;
        font-weight: 500;
    }

    .btn {
        border-radius: 8px;
    }

    h3 {
        font-weight: 600;
        margin-bottom: 25px;
    }

    .alert {
        border-radius: 8px;
    }
  </style>
</head>
<body>

<!-- Headbar -->
<div class="headbar">
  <div class="brand">🌿 Admin Panel - Profil</div>
  <div>
    <span class="mr-3">👋 Halo, <?= $this->session->userdata('admin_name'); ?></span>
    <a href="<?= site_url('admin/logout'); ?>" class="btn btn-danger btn-sm">Logout</a>
  </div>
</div>

<!-- Sidebar -->
<div class="sidebar">
    <a href="<?= site_url('admin'); ?>">🏠 Dashboard</a>
    <a href="<?= site_url('admin/individu'); ?>">👤 Data Individu</a>
    <a href="<?= site_url('admin/kelompok'); ?>">👥 Data Kelompok</a>
    <a href="<?= site_url('admin/destinasi'); ?>">📍 Destinasi</a>
    <a href="<?= site_url('admin/profil'); ?>" style="background:#28a745;">⚙️ Profil</a>
</div>

<!-- Content -->
<div class="content">
  <div class="glass-box">
    <h3>⚙️ Profil Admin</h3>

    <?php if($this->session->flashdata('success')): ?>
      <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
    <?php elseif($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>

    <div class="row">
      <!-- Update Profil -->
      <div class="col-md-6">
        <div class="card mb-4">
          <div class="card-header bg-success text-white">👤 Edit Profil</div>
          <div class="card-body">
            <form method="post" action="<?= site_url('admin/update_profil') ?>">
              
              <div class="form-group">
                <label>ID Admin</label>
                <input type="text" name="id_admin" value="<?= $admin->id_admin ?>" class="form-control" readonly>
              </div>

              <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="<?= $admin->nama_lengkap ?>" class="form-control" required>
              </div>

              <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="<?= $admin->username ?>" class="form-control" required>
              </div>

              <div class="form-group">
                <label>Password (Kosongkan jika tidak ingin diubah)</label>
                <div class="input-group">
                  <input id="passwordInput" type="password" name="password" class="form-control" placeholder="••••••••" aria-label="Password">
                  <div class="input-group-append">
                    <button class="btn btn-light btn-eye" type="button" id="togglePassword" aria-label="Tampilkan password">
                      <!-- eye icon (closed by default) -->
                      <svg id="iconEye" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <!-- eye (open) -->
                        <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8z"/>
                        <path d="M8 5.5A2.5 2.5 0 1 1 5.5 8 2.5 2.5 0 0 1 8 5.5z" fill="#fff"/>
                      </svg>
                    </button>
                  </div>
                </div>
                <small class="form-text text-muted">Isi hanya jika ingin mengganti password.</small>
              </div>
              <button type="submit" class="btn btn-success btn-block mt-3">💾 Simpan Perubahan</button>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<script>
  (function(){
    const pwdInput = document.getElementById('passwordInput');
    const toggleBtn = document.getElementById('togglePassword');
    const icon = document.getElementById('iconEye');

    // two svg paths for open/closed states
    const eyeOpen = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8z"/><path d="M8 5.5A2.5 2.5 0 1 1 5.5 8 2.5 2.5 0 0 1 8 5.5z" fill="#fff"/></svg>';
    const eyeClosed = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M13.359 11.238C11.459 12.646 9.3 13.5 8 13.5c-5 0-8-5.5-8-5.5a15.81 15.81 0 0 1 2.3-2.694L1.146 2.854l.708-.708 12 12-.708.708-1.787-1.102zM11.646 9.12l-1.38-1.38A2.5 2.5 0 0 0 8 6.5c-.477 0-.92.14-1.303.373L5.354 5.224A3.5 3.5 0 0 1 8 5.5c1.3 0 2.459.854 3.359 2.262z"/><path d="M3.176 2.943A15.9 15.9 0 0 1 8 2.5c5 0 8 5.5 8 5.5a15.774 15.774 0 0 1-2.122 2.48l-1.594-1.594A13.447 13.447 0 0 0 16 8s-3-5.5-8-5.5a13.6 13.6 0 0 0-4.824.443L3.176 2.943z"/></svg>';

    let visible = false;

    toggleBtn.addEventListener('click', function(){
      visible = !visible;
      if(visible){
        pwdInput.type = 'text';
        toggleBtn.setAttribute('aria-label', 'Sembunyikan password');
        icon.innerHTML = eyeClosed; // show closed-eye icon (indicate currently visible)
      } else {
        pwdInput.type = 'password';
        toggleBtn.setAttribute('aria-label', 'Tampilkan password');
        icon.innerHTML = eyeOpen; // show open-eye icon (indicate currently hidden)
      }
    });

    // initialize icon state
    icon.innerHTML = eyeOpen;
  })();
</script>
</body>
</html>

</body>
</html>
