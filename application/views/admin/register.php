<!-- <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Register Admin</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body{
            background: url('<?php echo base_url("assets/img/bg_welcome.jpg"); ?>') center/cover no-repeat fixed;
            font-family: Poppins, sans-serif;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
        }
        .box{
            width:380px;
            background: rgba(255,255,255,0.95);
            padding:28px;
            border-radius:12px;
            box-shadow:0 8px 30px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
<div class="box">
    <h4 class="mb-3">Buat Akun Admin</h4>

    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>
    <?php if(validation_errors()): ?>
        <div class="alert alert-danger"><?= validation_errors() ?></div>
    <?php endif; ?>

    <form action="<?php echo site_url('admin/register_submit'); ?>" method="post">
        <div class="form-group">
            <label>Username</label>
            <input name="username" class="form-control" required value="<?php echo set_value('username') ?>">
        </div>
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input name="nama_lengkap" class="form-control" required value="<?php echo set_value('nama_lengkap') ?>">
        </div>
        <div class="form-group">
            <label>Password (min 6 karakter)</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirm" class="form-control" required>
        </div>

        <button class="btn btn-success btn-block">Daftar</button>
        <a href="<?php echo site_url('admin/login'); ?>" class="btn btn-link btn-block">Saya sudah punya akun — Login</a>
    </form>
</div>
</body>
</html> -->
