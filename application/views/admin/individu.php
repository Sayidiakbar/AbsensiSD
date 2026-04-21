<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data Kunjungan Individu</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
        body { background: #f8f9fa; margin:0; padding:0; }
        .headbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 60px;
            background: #28a745;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0,0,0,.2);
        }
        .headbar .brand { font-weight: bold; font-size: 20px; }
        .sidebar {
            position: fixed;
            top: 60px; left: 0; bottom: 0;
            width: 220px;
            background: #343a40;
            color: #fff;
            padding-top: 20px;
        }
        .sidebar a {
            display: block;
            color: #ddd;
            padding: 10px 20px;
            text-decoration: none;
        }
        .sidebar a:hover { background: #28a745; color: #fff; }
        .content {
            margin-top: 80px;
            margin-left: 240px;
            padding: 20px;
        }
  </style>
</head>
<body>

<!-- Headbar -->
<div class="headbar">
  <div class="brand">Admin Panel - Data Individu</div>
  <div>
    <span class="mr-3">Halo, <?= $this->session->userdata('admin_name'); ?></span>
    <a href="<?= site_url('admin/logout'); ?>" class="btn btn-danger btn-sm">Logout</a>
  </div>
</div>

<!-- Sidebar -->
<div class="sidebar">
    <a href="<?= site_url('admin'); ?>">🏠 Dashboard</a>
    <a href="<?= site_url('admin/individu'); ?>">👤 Data Individu</a>
    <a href="<?= site_url('admin/kelompok'); ?>">👥 Data Kelompok</a>
    <a href="<?= site_url('admin/destinasi'); ?>">📍 Destinasi</a>
    <a href="<?= site_url('admin/profil'); ?>">⚙️ Profil</a>
</div>

<!-- Content -->
<div class="content">
  <h3>Data Kunjungan Individu</h3>

  <div class="d-flex align-items-center mb-3">
    <input type="text" id="searchDestinasiIndividu" class="form-control mr-2" placeholder="Cari berdasarkan nama destinasi..." style="max-width:300px;">
    <button id="downloadExcelIndividu" class="btn btn-success btn-sm">⬇️ Download Excel</button>
  </div>


  <!-- Filter -->
  <form method="get" class="form-inline mb-3">
    <select name="bulan" class="form-control mr-2">
      <option value="">Pilih Bulan</option>
      <?php for($m=1;$m<=12;$m++): ?>
      <option value="<?= $m ?>" <?= (isset($_GET['bulan']) && $_GET['bulan']==$m)?'selected':'' ?>>
        <?= date('F', mktime(0,0,0,$m,1)) ?>
      </option>
      <?php endfor; ?>
    </select>
    <select name="tahun" class="form-control mr-2">
      <option value="">Pilih Tahun</option>
      <?php for($y=2023;$y<=date('Y');$y++): ?>
      <option value="<?= $y ?>" <?= (isset($_GET['tahun']) && $_GET['tahun']==$y)?'selected':'' ?>>
        <?= $y ?>
      </option>
      <?php endfor; ?>
    </select>
    <button type="submit" class="btn btn-success mr-2">Terapkan</button>
    <a href="<?= site_url('admin/individu'); ?>" class="btn btn-secondary">Reset</a>
  </form>

  <div class="mb-3">
      <a href="<?= site_url('admin/add_individu'); ?>" class="btn btn-primary btn-sm">➕ Tambah</a>
      <a href="<?= site_url('admin/export_individu'); ?>" class="btn btn-success btn-sm">⬇️ Excel</a>
  </div>

  <?php if (empty($individu)): ?>
    <div class="alert alert-warning">Tidak ada data kunjungan untuk periode ini.</div>
  <?php else: ?>

  <table class="table table-bordered table-striped" id="individuTable">

    
    <thead class="thead-dark">
      <tr>
        <th>Nama</th>
        <th>No. Telepon</th>
        <th>Destinasi</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($individu as $i): ?>
      <tr>
        <td><?= $i->nama ?></td>
        <td><?= $i->no_telp ?></td>
        <td><?= $i->nama_destinasi ?></td>
        <td><?= $i->created_at ?></td>
        <td>
          <a href="<?= site_url('admin/delete_individu/'.$i->id_kunjungan) ?>" 
             class="btn btn-sm btn-danger"
             onclick="return confirm('Hapus data ini?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<!-- SheetJS untuk generate Excel -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
// 🔍 Pencarian langsung berdasarkan destinasi
document.getElementById('searchDestinasiIndividu').addEventListener('keyup', function() {
  let filter = this.value.toLowerCase();
  let rows = document.querySelectorAll('#individuTable tbody tr');
  rows.forEach(row => {
    let destinasi = row.cells[2].textContent.toLowerCase();
    row.style.display = destinasi.includes(filter) ? '' : 'none';
  });
});

// ⬇️ Download Excel hanya data yang tampil
document.getElementById("downloadExcelIndividu").addEventListener("click", function() {
  let rows = document.querySelectorAll("#individuTable tbody tr");
  let data = [["Nama", "No Telepon", "Destinasi", "Tanggal"]]; // header

  rows.forEach(row => {
    if (row.style.display !== "none") {
      let cols = row.querySelectorAll("td");
      let rowData = Array.from(cols).slice(0, 4).map(td => td.innerText.trim());
      data.push(rowData);
    }
  });

  if (data.length <= 1) {
    alert("⚠️ Tidak ada data yang cocok dengan pencarian!");
    return;
  }

  let filterValue = document.getElementById('searchDestinasiIndividu').value.trim() || "semua";
  let namaFile = "Data_Individu_" + filterValue.replace(/\s+/g, "_") + ".xlsx";

  let wb = XLSX.utils.book_new();
  let ws = XLSX.utils.aoa_to_sheet(data);
  XLSX.utils.book_append_sheet(wb, ws, "Data Individu");
  XLSX.writeFile(wb, namaFile);
});
</script>


</body>
</html>
