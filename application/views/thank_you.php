<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Terima Kasih</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background: url('<?php echo base_url("assets/img/bg_taman.png"); ?>') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "Poppins", sans-serif;
        }
        .thankyou-box {
            background: rgba(255, 255, 255, 0.92);
            padding: 60px 50px;
            border-radius: 25px;
            text-align: center;
            box-shadow: 0 15px 45px rgba(0,0,0,0.35);
            max-width: 650px;
            animation: fadeIn 1s ease-in-out;
        }
        .thankyou-box .icon {
            font-size: 80px;
            color: #28a745;
            margin-bottom: 20px;
            animation: pop 0.6s ease;
        }
        .thankyou-box h1 {
            font-weight: 700;
            color: #28a745;
            margin-bottom: 15px;
            font-size: 2.2rem;
        }
        .thankyou-box p {
            font-size: 18px;
            color: #444;
            margin-bottom: 35px;
        }
        .btn-back {
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            padding: 14px 35px;
            border-radius: 50px;
            color: #fff;
            font-size: 17px;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
        }
        .btn-back:hover {
            background: linear-gradient(135deg, #20c997, #28a745);
            transform: scale(1.08);
            color: #fff;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pop {
            0% { transform: scale(0.5); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
    <script src="https://kit.fontawesome.com/6d5c5f2f9f.js" crossorigin="anonymous"></script>
</head>
<body>

<div class="thankyou-box">
    <div class="icon">
        <i class="fas fa-check-circle"></i>
    </div>
    <h1>Terima Kasih!</h1>
    <p>Data kunjungan Anda berhasil disimpan.<br>
       Partisipasi Anda sangat berarti untuk pengembangan destinasi wisata.</p>
    <a href="<?php echo site_url('kunjungan'); ?>" class="btn-back">Kembali ke Form</a>
</div>

</body>
</html>
