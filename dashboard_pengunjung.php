<?php
session_start();
include 'config.php';

$query = "SELECT products.*, users.username 
          FROM products 
          JOIN users ON products.user_id = users.id 
          WHERE products.status = 'aktif'";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Pengunjung - Etalasesemka</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background: #ffffff;
      margin: 0;
      padding: 0;
    }

    .hamburger {
      font-size: 28px;
      cursor: pointer;
      position: fixed;
      top: 15px;
      left: 15px;
      z-index: 1100;
      color: #064469;
      background: white;
      border: none;
      border-radius: 5px;
      padding: 5px 10px;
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
      background-color: rgba(255, 255, 255, 0.29);
    }

    .main-content {
      padding: 30px 20px;
      transition: margin-left 0.3s ease;
    }

    .main-content.shifted {
      margin-left: 250px;
    }

    .card-produk {
      background-color: #064469;
      color: white;
      border-radius: 20px;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      height: 100%;
    }

    .card-produk img {
      width: 100%;
      border-radius: 10px;
      max-height: 180px;
      object-fit: cover;
    }

    .card:hover {
      transform: translateY(-5px);
      transition: 0.3s ease;
    }

    .btn-order {
      background-color: #00c853;
      border: none;
    }

    @media (max-width: 768px) {
      .main-content {
        padding: 20px 15px;
      }

      .sidebar {
        width: 220px;
        padding: 20px;
      }

      .sidebar h2 {
        font-size: 20px;
      }

      .hamburger {
        font-size: 24px;
        top: 10px;
        left: 10px;
      }

      .card-body h6 {
        font-size: 16px;
      }

      .card-body p {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <button class="hamburger" onclick="toggleSidebar()">☰</button>
  <br><br>
  <h2>Etalasesemka.</h2>
  <a href="#">🏠 Dashboard</a>
  <a href="login_form.php">🔐 Login</a>
  <a href="register_form.php">📝 Register</a>
</div>

<!-- Notifikasi -->
<?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses'): ?>
  <div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      ✅ <strong>Pesanan berhasil dikirim!</strong> Silakan tunggu konfirmasi dari penjual.
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
<?php endif; ?>

<!-- Konten -->
<div class="main-content" id="mainContent">
  <br>
  <br>
  <h2 class="mb-4" data-aos="fade-right">Produk UMKM Disetujui</h2>

  <div class="row g-4">
    <?php if (mysqli_num_rows($result) === 0): ?>
      <div class="col-12">
        <div class="alert alert-warning text-center">
          Belum ada produk yang disetujui oleh admin.
        </div>
      </div>
    <?php endif; ?>

    <?php while ($produk = mysqli_fetch_assoc($result)) : ?>
      <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
          <img src="uploads/<?= htmlspecialchars($produk['foto']) ?>" 
               class="card-img-top" 
               alt="<?= htmlspecialchars($produk['nama_produk']) ?>" 
               style="object-fit: cover; height: 180px;">
          <div class="card-body d-flex flex-column justify-content-between" style="background-color: rgba(0, 0, 0, 0.05);">
            <div>
              <h6 class="card-title mb-1"><?= htmlspecialchars($produk['nama_produk']) ?></h6>
              <p class="text-muted mb-1">Oleh: <?= htmlspecialchars($produk['username']) ?></p>
              <p class="fw-bold text-dark mb-1">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></p>
              <p style="color: #ffc107; font-size: 14px;">★★★★☆ <span class="text-muted">4.0</span></p>
            </div>
            <a href="orders.php?id=<?= $produk['id'] ?>" class="btn btn-sm btn-dark mt-2">Pesan Sekarang</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init();

  function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    sidebar.classList.toggle('active');
    mainContent.classList.toggle('shifted');
  }
</script>

</body>
</html>
