<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Kunjungan Wisata</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      background: url('<?php echo base_url("assets/img/bg_taman.png"); ?>') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* Container utama */
    .welcome-container {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-radius: 20px;
      padding: 40px 50px;
      text-align: center;
      color: #28a745;
      max-width: 800px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      animation: fadeInUp 1s ease;
    }

    .welcome-container h1 {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 15px;
      line-height: 1.3;
    }

    .welcome-container img {
      max-width: 300px;
      margin: 15px 0;
    }

    .welcome-container p {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: 25px;
      color: #28a745;
    }

    /* Tombol */
    .btn-start {
      background: linear-gradient(135deg, #27ae60, #2ecc71);
      color: white;
      padding: 14px 40px;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 600;
      font-size: 1.1rem;
      transition: all 0.3s ease;
      display: inline-block;
      box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
    }

    .btn-start:hover {
      background: linear-gradient(135deg, #2ecc71, #27ae60);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(39, 174, 96, 0.6);
    }

    /* Animasi */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>
<body>
  <div class="welcome-container">
    <h1>Selamat Datang di<br>SISTEM KUNJUNGAN WISATA</h1>
    <img src="<?php echo base_url('assets/img/logo_budpar.png'); ?>" alt="Logo Disbudpar">
    <p>Isi data kunjungan Anda untuk membantu pengembangan destinasi wisata di Kota Tangerang.</p>
    <a href="<?php echo site_url('kunjungan'); ?>" class="btn-start">Mulai Mengisi Kuesioner</a>
  </div>
</body>
</html>
