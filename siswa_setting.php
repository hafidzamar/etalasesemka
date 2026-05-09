<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_form.php");
    exit;
}

$siswaQuery = mysqli_query($conn, "SELECT id, username, email FROM users WHERE role = 'siswa'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Manajemen Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background: white;
      color: #333;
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
    }

    .main-content {
      margin-left: 0;
      padding: 30px;
      transition: margin-left 0.3s ease;
    }

    .main-content.shifted {
      margin-left: 250px;
    }

    @media (max-width: 768px) {
      .main-content.shifted {
        margin-left: 0;
      }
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
      background-color: rgba(255, 255, 255, 0.2);
    }

    .table-responsive {
      overflow-x: auto;
    }

    .table th, .table td {
      white-space: nowrap;
    }
  </style>
</head>
<body>

<div class="sidebar">
  <button class="hamburger" onclick="toggleSidebar()">☰</button>
  <br>
  <br>
  <a href="dashboard_admin.php">📊 Dashboard</a>
  <a href="#">👥 Manajemen Siswa</a>
  <a href="validasi_produk.php">📦 Validasi Produk</a>
  <a href="index.php">🚪 Logout</a>
</div>

<div class="main-content">
  <br>
  <br>
  <h2>Manajemen Siswa</h2>
  <div class="table-responsive mt-4">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Username</th>
          <th>Email</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; while ($siswa = mysqli_fetch_assoc($siswaQuery)): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($siswa['username']) ?></td>
          <td><?= htmlspecialchars($siswa['email']) ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
  function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    const content = document.querySelector('.main-content');
    sidebar.classList.toggle('active');
    content.classList.toggle('shifted');
  }
</script>

</body>
</html>
