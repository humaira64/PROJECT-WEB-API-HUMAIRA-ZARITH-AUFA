<?php
// services.php
// You can add PHP code here later (e.g., include header/footer, database, etc.)
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Our Services - SmileBright Kids Dental</title>
  <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/minty/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <style>
    /* ===== Navbar ===== */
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

    /* ===== Hero / Page Header ===== */
    .hero-services {
      text-align: center;
      padding: 70px 20px 40px;
      background: linear-gradient(180deg, #e9fbfa 0%, #ffffff 100%);
    }

    .hero-services h1 {
      font-size: 2.8rem;
      font-weight: 800;
      color: #004aad;
      margin-bottom: 10px;
    }

    .hero-services p {
      font-size: 1.1rem;
      color: #333;
      max-width: 700px;
      margin: 0 auto;
    }

    /* ===== Service Cards ===== */
    .service-card {
      border-radius: 1rem;
      overflow: hidden;
      background: #ffffff;
      border: none;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .service-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }

    .card-img-top {
      height: 220px;
      object-fit: cover;
      border-top-left-radius: 1rem;
      border-top-right-radius: 1rem;
      transition: transform 0.3s ease;
    }

    .service-card:hover .card-img-top {
      transform: scale(1.05);
    }

    .card-body {
      background-color: #f8ffff;
      padding: 20px;
    }

    .card-title {
      color: #004aad;
      font-weight: 700;
      margin-bottom: 10px;
    }

    .card-text {
      color: #555;
    }

    /* ===== Book Button Section ===== */
    .book-section {
      text-align: center;
      margin-top: 60px;
    }

    .btn-success {
      background-color: #28c76f;
      border: none;
      padding: 14px 35px;
      font-size: 1.1rem;
      border-radius: 50px;
      transition: all 0.3s ease;
    }

    .btn-success:hover {
      background-color: #20b765;
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(32, 183, 101, 0.4);
    }

    /* ===== WhatsApp Popup ===== */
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

    /* ===== Footer ===== */
    footer {
      background-color: #004aad;
      color: white;
      padding: 25px 0;
      margin-top: 60px;
      font-size: 0.95rem;
    }

    .nav-link.active {
      font-weight: bold;
      color: #fff !important;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">SmileBright</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="faq.php">FAQ</a></li>
          <li class="nav-item"><a class="nav-link active" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="add_appointment.php">Appointment</a></li>
          <li class="nav-item"><a class="btn btn-outline-light ms-lg-3 px-3" href="admin_login.php">Admin</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-services">
    <h1>Our Services</h1>
    <p>We provide gentle, caring, and fun dental treatments to keep every child’s smile bright and healthy.</p>
  </section>

  <!-- Services Section -->
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card service-card shadow-sm text-center">
          <img src="dental checkup.jpg" class="card-img-top" alt="Routine Checkup">
          <div class="card-body">
            <h5 class="card-title">Routine Checkup</h5>
            <p class="card-text">Regular gentle exams to ensure strong, healthy smiles for every kid.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card service-card shadow-sm text-center">
          <img src="teeth cleaning.jpg" class="card-img-top" alt="Teeth Cleaning">
          <div class="card-body">
            <h5 class="card-title">Teeth Cleaning</h5>
            <p class="card-text">Fun and safe cleanings that make every child confident to show their smile.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card service-card shadow-sm text-center">
          <img src="emergency care.jpg" class="card-img-top" alt="Emergency Care">
          <div class="card-body">
            <h5 class="card-title">Emergency Care</h5>
            <p class="card-text">Fast, friendly dental care when your child needs urgent help.</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Book Appointment -->
  <div class="book-section">
    <a href="add_appointment.php" class="btn btn-success btn-lg">Book Appointment</a>
  </div>

  <!-- WhatsApp Popup -->
  <div id="contact-popup" class="contact-popup">
    <p>💬 Need help? <a href="https://wa.me/60193202164" target="_blank" class="popup-link">Chat with us on WhatsApp!</a></p>
    <button class="close-popup" onclick="document.getElementById('contact-popup').style.display='none'">×</button>
  </div>

  <footer class="text-white text-center">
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
