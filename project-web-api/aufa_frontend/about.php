<?php
session_start();

// Check if user is admin (optional)
$isAdmin = isset($_SESSION['isAdmin']) && $_SESSION['isAdmin'] === true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>About - Moshi Dental Clinic</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <div class="brand">
        <h1>Moshi Dental Clinic</h1>
        <p class="tag">Orthodontics · Braces · Retainers</p>
      </div>

      <nav class="main-nav">
        <a href="index.php">Home</a>
        <a href="about.php" class="active">About</a>
        <a href="faq.php">FAQ</a>
        <a href="book.php" class="btn-cta">Book</a>
        <a href="login.php" class="btn-admin">Admin Login</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="content container narrow">
      <h2>About Moshi Dental Clinic</h2>
      <p>At Moshi Dental Clinic, we provide professional orthodontic care with a patient-centred approach. Our team specialises in braces, retainer fittings, and consultations, using modern, evidence-based techniques to ensure comfort and excellent outcomes.</p>

      <div class="about-grid">
        <img src="dentist.jpg" alt="Our Team" class="about-img">
        <div>
          <h3>Our Mission</h3>
          <p>To help every patient achieve a healthy, confident smile through personalised orthodontic care.</p>

          <h3>Why Choose Us</h3>
          <ul>
            <li>Experienced orthodontists</li>
            <li>Modern clinics & equipment</li>
            <li>Friendly, patient-centred service</li>
          </ul>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>© 2025 Moshi Dental Clinic — All rights reserved</p>
    </div>
  </footer>
</body>
</html>
