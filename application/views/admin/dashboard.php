<?php $this->load->view('admin/layout_header', ['title' => 'Dashboard']); ?>

<style>
    /* Welcome Banner Card */
    .welcome-card {
        background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
        border: 1px solid rgba(0, 97, 242, 0.15);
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
        background: rgba(0, 97, 242, 0.03);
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
        color: #0061f2;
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
    .bg-gradient-blue { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); color: white; }
    .bg-gradient-green { background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); color: white; }
    .bg-gradient-orange { background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); color: white; }
    .bg-gradient-pink { background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%); color: white; }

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
        background: #edf2f7;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #4a5568;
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
        background: #e6fffa;
        color: #319795;
        display: flex;
        align-items: center;
    }
    .log-badge i { margin-right: 4px; }
    .log-time {
        text-align: right;
        font-size: 12px;
        color: #718096;
        margin-left: 15px;
    }

    /* Quick Action Cards Grid */
    .quick-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }
    .quick-btn {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px 15px;
        text-align: center;
        text-decoration: none !important;
        color: #4a5568;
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
        color: #0061f2;
        transition: transform 0.3s;
    }
    .quick-btn:hover {
        background: #fff;
        border-color: #0061f2;
        color: #0061f2;
        box-shadow: 0 6px 16px rgba(0, 97, 242, 0.06);
        transform: translateY(-3px);
    }
    .quick-btn:hover i {
        transform: scale(1.15);
    }
</style>

<!-- Welcome Banner -->
<div class="welcome-card">
    <div class="welcome-text">
        <h1>Selamat Datang, <?= $this->session->userdata('name') ?? 'Admin'; ?>! 👋</h1>
        <p>Sistem Manajemen Presensi Siswa Berbasis QR Code SD Negeri.</p>
    </div>
    <div class="clock-box">
        <div class="clock-time" id="realtime-clock">00:00:00</div>
        <div class="clock-date" id="realtime-date">Hari, 00 Bulan 0000</div>
    </div>
</div>

<!-- Stats Section -->
<div class="row mb-5">
    <!-- Card Guru -->
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card stat-card bg-gradient-blue">
            <div class="card-body">
                <div>
                    <h3><?= isset($total_guru) ? $total_guru : 0; ?></h3>
                    <h5>Total Guru</h5>
                </div>
                <div class="icon-circle">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Kelas -->
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card stat-card bg-gradient-green">
            <div class="card-body">
                <div>
                    <h3><?= isset($total_kelas) ? $total_kelas : 0; ?></h3>
                    <h5>Total Kelas</h5>
                </div>
                <div class="icon-circle">
                    <i class="fas fa-chalkboard"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Siswa -->
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card stat-card bg-gradient-orange">
            <div class="card-body">
                <div>
                    <h3><?= isset($total_siswa) ? $total_siswa : 0; ?></h3>
                    <h5>Total Siswa</h5>
                </div>
                <div class="icon-circle">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Scan Today -->
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="card stat-card bg-gradient-pink">
            <div class="card-body">
                <div>
                    <h3><?= isset($total_scans_today) ? $total_scans_today : 0; ?></h3>
                    <h5>Scan Hari Ini</h5>
                </div>
                <div class="icon-circle">
                    <i class="fas fa-qrcode"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Double Column layout -->
<div class="row">
    <!-- Recent Activities (7 cols) -->
    <div class="col-md-7 mb-4">
        <div class="dashboard-box">
            <div class="dashboard-box-title">
                <span><i class="fas fa-clock text-primary mr-2"></i> Aktivitas Presensi Terbaru</span>
                <a href="<?= site_url('admin/log_scan'); ?>" class="btn btn-sm btn-outline-primary shadow-sm" style="border-radius: 30px; font-size: 12px; font-weight: bold;">Lihat Semua</a>
            </div>
            
            <div class="log-feed">
                <?php if(!empty($recent_scans)): ?>
                    <?php foreach($recent_scans as $rs): ?>
                        <div class="log-item">
                            <div class="log-avatar">
                                <i class="fas fa-user-graduate text-primary"></i>
                            </div>
                            <div class="log-info">
                                <h6><?= $rs->nama; ?></h6>
                                <span>NIS: <?= $rs->nis; ?> &bull; Kelas: <?= $rs->nama_kelas; ?></span>
                            </div>
                            <div class="log-badge">
                                <i class="fas fa-check-circle"></i> Berhasil
                            </div>
                            <div class="log-time">
                                <?= date('H:i', strtotime($rs->waktu_scan)); ?> WIB
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-history fa-3x mb-3 text-light"></i>
                        <p class="font-weight-bold mb-0">Belum ada aktivitas presensi scan hari ini.</p>
                        <span class="text-xs">Siswa yang melakukan pemindaian presensi akan langsung muncul di sini secara langsung.</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Quick Access links (5 cols) -->
    <div class="col-md-5 mb-4">
        <div class="dashboard-box">
            <div class="dashboard-box-title">
                <span><i class="fas fa-bolt text-warning mr-2"></i> Akses Cepat</span>
            </div>
            
            <div class="quick-grid">
                <a href="<?= site_url('admin/add_siswa'); ?>" class="quick-btn">
                    <i class="fas fa-user-plus text-primary"></i>
                    <span>Tambah Siswa</span>
                </a>
                <a href="<?= site_url('admin/add_guru'); ?>" class="quick-btn">
                    <i class="fas fa-user-tie text-success"></i>
                    <span>Tambah Guru</span>
                </a>
                <a href="<?= site_url('admin/add_jadwal'); ?>" class="quick-btn">
                    <i class="fas fa-calendar-plus text-warning"></i>
                    <span>Set Jadwal</span>
                </a>
                <a href="<?= site_url('admin/log_scan'); ?>" class="quick-btn">
                    <i class="fas fa-search text-danger"></i>
                    <span>Lihat Log Scan</span>
                </a>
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

<?php $this->load->view('admin/layout_footer'); ?>
