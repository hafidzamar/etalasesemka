<?php
session_start();
include 'config.php';

$id = $_GET['id'];
$query = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $query);
$produk = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Penting untuk mobile -->
  <title>Pemesanan Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      background-color: #f8f9fa;
      margin: 0;
      padding: 0;
    }

    .container-pesan {
      max-width: 600px;
      margin: 30px auto;
      padding: 20px;
    }

    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      background-color: #ffffff;
    }

    .card-header {
      background-color: #052659;
      color: white;
      font-size: 1.2rem;
      font-weight: bold;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
      padding: 15px;
    }

    .card-body {
      padding: 20px;
    }

    .form-label {
      font-weight: 600;
    }

    .btn-submit {
      background-color: #00c853;
      color: white;
      border: none;
      font-weight: 600;
    }

    .btn-submit:hover {
      background-color: #00b04c;
    }

    @media (max-width: 576px) {
      .card-header {
        font-size: 1rem;
        text-align: center;
      }

      .container-pesan {
        padding: 10px;
        margin: 20px 10px;
      }
    }
  </style>
</head>
<body>

<div class="container-pesan">
  <div class="card">
    <div class="card-header text-center">
      Pemesanan: <?= htmlspecialchars($produk['nama_produk']) ?>
    </div>
    <div class="card-body">
      <form action="proses_pesan.php" method="POST">
        <input type="hidden" name="produk_id" value="<?= $produk['id'] ?>">
        <input type="hidden" name="user_id" value="<?= $produk['user_id'] ?>">

        <div class="mb-3">
          <label for="nama_pemesan" class="form-label">Nama Pemesan</label>
          <input type="text" name="nama_pemesan" id="nama_pemesan" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="jumlah_produk" class="form-label">Jumlah Produk</label>
          <input type="number" name="jumlah_produk" id="jumlah_produk" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="kelas" class="form-label">Kelas</label>
          <input type="text" name="kelas" id="kelas" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="kontak" class="form-label">No. yang bisa dihubungi</label>
          <input type="text" name="kontak" id="kontak" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-submit w-100 mt-3">Kirim Pesanan</button>
      </form>
    </div>
  </div>
</div>

</body>
</html>
