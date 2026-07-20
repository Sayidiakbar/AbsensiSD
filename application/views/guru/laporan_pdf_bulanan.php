<!DOCTYPE html>
<html>
<head>
    <title>Laporan Absensi Bulanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
            color: #088d80;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #666;
        }
        .info-table {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 4px 0;
            font-size: 12px;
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
            padding: 5px 3px;
            text-align: center;
        }
        .report-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .student-name {
            text-align: left !important;
            padding-left: 5px !important;
            font-weight: bold;
        }
        .status-present {
            color: #28a745;
            font-weight: bold;
        }
        .status-izin {
            color: #007bff;
            font-weight: bold;
        }
        .status-alpha {
            color: #dc3545;
            font-weight: bold;
        }
        .status-none {
            color: #aaaaaa;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 12px;
        }
        .signature-space {
            margin-top: 50px;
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
        <h2>Laporan Kehadiran Absensi Bulanan</h2>
        <p>SDN KEREO 1</p>
    </div>

    <table class="info-table">
        <tr>
            <td class="info-label">Kelas</td>
            <td width="10">:</td>
            <td><?= htmlspecialchars($selected_jadwal->nama_kelas) ?></td>
            <td class="info-label">Bulan / Tahun</td>
            <td width="10">:</td>
            <td>
                <?php 
                $nama_bulan = [
                    '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', 
                    '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', 
                    '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                ];
                echo $nama_bulan[$bulan] . ' ' . $tahun;
                ?>
            </td>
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
                <th width="3%" rowspan="2">No</th>
                <th width="20%" rowspan="2">Nama Siswa</th>
                <th width="10%" rowspan="2">NIS</th>
                <th colspan="31">Tanggal Pertemuan</th>
                <th width="5%" rowspan="2">Total Hadir</th>
            </tr>
            <tr>
                <?php for ($d = 1; $d <= 31; $d++): ?>
                    <th style="font-size: 9px; padding: 2px 1px;"><?= $d; ?></th>
                <?php endfor; ?>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach ($siswa as $s): 
                $total_hadir = 0;
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td class="student-name"><?= htmlspecialchars($s->nama); ?></td>
                <td><?= htmlspecialchars($s->nis); ?></td>
                <?php 
                for ($d = 1; $d <= 31; $d++): 
                    $status = isset($absensi_map[$s->id][$d]) ? $absensi_map[$s->id][$d] : null;
                    if ($status === 'hadir' || $status === 'telat') {
                        $total_hadir++;
                    }
                ?>
                    <td>
                        <?php 
                        if ($status === 'hadir' || $status === 'telat') {
                            echo '<span class="status-present">v</span>';
                        } elseif ($status === 'izin' || $status === 'sakit') {
                            echo '<span class="status-izin">I</span>';
                        } elseif ($status === 'alpha') {
                            echo '<span class="status-alpha">x</span>';
                        } else {
                            echo '<span class="status-none">-</span>';
                        }
                        ?>
                    </td>
                <?php endfor; ?>
                <td style="font-weight: bold; background-color: #f9f9f9;"><?= $total_hadir; ?></td>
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
