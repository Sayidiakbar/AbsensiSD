<!DOCTYPE html>
<html>
<head>
    <title>Data Kunjungan Individu</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #28a745; color: #fff; }
    </style>
</head>
<body>
    <h2>Data Kunjungan Individu</h2>
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>No. Telepon</th>
                <th>Destinasi</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($individu as $i): ?>
            <tr>
                <td><?= $i->nama ?></td>
                <td><?= $i->no_telp ?></td>
                <td><?= $i->nama_destinasi ?></td>
                <td><?= $i->created_at ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
