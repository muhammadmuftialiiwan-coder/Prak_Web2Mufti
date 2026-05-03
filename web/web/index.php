<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Fitness Gym</title>
  <link rel="stylesheet" href="style.css">
</head>

<body class="<?php echo isset($_SESSION['user_id']) ? 'logged-in' : ''; ?>">


<header>
  <h1>Fitne<span>ss</span></h1>
  <div class="menu-btn" id="menuBtn">☰</div>
  <nav id="navMenu">
  <a href="#home">Home</a>
  <a href="#services">Services</a>
  <a href="#blog">Blog</a>
  <a href="#about">About Us</a>

  <?php if(isset($_SESSION['login'])): ?>
    <a href="logout.php">Logout</a>
  <?php else: ?>
    <a href="#" id="loginBtn">Login</a>
  <?php endif; ?>
</nav>

</header>

<!-- HERO -->
<section class="hero" id="home">
  <div class="hero-overlay"></div>

  <div class="hero-content">
    <h1>
      MAKE YOUR BODY <br>
      <span>BEAUTIFULL</span>
    </h1>

    <p>We Create And Give You Perfect Training</p>

    <a href="#contact" class="btn hero-btn">Get In Touch</a>
  </div>
</section>

<!-- SERVICES -->
<section id="services" class="services-section">
  <h2>Our Services</h2>
  <p class="services-subtitle">
    Program terbaik untuk membentuk tubuh ideal Anda
  </p>

  <div class="services">
  <div class="service-card" data-service="cardio">
    <img src="images/expert2.png" alt="Cardio">
    <h3>Cardio Training</h3>
    <p>Meningkatkan stamina dan kesehatan jantung.</p>
  </div>

  <div class="service-card" data-service="personal">
    <img src="images/expert1.png" alt="Personal Training">
    <h3>Personal Training</h3>
    <p>Latihan pribadi dengan pelatih profesional.</p>
  </div>

  <div class="service-card" data-service="body">
    <img src="images/expert3.png" alt="Body Building">
    <h3>Body Building</h3>
    <p>Membentuk otot dengan program terarah.</p>
  </div>
</div>

</section>

<section id="blog" class="services-section">
  <h2>Blog</h2>
  <p class="services-subtitle">
    Tips & artikel seputar kebugaran dan gaya hidup sehat
  </p>

  <div class="services">
    <div class="service-card">
      <img src="images/blog1.png" alt="Blog 1">
      <h3>Tips Membakar Lemak</h3>
      <p>Cara efektif membakar lemak dengan latihan cardio.</p>
    </div>

    <div class="service-card">
      <img src="images/blog2.png" alt="Blog 2">
      <h3>Pola Makan Sehat</h3>
      <p>Panduan nutrisi untuk mendukung latihan gym.</p>
    </div>

    <div class="service-card">
      <img src="images/blog3.png" alt="Blog 3">
      <h3>Latihan Pemula</h3>
      <p>Program latihan gym untuk pemula.</p>
    </div>
  </div>
</section>

<section id="about" class="services-section">
  <h2>About Us</h2>
  <p class="services-subtitle">
    Kenali lebih dekat Fitness Gym
  </p>

  <div style="max-width:900px;margin:auto;font-size:15px;color:#444;line-height:1.8">
    <p>
      <strong>Fitness Gym</strong> adalah pusat kebugaran yang berkomitmen membantu
      Anda mencapai tubuh sehat dan ideal melalui program latihan terarah,
      pelatih profesional, serta fasilitas lengkap.
    </p>

    <p>
      Kami menyediakan layanan <strong>Cardio Training</strong>,
      <strong>Personal Training</strong>, dan <strong>Body Building</strong>
      yang dapat disesuaikan dengan kebutuhan setiap member.
    </p>

    <p>
      Bergabunglah bersama kami dan jadikan kebugaran sebagai gaya hidup.
    </p>
  </div>
</section>


<!-- LOGIN & REGISTER -->
<div class="login" id="login">
  <div class="login-box">

    <h3 id="formTitle">Login</h3>

    <input type="text" id="username" placeholder="Username">
    <input type="password" id="password" placeholder="Password">

    <button type="button" class="btn" id="loginSubmit">Login</button>
    <button type="button" class="btn" id="registerSubmit" style="display:none">
      Daftar
    </button>

    <p class="error" id="loginError"></p>

    <p class="register-text">
      Belum punya akun?
      <a href="#" id="showRegister">Daftar</a>
    </p>

  </div>
</div>
<!-- MODAL DETAIL SERVICE -->
<!-- MODAL SLIDE SERVICE -->
<div class="login" id="serviceModal">
  <div class="login-box service-box">

    <h3 id="serviceTitle"></h3>

    <div class="service-slider">
      <button class="slide-btn prev" id="servicePrev">&#10094;</button>

      <div class="service-slide active">
        <img id="serviceImg" src="" alt="">
        <p id="serviceDesc"></p>
      </div>

      <button class="slide-btn next" id="serviceNext">&#10095;</button>
    </div>

    <!-- HARGA PAKET -->
    <div class="price-box">
      <h4>Pilih Paket</h4>
      <ul id="priceList"></ul>
    </div>

    <!-- BOOKING -->
    <div class="booking-box">
      <h4>Booking Jadwal</h4>
      <input type="date" id="bookingDate">
      <input type="time" id="bookingTime">
    </div>

    <button class="btn" id="joinMembership">Join Membership</button>
    <button class="btn" id="closeService" style="margin-top:10px">Tutup</button>

  </div>
</div>


<script src="script.js"></script>
</body>
<footer class="footer">
    <div class="footer-content">
        <h1>Fitne<span>ss</span></h1>
        
        <p>
            Website ini dibuat untuk memberikan informasi dan layanan kebugaran terbaik
            dengan dukungan pelatih profesional dan fasilitas modern.
        </p>

        <div class="footer-social">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
        </div>

        <p class="footer-copy">
            &copy; 2025 | Dibuat oleh <strong>Nur Rahma Karyadi</strong>
        </p>
    </div>
</footer>
</html>
