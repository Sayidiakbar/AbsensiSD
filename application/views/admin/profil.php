<?php $this->load->view('admin/layout_header', ['title' => 'Profil Admin']); ?>

<style>
    /* Glass container style */
    .glass-box {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        border: 1px solid rgba(0,0,0,0.04);
        padding: 30px;
        margin-bottom: 30px;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }

    .card-header {
        border-top-left-radius: 12px !important;
        border-top-right-radius: 12px !important;
        font-weight: 600;
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
    }

    .btn-eye {
        border: 1px solid #ced4da;
        border-left: none;
        background: #f8f9fa;
        color: #495057;
    }
</style>

<div class="glass-box">
    <h3 class="mb-4"><i class="fas fa-user-cog text-success mr-2"></i> Profil Admin</h3>

    <div class="row">
      <!-- Update Profil -->
      <div class="col-md-6">
        <div class="card mb-4">
          <div class="card-header text-white">👤 Edit Profil</div>
          <div class="card-body">
            <form method="post" action="<?= site_url('admin/update_profil') ?>">
              
              <div class="form-group">
                <label class="font-weight-bold">ID Admin</label>
                <input type="text" name="id_admin" value="<?= $admin->id ?>" class="form-control" readonly>
              </div>

              <div class="form-group">
                <label class="font-weight-bold">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="<?= $admin->name ?>" class="form-control" required>
              </div>

              <div class="form-group">
                <label class="font-weight-bold">Email / Username</label>
                <input type="text" name="username" value="<?= $admin->email ?>" class="form-control" required>
              </div>

              <div class="form-group">
                <label class="font-weight-bold">Password (Kosongkan jika tidak ingin diubah)</label>
                <div class="input-group">
                  <input id="passwordInput" type="password" name="password" class="form-control" placeholder="••••••••" aria-label="Password">
                  <div class="input-group-append">
                    <button class="btn btn-eye" type="button" id="togglePassword" aria-label="Tampilkan password">
                      <span id="eyeIcon"><i class="fas fa-eye"></i></span>
                    </button>
                  </div>
                </div>
                <small class="form-text text-muted">Isi hanya jika ingin mengganti password baru.</small>
              </div>
              <button type="submit" class="btn btn-success btn-block mt-4 shadow-sm font-weight-bold" style="border-radius: 30px;"><i class="fas fa-save mr-1"></i> Simpan Perubahan</button>
            </form>
          </div>
        </div>
      </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pwdInput = document.getElementById('passwordInput');
        const toggleBtn = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        let visible = false;

        toggleBtn.addEventListener('click', function() {
            visible = !visible;
            if (visible) {
                pwdInput.type = 'text';
                toggleBtn.setAttribute('aria-label', 'Sembunyikan password');
                eyeIcon.innerHTML = '<i class="fas fa-eye-slash"></i>';
            } else {
                pwdInput.type = 'password';
                toggleBtn.setAttribute('aria-label', 'Tampilkan password');
                eyeIcon.innerHTML = '<i class="fas fa-eye"></i>';
            }
        });
    });
</script>

<?php $this->load->view('admin/layout_footer'); ?>
