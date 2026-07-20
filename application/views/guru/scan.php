<div class="mb-4">
    <h2>Scan QR Code Siswa</h2>
    <p class="text-muted">Pilih jadwal mengajar aktif Anda terlebih dahulu, lalu arahkan QR Code siswa ke kamera untuk melakukan scan.</p>
</div>

<!-- Select Jadwal Mengajar -->
<div class="card shadow-sm border-0 mb-4" style="border-radius: 12px; border-left: 5px solid #088d80;">
    <div class="card-body p-4">
        <h5 class="font-weight-bold text-dark mb-3"><i class="fas fa-calendar-alt text-primary mr-2"></i> Pilih Jadwal Mengajar</h5>
        <div class="form-group mb-0">
            <select id="select-jadwal" class="form-control font-weight-bold" style="border-radius: 8px; height: 46px; font-size: 15px; color: #2d3748;">
                <option value="">-- Pilih Mata Pelajaran & Kelas --</option>
                <?php foreach ($jadwal_list as $j): 
                    $hari_indonesia = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
                    $hari_ini = $hari_indonesia[date('N')];
                    $jam_sekarang = date('H:i:s');
                    $is_active = ($j->hari === $hari_ini && $jam_sekarang >= $j->jam_mulai && $jam_sekarang <= $j->jam_selesai);
                ?>
                    <option value="<?= $j->id ?>" <?= $is_active ? 'data-active="true" style="font-weight: bold; color: #155724; background-color: #d4edda;"' : 'data-active="false"' ?>>
                        Kelas <?= $j->nama_kelas ?> - <?= htmlspecialchars($j->nama_mapel) ?> (<?= $j->hari ?>, <?= substr($j->jam_mulai, 0, 5) ?>-<?= substr($j->jam_selesai, 0, 5) ?>) <?= $is_active ? ' [AKTIF SEKARANG]' : '' ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-4" style="border-radius: 12px;">
            <div class="card-body text-center">
                <div id="reader" style="width: 100%; max-width: 500px; margin: 0 auto;"></div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Hasil Scan</h5>
            </div>
            <div class="card-body">
                <div id="scan-result" class="alert alert-info text-center py-4">
                    <i class="fas fa-qrcode fa-3x mb-3 text-muted"></i>
                    <p class="mb-0">Belum ada data scan. Arahkan QR Code siswa ke kamera.</p>
                </div>
                
                <div id="loading" class="text-center" style="display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mt-2 font-weight-bold">Memproses scan...</p>
                </div>

                <div id="scan-success-details" style="display: none;">
                    <div class="text-center mb-3">
                        <span class="badge badge-success px-3 py-2 font-weight-bold" style="border-radius: 20px; font-size: 14px;">
                            <i class="fas fa-check-circle mr-1"></i> Scan Berhasil
                        </span>
                    </div>
                    <table class="table table-borderless font-weight-bold" style="font-size: 15px; color: #2d3748;">
                        <tr>
                            <td width="35%" class="text-muted"><i class="fas fa-user-graduate mr-2 text-info"></i> Nama</td>
                            <td width="5%">:</td>
                            <td id="res-nama" class="text-dark">Nama Siswa</td>
                        </tr>
                        <tr>
                            <td class="text-muted"><i class="fas fa-id-card mr-2 text-info"></i> NIS</td>
                            <td>:</td>
                            <td id="res-nis" class="text-dark">12345678</td>
                        </tr>
                        <tr>
                            <td class="text-muted"><i class="fas fa-school mr-2 text-info"></i> Kelas</td>
                            <td>:</td>
                            <td id="res-kelas" class="text-dark">Kelas I-A</td>
                        </tr>
                        <tr>
                            <td class="text-muted"><i class="fas fa-calendar-day mr-2 text-info"></i> Tanggal</td>
                            <td>:</td>
                            <td id="res-tanggal" class="text-dark">2026-07-10</td>
                        </tr>
                        <tr>
                            <td class="text-muted"><i class="fas fa-clock mr-2 text-info"></i> Jam Masuk</td>
                            <td>:</td>
                            <td id="res-jam" class="text-dark">07:05</td>
                        </tr>
                    </table>
                </div>

                <hr class="my-4">
                <h5 class="font-weight-bold mb-3"><i class="fas fa-history text-secondary mr-2"></i> Log Scan Hari Ini</h5>
                <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                    <table class="table table-bordered table-striped" style="font-size: 14px;">
                        <thead class="bg-light">
                            <tr>
                                <th width="20%">Waktu</th>
                                <th width="40%">Nama</th>
                                <th width="20%">NIS</th>
                                <th width="20%">Kelas</th>
                            </tr>
                        </thead>
                        <tbody id="today-scans-list">
                            <?php foreach ($today_scans as $scan): ?>
                            <tr>
                                <td class="font-weight-bold text-info"><?= date('H:i', strtotime($scan->waktu_scan)) ?></td>
                                <td class="font-weight-bold text-dark"><?= htmlspecialchars($scan->nama) ?></td>
                                <td><?= htmlspecialchars($scan->nis) ?></td>
                                <td><?= htmlspecialchars($scan->nama_kelas) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <?php if (empty($today_scans)): ?>
                            <tr id="no-scans-placeholder">
                                <td colspan="4" class="text-center text-muted py-3">Belum ada siswa yang melakukan scan hari ini.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sertakan library html5-qrcode -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let isProcessing = false;
        let html5QrcodeScanner = null;
        const selectJadwal = document.getElementById('select-jadwal');
        const readerDiv = document.getElementById('reader');

        function onScanSuccess(decodedText, decodedResult) {
            console.log("Scanned: " + decodedText);
            
            const selectedJadwalId = selectJadwal.value;
            if (!selectedJadwalId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Jadwal belum dipilih',
                    text: 'Silakan pilih jadwal mengajar terlebih dahulu.'
                });
                return;
            }
            
            if (isProcessing) {
                return;
            }

            isProcessing = true;
            document.getElementById('scan-result').style.display = 'none';
            document.getElementById('loading').style.display = 'block';

            try {
                const formData = new FormData();
                formData.append('nis', decodedText);
                formData.append('id_jadwal', selectedJadwalId);

                fetch('<?= site_url("guru/proses_scan") ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(function(response) {
                    return response.text().then(function(text) {
                        try {
                            let data = JSON.parse(text);
                            return { ok: response.ok, data: data, text: text };
                        } catch (e) {
                            throw new Error("Invalid JSON dari server: " + text.substring(0, 150));
                        }
                    });
                })
                .then(function(result) {
                    document.getElementById('loading').style.display = 'none';
                    
                    if (result.data && result.data.status === 'success') {
                        // Populate details
                        document.getElementById('res-nama').innerText = result.data.siswa_nama;
                        document.getElementById('res-nis').innerText = result.data.siswa_nis;
                        document.getElementById('res-kelas').innerText = result.data.kelas || '-';
                        document.getElementById('res-tanggal').innerText = result.data.tanggal;
                        document.getElementById('res-jam').innerText = result.data.jam_masuk;

                        // Display scan details card
                        document.getElementById('scan-result').style.display = 'none';
                        document.getElementById('scan-success-details').style.display = 'block';

                        // Prepend to Today's scan list
                        const list = document.getElementById('today-scans-list');
                        const placeholder = document.getElementById('no-scans-placeholder');
                        if (placeholder) {
                            placeholder.remove();
                        }
                        
                        const newRow = `
                            <tr>
                                <td class="font-weight-bold text-info">${result.data.jam_masuk}</td>
                                <td class="font-weight-bold text-dark">${result.data.siswa_nama}</td>
                                <td>${result.data.siswa_nis}</td>
                                <td>${result.data.kelas || '-'}</td>
                            </tr>
                        `;
                        list.insertAdjacentHTML('afterbegin', newRow);

                        Swal.fire({
                            icon: 'success',
                            title: 'Scan Berhasil!',
                            text: result.data.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(function() {
                            isProcessing = false;
                        });
                    } else {
                        let errMsg = (result.data ? result.data.message : "Error tidak diketahui.");
                        if (errMsg.includes("SILANG (X)")) {
                            const msgClean = errMsg.replace("SILANG (X) ", "");
                            Swal.fire({
                                icon: 'error',
                                title: 'Akses Ditolak',
                                text: msgClean,
                                confirmButtonColor: '#dc3545'
                            }).then(function() {
                                isProcessing = false;
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Scan Gagal',
                                text: errMsg,
                                confirmButtonColor: '#dc3545'
                            }).then(function() {
                                isProcessing = false;
                            });
                        }
                    }
                })
                .catch(function(error) {
                    document.getElementById('loading').style.display = 'none';
                    Swal.fire({
                        icon: 'error',
                        title: 'Kesalahan Sistem',
                        text: 'Kesalahan jaringan / server: ' + error.message,
                        confirmButtonColor: '#dc3545'
                    }).then(function() {
                        isProcessing = false;
                    });
                });
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Internal',
                    text: err.message
                });
                isProcessing = false;
            }
        }

        function onScanFailure(error) {
            // handle scan failure quietly
        }

        function startScanner() {
            if (!html5QrcodeScanner) {
                readerDiv.innerHTML = "";
                html5QrcodeScanner = new Html5QrcodeScanner(
                    "reader", { fps: 10, qrbox: {width: 250, height: 250} }, false);
                html5QrcodeScanner.render(onScanSuccess, onScanFailure);
            }
        }

        function stopScanner() {
            if (html5QrcodeScanner) {
                html5QrcodeScanner.clear().then(_ => {
                    html5QrcodeScanner = null;
                    showPlaceholder();
                }).catch(err => {
                    console.error("Gagal clear scanner:", err);
                });
            }
        }

        function showPlaceholder() {
            readerDiv.innerHTML = `
                <div class="text-center py-5 text-muted" style="border: 2px dashed #cbd5e0; border-radius: 12px; background: #fafafa; margin: 20px 0;">
                    <i class="fas fa-camera fa-3x mb-3 text-secondary"></i>
                    <p class="mb-0 font-weight-bold px-3">Silakan pilih jadwal mengajar di atas untuk mengaktifkan kamera scanner.</p>
                </div>
            `;
        }

        // Show placeholder initially
        showPlaceholder();

        // Listen for dropdown selection changes
        selectJadwal.addEventListener('change', function() {
            if (this.value) {
                startScanner();
            } else {
                stopScanner();
            }
        });

        // Expose reset function to global just in case
        window.resetScannerState = function() {
            isProcessing = false;
            document.getElementById('scan-result').style.display = 'block';
            document.getElementById('scan-success-details').style.display = 'none';
            document.getElementById('loading').style.display = 'none';
            Swal.fire({
                icon: 'info',
                title: 'Reset',
                text: 'State scanner berhasil di-reset.',
                timer: 1500,
                showConfirmButton: false
            });
        };
    });
</script>

<div class="text-center mt-3">
    <button class="btn btn-sm btn-outline-secondary" onclick="window.resetScannerState()">🔄 Reset Scanner</button>
</div>


