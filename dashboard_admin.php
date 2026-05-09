<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_form.php");
    exit;
}

$totalSiswa = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users WHERE role='siswa'"));
$totalProduk = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products"));
$disetujui = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products WHERE status='disetujui'"));
$pending = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM products WHERE status='pending'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard Admin - Etalasesemka</title>

  <!-- Bootstrap & AOS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background: #ffffff;
      color: #333;
      margin: 0;
      padding: 0;
    }

    .sidebar {
      width: 250px;
      height: 100vh;
      background-color: #064469;
      color: white;
      padding: 30px 20px;
      position: fixed;
      top: 0;
      left: -250px;
      transition: left 0.3s ease;
      z-index: 1000;
    }

    .sidebar.active {
      left: 0;
    }

    .sidebar h2 {
      font-size: 24px;
      font-weight: 600;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      color: white;
      text-decoration: none;
      margin-bottom: 18px;
      padding: 10px 15px;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .sidebar a:hover {
      background-color: rgb(22, 85, 185);
    }

    .hamburger {
      font-size: 28px;
      cursor: pointer;
      position: fixed;
      top: 20px;
      left: 20px;
      z-index: 1100;
      color: #064469;
      background: white;
      border: none;
      border-radius: 5px;
      padding: 5px 10px;
      box-shadow: 0 0 5px rgba(0,0,0,0.2);
    }

    .main-content {
      margin-left: 0;
      padding: 30px;
      transition: margin-left 0.3s ease;
    }

    .main-content.shifted {
      margin-left: 250px;
    }

    .card {
      background: #064469;
      border-radius: 16px;
      padding: 24px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
      transition: 0.3s ease;
      color: white;
    }

    .card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
    }

    .card h3 {
      font-weight: 600;
      color: #fff;
    }

    .card h5 {
      font-size: 16px;
      color: #fff;
    }

    @media (max-width: 768px) {
      .main-content.shifted {
        margin-left: 0;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <br>
    <br>
    <h2>Etalasesemka</h2>
    <a href="#">📊 Dashboard</a>
    <a href="siswa_setting.php">👥 Manajemen Siswa</a>
    <a href="validasi_produk.php">📦 Validasi Produk</a>
    <a href="index.php">🚪 Logout</a>
  </div>

  <!-- Hamburger -->
  <button class="hamburger" onclick="toggleSidebar()">☰</button>

  <!-- Main Content -->
  <div class="main-content" id="main-content">
    <br>
    <br>
    <h2 class="mb-4" data-aos="fade-right">Dashboard Admin</h2>
    <div class="row g-4">

      <div class="col-md-6 col-lg-3" data-aos="fade-up">
        <div class="card">
          <h5>Total Siswa</h5>
          <h3><?= $totalSiswa ?></h3>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="card">
          <h5>Jumlah Produk</h5>
          <h3><?= $totalProduk ?></h3>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
        <div class="card">
          <h5>Disetujui</h5>
          <h3><?= $disetujui ?></h3>
        </div>
      </div>

      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="card">
          <h5>Menunggu Validasi</h5>
          <h3><?= $pending ?></h3>
        </div>
      </div>

    </div>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init();

    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      const content = document.getElementById('main-content');
      sidebar.classList.toggle('active');
      content.classList.toggle('shifted');
    }
  </script>

</body>
</html>
