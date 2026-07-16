<style>
    /* Welcome Banner Card */
    .welcome-card {
        background: linear-gradient(135deg, #ffffff 0%, #f5f3ff 100%);
        border: 1px solid rgba(79, 70, 229, 0.15);
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        display: flex;
        justify-content: space-between;
        align-items: center;
        overflow: hidden;
        position: relative;
    }
    .welcome-card::after {
        content: '';
        position: absolute;
        right: -50px;
        top: -50px;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(79, 70, 229, 0.03);
        z-index: 1;
    }
    .welcome-text h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #1a202c;
    }
    .welcome-text p {
        color: #718096;
        margin: 0;
        font-size: 15px;
    }
    .clock-box {
        text-align: right;
        z-index: 2;
    }
    .clock-time {
        font-size: 32px;
        font-weight: 800;
        color: #4f46e5;
        letter-spacing: 1px;
        margin-bottom: 2px;
    }
    .clock-date {
        font-size: 14px;
        color: #718096;
        font-weight: 500;
    }

    /* Stat Cards */
    .stat-card { 
        border: none; 
        border-radius: 16px; 
        box-shadow: 0 4px 20px rgba(0,0,0,.03); 
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
        overflow: hidden;
        position: relative;
    }
    .stat-card:hover { 
        transform: translateY(-8px); 
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08); 
    }
    .stat-card .card-body { 
        padding: 28px; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        z-index: 2;
        position: relative;
    }
    .stat-card h3 { 
        font-size: 38px; 
        font-weight: 800; 
        margin: 0; 
        letter-spacing: -1px;
    }
    .stat-card h5 { 
        font-size: 14px; 
        text-transform: uppercase;
        font-weight: 700;
        margin-top: 4px;
        margin-bottom: 0; 
        opacity: 0.9; 
        letter-spacing: 0.5px;
    }
    .stat-card .icon-circle { 
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
    }
    
    /* Gradients */
    .bg-gradient-indigo { background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%); color: white; }
    .bg-gradient-emerald { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; }
    .bg-gradient-rose { background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%); color: white; }

    /* Double Column Cards */
    .dashboard-box {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        border: 1px solid rgba(0,0,0,0.04);
        padding: 24px;
        margin-bottom: 30px;
        height: 100%;
    }
    .dashboard-box-title {
        font-size: 18px;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Schedule List Table Styling */
    .schedule-table th {
        font-weight: 700;
        color: #4a5568;
        border-top: none;
        background: #f7fafc;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
    }
    .schedule-table td {
        vertical-align: middle;
        font-size: 14px;
        color: #4a5568;
    }
    
    /* Recent Log Scan Feed */
    .log-item {
        display: flex;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px dashed #edf2f7;
        transition: background 0.2s;
    }
    .log-item:last-child {
        border-bottom: none;
    }
    .log-avatar {
        width: 46px;
        height: 46px;
        background: #f0fdf4;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #10b981;
        margin-right: 15px;
        border: 2px solid #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .log-info {
        flex-grow: 1;
    }
    .log-info h6 {
        margin: 0 0 3px 0;
        font-weight: 600;
        color: #2d3748;
        font-size: 14px;
    }
    .log-info span {
        font-size: 12px;
        color: #a0aec0;
    }
    .log-badge {
        font-size: 11px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 30px;
        background: #ecfdf5;
        color: #059669;
        display: flex;
        align-items: center;
        margin-right: 10px;
    }
    .log-badge i { margin-right: 4px; }
    .log-time {
        font-size: 12px;
        color: #718096;
        font-weight: 600;
    }

    /* Quick Action Buttons */
    .quick-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    .quick-btn {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px 15px;
        text-align: center;
        color: #4a5568;
        text-decoration: none !important;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.2s ease-in-out;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .quick-btn i {
        font-size: 26px;
        margin-bottom: 10px;
        color: #4f46e5;
        transition: transform 0.3s;
    }
    .quick-btn:hover {
        background: #fff;
        border-color: #4f46e5;
        color: #4f46e5;
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.06);
        transform: translateY(-3px);
    }
    .quick-btn:hover i {
        transform: scale(1.15);
    }
</style>

<!-- Welcome Banner -->
<div class="welcome-card">
    <div class="welcome-text">
        <h1>Selamat Datang, <?= $this->session->userdata('name'); ?>! 👋</h1>
        <p>Aplikasi Presensi Siswa Berbasis QR Code - Panel Guru.</p>
    </div>
    <div class="clock-box">
        <div class="clock-time" id="realtime-clock">00:00:00</div>
        <div class="clock-date" id="realtime-date">Hari, 00 Bulan 0000</div>
    </div>
</div>

<!-- Stats Section -->
<div class="row mb-5">
    <!-- Card Total Absensi -->
    <div class="col-md-4 col-sm-6 mb-4">
        <div class="card stat-card bg-gradient-indigo">
            <div class="card-body">
                <div>
                    <h3><?= isset($statistik['total_absensi']) ? $statistik['total_absensi'] : 0; ?></h3>
                    <h5>Total Absensi Hari Ini</h5>
                </div>
                <div class="icon-circle">
                    <i class="fas fa-edit"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Siswa Hadir -->
    <div class="col-md-4 col-sm-6 mb-4">
        <div class="card stat-card bg-gradient-emerald">
            <div class="card-body">
                <div>
                    <h3><?= isset($statistik['total_hadir']) ? $statistik['total_hadir'] : 0; ?></h3>
                    <h5>Siswa Hadir Hari Ini</h5>
                </div>
                <div class="icon-circle">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Siswa Absen -->
    <div class="col-md-4 col-sm-6 mb-4">
        <div class="card stat-card bg-gradient-rose">
            <div class="card-body">
                <div>
                    <h3><?= isset($statistik['total_absen']) ? $statistik['total_absen'] : 0; ?></h3>
                    <h5>Siswa Absen / Izin</h5>
                </div>
                <div class="icon-circle">
                    <i class="fas fa-times-circle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Double Column Layout -->
<div class="row">
    <!-- Today's Schedule (7 cols) -->
    <div class="col-md-7 mb-4">
        <div class="dashboard-box">
            <div class="dashboard-box-title">
                <span><i class="fas fa-calendar-day text-primary mr-2"></i> Jadwal Mengajar Hari Ini</span>
                <span class="badge badge-indigo text-white font-weight-bold" style="background-color: #4f46e5; border-radius: 30px; padding: 6px 12px;">Hari Ini</span>
            </div>
            
            <div class="table-responsive">
                <table class="table schedule-table table-hover">
                    <thead>
                        <tr>
                            <th>Jam</th>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($jadwal_hari_ini)): ?>
                            <?php foreach($jadwal_hari_ini as $j): ?>
                                <tr>
                                    <td class="font-weight-bold text-primary">
                                        <i class="far fa-clock mr-1"></i> 
                                        <?= date('H:i', strtotime($j->jam_mulai)); ?> - <?= date('H:i', strtotime($j->jam_selesai)); ?>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark"><?= $j->nama_mapel; ?></div>
                                        <small class="text-muted"><?= $j->kode_mapel; ?></small>
                                    </td>
                                    <td>
                                        <span class="badge badge-light text-dark font-weight-bold border" style="font-size: 13px; padding: 5px 10px;">
                                            <i class="fas fa-chalkboard mr-1 text-secondary"></i> <?= $j->nama_kelas; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= site_url('guru/input_absensi/'.$j->id); ?>" class="btn btn-sm btn-primary shadow-sm" style="border-radius: 30px; font-weight: bold; background-color: #4f46e5; border-color: #4f46e5;">
                                            <i class="fas fa-user-check mr-1"></i> Absen
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="fas fa-calendar-times fa-3x mb-3 text-light"></i>
                                    <p class="font-weight-bold mb-0">Tidak ada jadwal mengajar hari ini.</p>
                                    <small class="text-xs">Jadwal Anda mengajar hari ini akan muncul di sini.</small>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Quick Access & Recent Scans (5 cols) -->
    <div class="col-md-5">
        <!-- Quick Access -->
        <div class="dashboard-box mb-4">
            <div class="dashboard-box-title">
                <span><i class="fas fa-bolt text-warning mr-2"></i> Akses Cepat</span>
            </div>
            
            <div class="quick-grid">
                <a href="<?= site_url('guru/absensi'); ?>" class="quick-btn">
                    <i class="fas fa-edit text-primary"></i>
                    <span>Input Manual</span>
                </a>
                <a href="<?= site_url('guru/scan'); ?>" class="quick-btn">
                    <i class="fas fa-qrcode text-success"></i>
                    <span>Scan QR Code</span>
                </a>
                <a href="<?= site_url('guru/laporan'); ?>" class="quick-btn">
                    <i class="fas fa-chart-bar text-warning"></i>
                    <span>Laporan Absensi</span>
                </a>
                <a href="<?= site_url('guru/profil'); ?>" class="quick-btn">
                    <i class="fas fa-user-cog text-danger"></i>
                    <span>Pengaturan Profil</span>
                </a>
            </div>
        </div>

        <!-- Recent Scan Logs -->
        <div class="dashboard-box">
            <div class="dashboard-box-title">
                <span><i class="fas fa-history text-success mr-2"></i> Scan Terbaru Siswa</span>
                <a href="<?= site_url('guru/laporan'); ?>" class="btn btn-sm btn-outline-primary" style="border-radius: 30px; font-size: 11px; font-weight: 700; color: #4f46e5; border-color: #4f46e5;">Detail</a>
            </div>
            
            <div class="log-feed">
                <?php if(!empty($recent_scans)): ?>
                    <?php foreach($recent_scans as $rs): ?>
                        <div class="log-item">
                            <div class="log-avatar">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div class="log-info">
                                <h6><?= $rs->nama; ?></h6>
                                <span>NIS: <?= $rs->nis; ?> &bull; Kelas: <?= $rs->nama_kelas; ?></span>
                            </div>
                            <div class="log-badge">
                                <i class="fas fa-check-circle mr-1"></i> Hadir
                            </div>
                            <div class="log-time">
                                <?= date('H:i', strtotime($rs->waktu_scan)); ?> WIB
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-history fa-2x mb-2 text-light"></i>
                        <p class="font-weight-bold mb-0">Belum ada scan masuk hari ini.</p>
                        <small class="text-xs">Siswa yang men-scan QR code akan muncul di sini.</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    // Realtime digital clock script
    function updateClock() {
        const now = new Date();
        
        // Time format
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('realtime-clock').textContent = `${hours}:${minutes}:${seconds}`;

        // Date format (Indonesian)
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        
        const dayName = days[now.getDay()];
        const dayNum = now.getDate();
        const monthName = months[now.getMonth()];
        const year = now.getFullYear();
        
        document.getElementById('realtime-date').textContent = `${dayName}, ${dayNum} ${monthName} ${year}`;
    }

    setInterval(updateClock, 1000);
    updateClock(); // Initial run
</script>
