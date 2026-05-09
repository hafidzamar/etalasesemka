<?php
session_start();
include 'config.php';

$error = ''; // Untuk menampung pesan error

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        if ($data) {
            if (password_verify($password, $data['password'])) {
                // Login berhasil
                $_SESSION['username'] = $data['username'];
                $_SESSION['role'] = $data['role'];
                $_SESSION['user_id'] = $data['id'];

                if ($data['role'] === 'admin') {
                    header("Location: dashboard_admin.php");
                    exit;
                } elseif ($data['role'] === 'siswa') {
                    header("Location: dashboard_siswa.php");
                    exit;
                } else {
                    $error = "Role tidak dikenali.";
                }
            } else {
                $error = "Password salah.";
            }
        } else {
            $error = "Username tidak ditemukan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - Etalasesemka</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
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

    .card-login {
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

    .btn-login {
      background: white;
      color: #0c0c38;
      font-weight: bold;
      border-radius: 25px;
      transition: 0.3s;
    }

    .btn-login:hover {
      background:rgb(6, 15, 65);
      color: white;
    }

    .register-link {
      margin-top: 15px;
      text-align: center;
      color: white;
    }

    .register-link a {
      color: #00f7ff;
      text-decoration: underline;
    }

    .register-link a:hover {
      color: #7ef7ff;
    }
  </style>
</head>
<body>

  <div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="col-md-6 col-lg-4" data-aos="fade-up">
      <div class="card card-login text-white">
        <h3 class="text-center mb-4">Login ke Etalasesemka</h3>

        <!-- Tampilkan error jika ada -->
        <?php if (!empty($error)): ?>
          <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <form method="POST" action="">
          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" name="username" id="username" placeholder="Masukkan username" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Masukkan kata sandi" required>
          </div>
          <div class="d-grid mt-4">
            <button type="submit" class="btn btn-login">Login</button>
          </div>
          <div class="d-grid mt-2">
            <a href="dashboard_pengunjung.php" class="btn btn-outline-light">Masuk sebagai Pengunjung</a>
          </div>
        </form>

        <div class="register-link mt-3">
          Belum mempunyai akun? <a href="register_form.php">Register</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS dan AOS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>
</body>
</html>
