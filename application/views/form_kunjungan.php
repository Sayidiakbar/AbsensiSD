<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Kunjungan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background: url('<?php echo base_url("assets/img/bg_taman.png"); ?>') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .form-container {
            max-width: 800px;   /* 👉 Gedein form */
            width: 100%;
            margin: 40px auto;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 25px;   /* Lebih melengkung */
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            padding: 40px 50px;
            backdrop-filter: blur(8px);
        }
        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .form-header h4 {
            font-weight: bold;
            color: #28a745;
        }
        .btn-success {
            width: 100%;
            padding: 12px;
            font-size: 18px;
            border-radius: 10px;
            transition: 0.3s;
        }
        .btn-success:hover {
            transform: scale(1.03);
            background-color: #218838;
        }
    </style>

    <style>
    /* Biar Select2 sama tinggi kayak .form-control */
    .select2-container .select2-selection--single {
        height: calc(2.5rem + 2px) !important;  /* samain sama form-control */
        padding: 0.375rem 0.75rem;
        font-size: 1rem;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
    }

    /* Biar teks di dalamnya center */
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 2.5rem !important; 
    }

    /* Biar icon panah dropdown tetap rapih */
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100% !important;
        right: 10px;
    }
    </style>

</head>
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- jQuery (wajib) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<body>

<div class="form-container">
    <div class="form-header">
        <h4>Form Kunjungan Wisata</h4>
    </div>

    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            <?= $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <form action="<?php echo site_url('kunjungan/simpan'); ?>" method="post">
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control form-control-lg" required>
        </div>

        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="telepon" class="form-control form-control-lg" required>
        </div>

        <div class="form-group">
            <label>Jenis Kunjungan</label>
            <select name="jenis" id="jenis" class="form-control form-control-lg" required>
                <option value="">-- Pilih --</option>
                <option value="individu">Individu</option>
                <option value="kelompok">Kelompok</option>
            </select>
        </div>

        <div id="kelompok-fields" style="display:none;">
            <!-- <div class="form-group">
                <label>Nama Penanggung Jawab</label>
                <input type="text" name="nama" class="form-control form-control-lg" required>
            </div> -->

            <div class="form-group">
                <label>Nama Instansi / Kelompok</label>
                <input type="text" name="nama_kelompok" class="form-control form-control-lg">
            </div>
            <div class="form-group">
                <label>Jumlah Peserta</label>
                <input type="number" name="jumlah_peserta" class="form-control form-control-lg" min="1">
            </div>
        </div>

         <div class="form-group">
            <label>Destinasi</label>
            <select name="destinasi" class="form-control form-control-lg select2" required>
                <option value="">-- Pilih Destinasi --</option>
                <?php foreach ($destinasi as $d): ?>
                    <option value="<?php echo $d->id_destinasi; ?>" 
                        <?php echo (isset($selected_destinasi) && $selected_destinasi == $d->id_destinasi) ? 'selected' : ''; ?>>
                        <?php echo $d->nama_destinasi; ?>
                    </option>
                <?php endforeach; ?>
            </select>

        </div>



        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>

<script>
    $(document).ready(function(){
        $('#jenis').on('change', function(){
            if($(this).val() == 'kelompok'){
                $('#kelompok-fields').slideDown();
            } else {
                $('#kelompok-fields').slideUp();
            }
        });
    });
</script>

<script>
  $(document).ready(function() {
      $('.select2').select2({
          placeholder: "-- Pilih Destinasi --",
          allowClear: true
      });
  });
</script>


</body>
</html>
