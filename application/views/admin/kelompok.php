<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Data Kunjungan Kelompok</title>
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
  <div class="brand">Admin Panel - Data Kelompok</div>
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
  <h3>Data Kunjungan Kelompok</h3>

  <div class="d-flex align-items-center mb-3">
    <input type="text" id="searchDestinasiKelompok" class="form-control mr-2" placeholder="Cari berdasarkan nama destinasi..." style="max-width:300px;">
    <button id="downloadExcelKelompok" class="btn btn-success btn-sm">⬇️ Download Excel</button>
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
    <a href="<?= site_url('admin/kelompok'); ?>" class="btn btn-secondary">Reset</a>
  </form>

  <div class="mb-3">
      <a href="<?= site_url('admin/add_kelompok'); ?>" class="btn btn-primary btn-sm">➕ Tambah</a>
      <a href="<?= site_url('admin/export_kelompok'); ?>" class="btn btn-success btn-sm">⬇️ Excel</a>
  </div>

  <?php if (empty($kelompok)): ?>
    <div class="alert alert-warning">Tidak ada data kunjungan untuk periode ini.</div>
  <?php else: ?>


  <table class="table table-bordered table-striped" id="kelompokTable">
    <thead class="thead-dark">
      <tr>
        <th>Nama Penanggung Jawab</th>
        <th>Nama Kelompok</th>
        <th>Jumlah Peserta</th>
        <th>Destinasi</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($kelompok as $k): ?>
      <tr>
        <td><?= $k->nama; ?></td>
        <td><?= $k->nama_kelompok ?></td>
        <td><?= $k->jumlah_peserta ?></td>
        <td><?= $k->nama_destinasi ?? '-' ?></td>
        <td><?= $k->created_at ?? '-' ?></td>
        <td>
          <a href="<?= site_url('admin/delete_kelompok/'.$k->id_kelompok) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin mau hapus data ini?')">Hapus</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<!-- SheetJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
// 🔍 Cari berdasarkan destinasi
document.getElementById('searchDestinasiKelompok').addEventListener('keyup', function() {
  let filter = this.value.toLowerCase();
  let rows = document.querySelectorAll('#kelompokTable tbody tr');
  rows.forEach(row => {
    let destinasi = row.cells[3].textContent.toLowerCase(); // kolom destinasi
    row.style.display = destinasi.includes(filter) ? '' : 'none';
  });
});

// ⬇️ Download Excel sesuai hasil pencarian
document.getElementById("downloadExcelKelompok").addEventListener("click", function() {
  let rows = document.querySelectorAll("#kelompokTable tbody tr");
  let data = [["Nama Penanggung Jawab", "Nama Kelompok", "Jumlah Peserta", "Destinasi", "Tanggal"]];

  rows.forEach(row => {
    if (row.style.display !== "none") {
      let cols = row.querySelectorAll("td");
      let rowData = Array.from(cols).slice(0, 5).map(td => td.innerText.trim());
      data.push(rowData);
    }
  });

  if (data.length <= 1) {
    alert("⚠️ Tidak ada data yang cocok dengan pencarian!");
    return;
  }

  let filterValue = document.getElementById('searchDestinasiKelompok').value.trim() || "semua";
  let namaFile = "Data_Kelompok_" + filterValue.replace(/\s+/g, "_") + ".xlsx";

  let wb = XLSX.utils.book_new();
  let ws = XLSX.utils.aoa_to_sheet(data);
  XLSX.utils.book_append_sheet(wb, ws, "Data Kelompok");
  XLSX.writeFile(wb, namaFile);
});
</script>



</body>
</html>
