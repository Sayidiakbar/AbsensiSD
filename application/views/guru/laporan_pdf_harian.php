<!DOCTYPE html>
<html>
<head>
    <title>Laporan Absensi Harian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333333;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #088d80;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 20px;
            color: #088d80;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 13px;
            color: #666;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 5px 0;
            font-size: 13px;
        }
        .info-label {
            font-weight: bold;
            color: #555;
            width: 120px;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .report-table th, .report-table td {
            border: 1px solid #cccccc;
            padding: 8px 10px;
            text-align: left;
        }
        .report-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: bold;
            text-align: center;
            font-size: 11px;
        }
        .badge-hadir {
            background-color: #d4edda;
            color: #155724;
        }
        .badge-telat {
            background-color: #fff3cd;
            color: #856404;
        }
        .badge-izin {
            background-color: #cce5ff;
            color: #004085;
        }
        .badge-alpha {
            background-color: #f8d7da;
            color: #721c24;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 13px;
        }
        .signature-space {
            margin-top: 60px;
            display: inline-block;
            border-top: 1px solid #333333;
            width: 200px;
            text-align: center;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Kehadiran Absensi Harian</h2>
        <p>SDN KEREO 1</p>
    </div>

    <table class="info-table">
        <tr>
            <td class="info-label">Kelas</td>
            <td width="10">:</td>
            <td><?= htmlspecialchars($selected_jadwal->nama_kelas) ?></td>
            <td class="info-label">Tanggal</td>
            <td width="10">:</td>
            <td><?= date('d-m-Y', strtotime($tanggal)) ?></td>
        </tr>
        <tr>
            <td class="info-label">Mata Pelajaran</td>
            <td>:</td>
            <td><?= htmlspecialchars($selected_jadwal->nama_mapel ? $selected_jadwal->nama_mapel : '-') ?> (<?= htmlspecialchars($selected_jadwal->kode_mapel ? $selected_jadwal->kode_mapel : '-') ?>)</td>
            <td class="info-label">Guru Pengajar</td>
            <td>:</td>
            <td><?= htmlspecialchars($this->session->userdata('name')) ?></td>
        </tr>
    </table>

    <table class="report-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="35%">Nama Siswa</th>
                <th width="20%">NIS</th>
                <th width="20%">Jam Masuk</th>
                <th width="20%">Status Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach ($siswa as $s): 
                $absen = isset($absensi_hari_ini[$s->id]) ? $absensi_hari_ini[$s->id] : null;
                $status = $absen ? $absen->status : 'alpha';
                $jam = ($absen && $absen->jam_masuk) ? substr($absen->jam_masuk, 0, 5) : '-';
            ?>
            <tr>
                <td style="text-align: center;"><?= $no++; ?></td>
                <td><strong><?= htmlspecialchars($s->nama); ?></strong></td>
                <td style="text-align: center;"><?= htmlspecialchars($s->nis); ?></td>
                <td style="text-align: center;"><?= htmlspecialchars($jam); ?></td>
                <td style="text-align: center;">
                    <?php if ($status === 'hadir'): ?>
                        <span class="status-badge badge-hadir">Hadir</span>
                    <?php elseif ($status === 'telat'): ?>
                        <span class="status-badge badge-telat">Telat</span>
                    <?php elseif ($status === 'izin' || $status === 'sakit'): ?>
                        <span class="status-badge badge-izin">Izin</span>
                    <?php else: ?>
                        <span class="status-badge badge-alpha">Alpha</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Tangerang, <?= date('d F Y') ?></p>
        <p style="margin-top: 10px;">Guru Pengajar</p>
        <div class="signature-space">
            <?= htmlspecialchars($this->session->userdata('name')) ?>
        </div>
    </div>

</body>
</html>
