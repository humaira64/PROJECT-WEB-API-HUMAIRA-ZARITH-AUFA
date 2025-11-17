<?php
// services.php
// Optional: you can include session checks or header/footer here
// session_start();
// include 'api/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Our Services - Monster Dental Clinic</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #EAD2AC, #F6EFE7);
      font-family: "Poppins", sans-serif;
      color: #4a4a4a;
      margin: 0;
      padding: 40px 0;
    }

    .container {
      max-width: 1200px;
      background: #fffefb;
      padding: 50px;
      border-radius: 25px;
      box-shadow: 0 8px 20px rgba(112, 141, 129, 0.15);
      text-align: center;
    }

    h2 {
      color: #708D81;
      font-family: "Playfair Display", serif;
      font-weight: 600;
      margin-bottom: 10px;
    }

    .subtitle {
      font-style: italic;
      color: #7a6c5d;
      margin-bottom: 40px;
    }

    .services-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 25px;
    }

    .service-card {
      background: #fff;
      border-radius: 20px;
      overflow: hidden;
      width: 220px;
      box-shadow: 0 5px 15px rgba(112, 141, 129, 0.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(112, 141, 129, 0.25);
    }

    .service-card img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-bottom: 3px solid #EAD2AC;
    }

    .service-card h4 {
      color: #385648;
      font-size: 1rem;
      font-weight: 600;
      margin-top: 10px;
    }

    .service-card p {
      color: #6b5f52;
      font-size: 0.9rem;
      padding: 0 10px 15px;
    }

    .back-btn {
      display: inline-block;
      margin-top: 35px;
      background: #708D81;
      color: white;
      padding: 10px 22px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    .back-btn:hover {
      background: #8DAA91;
      transform: scale(1.05);
    }
  </style>
</head>

<body>
  <div class="container">
    <h2>Our Services</h2>
    <p class="subtitle">We provide gentle, professional dental care for all ages — using modern tools and gentle hands.</p>

    <div class="services-grid">
      <div class="service-card">
        <img src="image/Scaling & Polishing.jpg" alt="Scaling & Polishing">
        <h4>Scaling & Polishing</h4>
        <p>Remove plaque and tartar for a fresher, cleaner smile.</p>
      </div>

      <div class="service-card">
        <img src="image/Filling.jpg" alt="Tooth Filling">
        <h4>Tooth Filling</h4>
        <p>Repair cavities using safe, durable, tooth-colored materials.</p>
      </div>

      <div class="service-card">
        <img src="image/Whitening.jpg" alt="Whitening Treatment">
        <h4>Whitening Treatment</h4>
        <p>Bring back your natural shine with gentle and safe whitening care.</p>
      </div>

      <div class="service-card">
        <img src="image/children.jpg" alt="Children’s Dental Care">
        <h4>Children’s Dental Care</h4>
        <p>Gentle, stress-free dental visits to make every child smile.</p>
      </div>

      <div class="service-card">
        <img src="image/Checkup.jpg" alt="Dental Check-ups">
        <h4>Dental Check-ups</h4>
        <p>Routine check-ups to keep your teeth healthy and strong.</p>
      </div>
    </div>

    <a href="index.php" class="back-btn">← Back Home</a>
  </div>
</body>
</html>
