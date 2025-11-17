<?php
// No backend logic needed for home page
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>DR. ZARITH DENTAL CARE - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background: #fdf9f5;
      color: #333;
    }

    .hero {
      background-image: url("image/homepage.jpg");
      background-size: cover;
      background-position: center;
      height: 90vh;
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #2e2e2e;
      text-align: center;
    }

    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(to bottom, rgba(250, 244, 234, 0.6), rgba(245, 236, 224, 0.8));
      backdrop-filter: blur(1px);
    }

    .hero-content {
      position: relative;
      z-index: 2;
      max-width: 800px;
      padding: 20px;
    }

    .hero h1 {
      font-family: "Playfair Display", serif;
      font-size: 2.5rem;
      font-weight: 600;
      color: #385648;
    }

    .hero p {
      font-size: 1.2rem;
      color: #6b5f52;
      margin-top: 10px;
    }

    nav {
      text-align: center;
      background: #f9f4ee;
      padding: 12px;
      border-radius: 0 0 15px 15px;
      box-shadow: 0 2px 8px rgba(112, 141, 129, 0.1);
    }

    nav a {
      color: #708D81;
      text-decoration: none;
      margin: 0 14px;
      font-weight: 500;
      transition: 0.3s;
    }

    nav a:hover {
      color: #B8926A;
    }

    .admin-link {
      background: linear-gradient(90deg, #708D81, #8DAA91);
      color: #fffefb !important;
      padding: 6px 14px;
      border-radius: 10px;
      font-weight: 500;
      transition: 0.3s;
      margin-left: 8px;
    }

    .admin-link:hover {
      background: linear-gradient(90deg, #8DAA91, #708D81);
      transform: scale(1.05);
      text-decoration: none;
    }
  </style>
</head>

<body>
  <section class="hero">
    <div class="hero-content">
      <h1>DR. ZARITH DENTAL CARE</h1>
      <p>Your trusted partner for general dental care and bright smiles</p>
    </div>
  </section>

  <nav>
    <a href="index.php">Home</a> |
    <a href="about.php">Our Services</a> |
    <a href="faq.php">Dental Tips</a> |
    <a href="feedback.php">Book Appointment</a> |
    <a href="report.php">Patient Reviews</a>
    <span class="divider">|</span>
    <a href="admin.php" class="admin-link">Admin Login</a>
  </nav>
</body>
</html>
