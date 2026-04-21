<!DOCTYPE html>
<html>
<head>
    <title>Data Kunjungan Kelompok</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #28a745; color: #fff; }
    </style>
</head>
<body>
    <h2>Data Kunjungan Kelompok</h2>
    <table>
        <thead>
            <tr>
                <th>Nama Kelompok</th>
                <th>Jumlah Peserta</th>
                <th>Destinasi</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($kelompok as $k): ?>
            <tr>
                <td><?= $k->nama_kelompok ?></td>
                <td><?= $k->jumlah_peserta ?></td>
                <td><?= $k->nama_destinasi ?></td>
                <td><?= $k->created_at ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
