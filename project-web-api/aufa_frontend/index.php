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
  <title>Moshi Dental Clinic</title>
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
        <a href="index.php" class="active">Home</a>
        <a href="about.php">About</a>
        <a href="faq.php">FAQ</a>
        <a href="book.php" class="btn-cta">Book</a>
        <a href="login.php" class="btn-admin">Admin Login</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="hero container">
      <div class="hero-left">
        <h2>Your smile, our priority.</h2>
        <p class="lead">
          Professional orthodontic care: braces, retainers, and consultation with experienced clinicians.
          Book online quickly and safely.
        </p>
        <div class="hero-actions">
          <a class="btn" href="book.php">Book Appointment</a>
          <a class="btn-outline" href="about.php">Learn More</a>
        </div>
      </div>
      <div class="hero-right">
        <img src="dental room.jpg" alt="Moshi Dental Clinic" class="hero-img">
      </div>
    </section>

    <section class="services container">
      <h3 class="section-title">Our Services</h3>
      <div class="services-grid">
        <article class="card">
          <img src="braces.jpg" alt="Braces">
          <h4>Braces</h4>
          <p>Full orthodontic treatment using modern braces for all ages.</p>
        </article>

        <article class="card">
          <img src="retainer.jpg" alt="Retainer">
          <h4>Retainers</h4>
          <p>Custom retainers and replacements to keep your smile aligned.</p>
        </article>

        <article class="card">
          <img src="consultation.jpg" alt="Consultation">
          <h4>Consultation</h4>
          <p>Personalised consultation and treatment planning.</p>
        </article>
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
