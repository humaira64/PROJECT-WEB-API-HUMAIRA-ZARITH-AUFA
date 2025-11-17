<?php
// Optional PHP setup — can include session or config later if needed
// session_start();
// include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us - SmileBright</title>
  <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/minty/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(180deg, #e7fefc 0%, #ffffff 100%);
      font-family: 'Poppins', sans-serif;
    }
    .navbar {
      padding-top: 6px !important;
      padding-bottom: 6px !important;
      background-color: #5dc0b6 !important;
      border-radius: 0 0 15px 15px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }
    .navbar-brand {
      font-size: 1.3rem;
    }
    .navbar-nav .nav-link {
      font-size: 0.95rem;
      padding: 6px 12px !important;
    }
    .hero-about {
      text-align: center;
      padding: 20px 20px 60px;
      background: linear-gradient(180deg, #e9fbfa 0%, #ffffff 100%);
    }
    .hero-about img {
      width: 600px;
      height: auto;
      max-width: 100%;
      object-fit: cover;
      margin-top: 10px;
      margin-bottom: 20px;
      border-radius: 20px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }
    .hero-about h1 {
      font-size: 2.8rem;
      font-weight: 800;
      color: #004aad;
      margin-top: 10px;
    }
    .hero-about p {
      font-size: 1.2rem;
      color: #333;
      max-width: 700px;
      margin: 10px auto 0;
      line-height: 1.6;
    }
    .about-section {
      padding: 60px 20px;
    }
    .about-card {
      border: none;
      border-radius: 20px;
      background-color: #ffffff;
      box-shadow: 0 8px 25px rgba(0,200,180,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      padding: 30px;
    }
    .about-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 30px rgba(0,150,130,0.2);
    }
    .contact-section {
      background: #f9fffe;
      border-radius: 20px;
      padding: 50px 30px;
      margin-top: 40px;
      text-align: center;
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .contact-section h2 {
      color: #004aad;
      font-weight: 700;
      margin-bottom: 20px;
    }
    .contact-section p {
      font-size: 1.1rem;
      margin: 5px 0;
    }
    footer {
      background-color: #5dc0b6;
    }
    .contact-popup {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background-color: white;
      color: #333;
      border: 2px solid #25d366;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      padding: 15px 50px 15px 15px;
      font-size: 16px;
      display: none;
      z-index: 9999;
    }
    .contact-popup .popup-link {
      color: #25d366;
      font-weight: 600;
      text-decoration: none;
    }
    .contact-popup .popup-link:hover {
      text-decoration: underline;
    }
    .close-popup {
      position: absolute;
      right: 10px;
      top: 5px;
      border: none;
      background: none;
      font-size: 20px;
      cursor: pointer;
    }
    .nav-link.active {
      font-weight: bold;
      color: #fff !important;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">SmileBright</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="faq.php">FAQ</a></li>
          <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="add_appointment.php">Appointment</a></li>
          <li class="nav-item"><a class="btn btn-outline-light ms-lg-3 px-3" href="admin_login.php">Admin</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero About -->
  <section class="hero-about">
    <h1>About Us</h1>
    <img src="about us.jpg" alt="SmileBright Logo">
    <p>We make dental visits fun, educational, and filled with smiles — because happy kids mean healthy teeth! 🦷💙</p>
  </section>

  <!-- About Info -->
  <section class="about-section">
    <div class="container">
      <div class="about-card">
        <h3 class="text-primary fw-bold mb-3">Who We Are</h3>
        <p class="lead">At <strong>SmileBright Kids Dental</strong>, we specialize in gentle and fun dental care for children. Our mission is to help every child grow up with confidence in their smile!</p>
        <p>Our team of pediatric dentists knows how to make kids comfortable, with a colorful clinic, patient care, and playful communication that turns dental visits into fun experiences.</p>
      </div>

      <div class="contact-section mt-5">
        <h2>Contact Us</h2>
        <p>📧 Email: info@smilebright.com</p>
        <p>📞 Phone: +60 19-320 2164</p>
        <p>📍 Address: 143 Happy Street, Kuala Lumpur, Malaysia</p>
      </div>
    </div>
  </section>

  <!-- WhatsApp Popup -->
  <div id="contact-popup" class="contact-popup">
    <p>💬 Need help? <a href="https://wa.me/60193202164" target="_blank" class="popup-link">Contact us now on WhatsApp!</a></p>
    <button class="close-popup" onclick="document.getElementById('contact-popup').style.display='none'">×</button>
  </div>

  <footer class="text-white text-center py-4 mt-5">
    &copy; <?php echo date('Y'); ?> SmileBright Kids Dental. All Rights Reserved.
  </footer>

  <script>
    setTimeout(() => {
      document.getElementById('contact-popup').style.display = 'block';
    }, 3000);
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
