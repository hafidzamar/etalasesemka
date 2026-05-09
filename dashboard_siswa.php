<?php
session_start();
include 'config.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'siswa') {
    header("Location: login_form.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Proses Tambah Produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nama_produk'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga = intval($_POST['harga']);
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    $folder = "uploads/";
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    move_uploaded_file($tmp, $folder . $foto);

    $query = "INSERT INTO products (nama_produk, deskripsi, harga, foto, user_id, status)
              VALUES ('$nama', '$deskripsi', $harga, '$foto', $user_id, 'pending')";
    mysqli_query($conn, $query);
}

// Proses Hapus Produk
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM products WHERE id = $id AND user_id = $user_id");
    header("Location: dashboard_siswa.php");
    exit;
}

// Ambil produk siswa
$produk = mysqli_query($conn, "SELECT * FROM products WHERE user_id = $user_id");


$user_id = $_SESSION['user_id']; // siswa yang login

$query = "SELECT * FROM orders WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $query);

// Tambahkan pengecekan error
if (!$result) {
    die("Query error: " . mysqli_error($conn));
}

$jumlah_pesanan = mysqli_num_rows($result);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: white;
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
      background-color:rgba(255, 255, 255, 0.29);
    }

        .main-content {
            margin-left: 240px;
            padding: 30px;
        }
        .table img {
            width: 70px;
        }
    </style>
</head>
<body>

<body>

<button class="hamburger" onclick="toggleSidebar()">☰</button>

<div class="sidebar">
  <br>
  <br>
    <h2>Etalasesemka.</h2>
    <a href="#">🏠 Dashboard</a>
    <a href="index.php">🚪 Logout</a>
</div>


<div class="main-content">
    <h2>Halo, <?= $_SESSION['username']; ?> 👋</h2>
    <p>Berikut adalah daftar produk yang kamu unggah:</p>

    <form method="POST" enctype="multipart/form-data" class="row g-3 mt-3">
        <div class="col-md-3">
            <input type="text" name="nama_produk" class="form-control" placeholder="Nama Produk" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="deskripsi" class="form-control" placeholder="Deskripsi" required>
        </div>
        <div class="col-md-2">
            <input type="number" name="harga" class="form-control" placeholder="Harga" required>
        </div>
        <div class="col-md-2">
            <input type="file" name="foto" class="form-control" required>
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-primary">Tambah</button>
        </div>
    </form>

    <table class="table table-bordered table-hover mt-4">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Foto</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; while($row = mysqli_fetch_assoc($produk)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                <td><?= htmlspecialchars($row['deskripsi']) ?></td>
                <td>Rp<?= number_format($row['harga']) ?></td>
                <td><img src="uploads/<?= $row['foto'] ?>" alt=""></td>
                <td>
                    <span class="badge bg-<?= $row['status'] === 'aktif' ? 'success' : 'warning' ?>">
                        <?= ucfirst($row['status']) ?>
                    </span>
                </td>
                <td>
                    <a href="dashboard_siswa.php?hapus=<?= $row['id'] ?>" 
                       onclick="return confirm('Yakin ingin hapus produk ini?')" 
                       class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </body>
    </table>

    <?php

// Ambil user_id siswa
$user_id = $_SESSION['user_id'] ?? 0;

// Ambil data pesanan yang dikaitkan dengan produk yang diunggah oleh siswa ini
$query = "
SELECT o.*, o.nama_pemesan AS nama_pemesan
FROM orders o
JOIN products p ON o.produk_id = p.id
JOIN users u ON o.user_id = u.id
WHERE p.user_id = '$user_id'
ORDER BY o.tanggal_pesan DESC
";

$result = mysqli_query($conn, $query);
?>

<div class="container mt-5">
  <h2 class="mb-4" style="font-family: Montserrat; color: #052659;">Pesanan Masuk</h2>

  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle text-center">
      <thead class="table-dark">
        <tr>
          <th>No</th>
          <th>Nama Pemesan</th>
         <th>Jumlah Produk</th>
          <th>Kelas</th>
          <th>Kontak</th>
          <th>Tanggal</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        if (!$result) {
    die("Query error: " . mysqli_error($conn));
}

        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($row['nama_pemesan']) ?></td>
           <td><?= htmlspecialchars($row['jumlah_produk']) ?></td>
          <td><?= htmlspecialchars($row['kelas']) ?></td>
          <td><?= htmlspecialchars($row['kontak']) ?></td>
          <td><?= date('d M Y, H:i', strtotime($row['tanggal_pesan'])) ?></td>
          <td>
            <span class="badge bg-<?= $row['status'] == 'pending' ? 'warning' : 'success' ?>">
              <?= ucfirst($row['status']) ?>
            </span>
          </td>
        </tr>
        <?php
          }
        } else {
          echo "<tr><td colspan='10'>Belum ada pesanan.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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