<?php
include 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role'] ?? 'siswa'; // default ke siswa

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Cek apakah username sudah ada
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Username sudah terdaftar!";
    } else {
        $query = "INSERT INTO users (username, email, password, role) 
          VALUES ('$username', '$email', '$hashedPassword', '$role')";
        if (mysqli_query($conn, $query)) {
            header("Location: login_form.php");
            exit;
        } else {
            $error = "Registrasi gagal. Silakan coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register - Etalasesemka</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- AOS CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">

  <style>
    body, html {
      height: 100%;
      margin: 0;
      font-family: 'Montserrat', sans-serif;
      background: linear-gradient(135deg, rgb(5, 108, 192), #041866, rgb(5, 5, 73), rgb(14, 184, 169));
      background-size: 400% 400%;
      animation: gradientBG 15s ease infinite;
      color: white;
    }

    @keyframes gradientBG {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }

    .card-register {
      background-color: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(10px);
      border: none;
      border-radius: 20px;
      padding: 2rem;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
    }

    .form-control {
      border-radius: 10px;
      background-color: rgba(255, 255, 255, 0.15);
      color: white;
      border: none;
    }

    .form-control::placeholder {
      color: rgba(255, 255, 255, 0.6);
    }

    .btn-register {
      background: white;
      color: #0c0c38;
      font-weight: bold;
      border-radius: 25px;
      transition: 0.3s;
    }

    .btn-register:hover {
      background:rgb(6, 15, 65);
    }

    .login-link {
      margin-top: 15px;
      text-align: center;
      color: white;
    }

    .login-link a {
      color: #00f7ff;
      text-decoration: underline;
    }

    .login-link a:hover {
      color: #7ef7ff;
    }
  </style>
</head>
<body>

  <div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="col-md-6 col-lg-4" data-aos="fade-up">
      <div class="card card-register text-white">
        <h3 class="text-center mb-4">Daftar Akun Baru</h3>

        <?php if (isset($error)): ?>
          <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="">
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="text" class="form-control" name="email" id="email" placeholder="Buat email" required>
          </div>
          <div class="mb-3">
            <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" name="username" id="username" placeholder="Buat username" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Buat password" required>
          </div>
          <div class="mb-3">
            <label for="role" class="form-label">Daftar sebagai</label>
            <select name="role" id="role" class="form-control" required>
              <option value="siswa">Siswa</option>
            </select>
          </div>
          <div class="d-grid mt-4">
            <button type="submit" class="btn btn-register">Register</button>
          </div>
        </form>

        <div class="login-link mt-3">
          Sudah punya akun? <a href="login_form.php">Login</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- AOS JS -->
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>
</body>
</html>
