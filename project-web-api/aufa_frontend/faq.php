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
  <title>FAQ - Moshi Dental Clinic</title>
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
        <a href="about.php">About</a>
        <a href="faq.php" class="active">FAQ</a>
        <a href="book.php" class="btn-cta">Book</a>
        <a href="login.php" class="btn-admin">Admin Login</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="content container narrow">
      <h2>Frequently Asked Questions</h2>

      <details>
        <summary>How long does orthodontic treatment usually take?</summary>
        <p>Treatment varies depending on complexity — typically 12–36 months for braces.</p>
      </details>

      <details>
        <summary>Do I need a consultation before treatment?</summary>
        <p>Yes — we recommend a consultation so we can assess and plan the best treatment.</p>
      </details>

      <details>
        <summary>How often are appointments during treatment?</summary>
        <p>Usually every 4–6 weeks for adjustments, but frequency may vary.</p>
      </details>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>© 2025 Moshi Dental Clinic — All rights reserved</p>
    </div>
  </footer>
</body>
</html>
