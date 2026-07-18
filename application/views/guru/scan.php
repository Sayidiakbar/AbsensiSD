<div class="mb-4">
    <h2>Scan QR Code Siswa</h2>
    <p class="text-muted">Arahkan QR Code siswa ke kamera untuk menyimpan log scan dan otomatis mengisi kehadiran (jika ada jadwal kelas hari ini).</p>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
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
            </div>
        </div>
    </div>
</div>

<!-- Sertakan library html5-qrcode -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let isProcessing = false;

        function onScanSuccess(decodedText, decodedResult) {
            console.log("Scanned: " + decodedText);
            
            if (isProcessing) {
                return;
            }

            isProcessing = true;
            document.getElementById('scan-result').style.display = 'none';
            document.getElementById('loading').style.display = 'block';

            try {
                const formData = new FormData();
                formData.append('nis', decodedText);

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

        try {
            let html5QrcodeScanner = new Html5QrcodeScanner(
                "reader", { fps: 10, qrbox: {width: 250, height: 250} }, false);
            html5QrcodeScanner.render(onScanSuccess, onScanFailure);
        } catch (e) {
            Swal.fire({
                icon: 'error',
                title: 'Kamera Gagal Dimuat',
                text: e.message
            });
        }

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


