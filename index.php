<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Etalasesemka</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- AOS CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">

  <style>
     body, html {
      height: 100%;
      margin: 0;
      font-family: 'Montserrat', sans-serif;
      background: linear-gradient(135deg,rgb(5, 108, 192), #041866,rgb(5, 5, 73),rgb(14, 184, 169));
      background-size: 400% 400%;
      animation: gradientBG 15s ease infinite;
      color: white;
      transform: translateZ(0);
      -webkit-transform: translateZ(0);
      backface-visibility: hidden;
      -webkit-backface-visibility: hidden;
      overflow-x: hidden;
    }


    @keyframes gradientBG {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }

    .navbar {
      background-color: transparent !important;
      padding-top: 1rem;
    }

    .navbar-brand img {
      height: 69px;
    }

    .navbar-text {
      font-weight: 600;
      color: white;
    }

    .hero {
      height: 75vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 0 2rem;
    }

    .hero-content {
      max-width: 600px;
    }

    .hero h1 {
      font-size: 2.8rem;
      font-weight: 700;
    }

    .hero p {
      font-size: 1rem;
      margin-top: 1rem;
      color: #cccccc;
    }

    .btn-custom {
      margin-top: 2rem;
      background: white;
      color: #0c0c38;
      border-radius: 25px;
      padding: 0.6rem 1.5rem;
      font-weight: bold;
      transition: 0.3s;
    }

    .btn-custom:hover {
      background: #e0e0e0;
      color: #000;
    }



.card-custom:hover {
  transform: scale(1.05);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
  background: rgba(255, 255, 255, 0.1);
}

.teks{
  text-align: center;
}

 [data-aos] {
      opacity: 0;
      transition-property: opacity, transform;
      transition-duration: 1s;
      will-change: opacity, transform;
      backface-visibility: hidden;
      -webkit-backface-visibility: hidden;
    }

    [data-aos].aos-animate {
      opacity: 1;
    }

.card-custom {
  background: rgba(255, 255, 255, 0.05); /* transparan smooth */
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 16px;
  transition: all 0.3s ease;
  box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
}


  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
      <a class="navbar-brand" href="#">
        <img src="umkm.png" alt="Logo">
      </a>
      <div class="ms-auto navbar-text" >📚Etalasesemka</div>
    </div>
  </nav>


  <!-- Hero Section -->
  <div class="hero">
    <div class="hero-content" data-aos="fade-up">
      <h1>Dukung produk UMKM sekolah!</h1>
      <p>Jelajahi produk buatan siswa siswi kreatif<br>SMKN1 Banjar.</p>
      <a href="register_form.php" class="btn btn-custom">Mulai Bergabung!</a>
    </div>
  </div>

    <p class="teks">scroll down for more information.</p>


  <!-- Section Kenapa Memilih Kami -->
<section style="padding: 60px 20px;">
  <div class="container text-center text-white">
    <h2 class="fw-bold mb-3">Kenapa Memilih Kami?</h2>
    <p class="mb-5" style="max-width: 700px; margin: auto;">
      Kami berkomitmen untuk memberikan pengalaman terbaik melalui program UMKM sekolah yang fleksibel, inovatif, dan berdampak.
    </p>

    <div class="row g-4">
      <!-- Card 1 -->
      <div class="col-md-6 col-lg-3">
        <div class="card-custom h-100 text-white p-4 text-center">
          <div class="mb-3">
            <i class="fas fa-calendar-alt fa-2x"></i>
          </div>
          <h5 class="fw-bold">Jadwal Fleksibel</h5>
          <p class="small">Menyesuaikan waktu kegiatan UMKM dengan kesibukan sekolahmu.</p>
          <br>
          <a href="#" class="btn btn-outline-light btn-sm rounded-pill">Gabung Sekarang</a>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-6 col-lg-3">
        <div class="card-custom h-100 text-white p-4 text-center">
          <div class="mb-3">
            <i class="fas fa-user-cog fa-2x"></i>
          </div>
          <h5 class="fw-bold">Program Personal</h5>
          <p class="small">Dirancang sesuai minat dan potensi tiap siswa yang berbeda-beda.</p>
          <br>
          <a href="#" class="btn btn-outline-light btn-sm rounded-pill">Gabung Sekarang</a>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-6 col-lg-3">
        <div class="card-custom h-100 text-white p-4 text-center">
          <div class="mb-3">
            <i class="fas fa-chalkboard-teacher fa-2x"></i>
          </div>
          <h5 class="fw-bold">Mentor Berpengalaman</h5>
          <p class="small">Didampingi oleh guru dan pelaku UMKM yang kompeten dan suportif.</p>
          <a href="#" class="btn btn-outline-light btn-sm rounded-pill">Gabung Sekarang</a>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-6 col-lg-3">
        <div class="card-custom h-100 text-white p-4 text-center">
          <div class="mb-3">
            <i class="fas fa-lightbulb fa-2x"></i>
          </div>
          <h5 class="fw-bold">Pendekatan Inovatif</h5>
          <p class="small">Mulai dari branding, pemasaran,hingga pengembangan produk kreatif.</p>
          <a href="#" class="btn btn-outline-light btn-sm rounded-pill">Gabung Sekarang</a>
        </div>
      </div>
    </div>
  </div>
</section>


  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- AOS JS -->
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init();
  </script>
  <script>
    AOS.init({
      once: true,
      duration: 1000,
      easing: 'ease-in-out',
      mirror: false
    });
  </script>
</body>
<footer style="text-align: center; padding: 20px 0; font-family: 'Montserrat', sans-serif background: linear-gradient(135deg,rgb(5, 108, 192), #041866,rgb(5, 5, 73),rgb(14, 184, 169));
      background-size: 400% 400%;
      animation: gradientBG 15s ease infinite;;">
  <p style="margin: 0;">Copyright © 2025 RPL 02 By Hafidz Amar. All Rights Reserved.</p>
</footer>
</html>

