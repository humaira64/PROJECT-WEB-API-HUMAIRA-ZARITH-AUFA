<?php
// Optional: start a PHP session or include config files here
// session_start();
// include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SmileBright Kids Dental</title>
  <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/minty/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8ffff;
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
    .hero {
      text-align: center;
      padding: -10px 5px;
      background: linear-gradient(180deg, #e9fbfa 0%, #ffffff 100%);
      position: relative;
      overflow: hidden;
    }
    .hero-logo {
      width: 400px;
      height: 400px;
      object-fit: contain;
      margin-bottom: 0;
      animation: float 3s ease-in-out infinite;
    }
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: 800;
      color: #004aad;
    }
    .hero p {
      font-size: 1.3rem;
      color: #333;
      margin-bottom: 30px;
    }
    .btn-success {
      background-color: #0cc178;
      border: none;
      font-weight: 600;
      transition: transform 0.3s, background 0.3s;
    }
    .btn-success:hover {
      background-color: #00a868;
      transform: scale(1.05);
    }
    .card {
      border: none;
      border-radius: 20px;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .features {
      background: linear-gradient(180deg, #e7fefc 0%, #ffffff 100%);
    }
    .happy-card {
      border: none;
      border-radius: 25px;
      background-color: #ffffff;
      box-shadow: 0 6px 20px rgba(0, 200, 180, 0.15);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .happy-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 25px rgba(0, 150, 130, 0.3);
    }
    .happy-card .emoji {
      font-size: 40px;
      margin-bottom: 10px;
    }
    .bounce-btn {
      background-color: #00c79c;
      border: none;
      font-weight: 600;
      padding: 15px 40px;
      border-radius: 50px;
      animation: bounce 2s infinite;
      transition: all 0.3s;
    }
    .bounce-btn:hover {
      background-color: #00a67f;
      transform: scale(1.05);
    }
    @keyframes bounce {
      0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
      40% { transform: translateY(-8px); }
      60% { transform: translateY(-4px); }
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
    footer {
      background-color: #5dc0b6;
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
          <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="faq.php">FAQ</a></li>
          <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="add_appointment.php">Appointment</a></li>
          <li class="nav-item"><a class="btn btn-outline-light ms-lg-3 px-3" href="admin_login.php">Admin</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <header class="hero">
    <img src="logo.png" alt="SmileBright Logo" class="hero-logo">
    <h1>Welcome to SmileBright!</h1>
    <p>Gentle dental care for your little ones 🦷💙</p>
  </header>

  <!-- Features -->
  <section class="py-5 features">
    <div class="container">
      <h2 class="text-center fw-bold mb-5 text-primary">Why Kids Love Us 💖</h2>
      <div class="row g-4">
        <?php
        // Example: You can later load features from a database
        $features = [
          ["emoji" => "🧑‍⚕️", "title" => "Friendly Dentists", "desc" => "Our team is gentle, patient, and full of smiles!"],
          ["emoji" => "🎈", "title" => "Fun Environment", "desc" => "Colorful rooms and playful decorations make every visit fun."],
          ["emoji" => "😁", "title" => "Healthy Smiles", "desc" => "We teach great brushing habits for bright, happy teeth!"]
        ];
        foreach ($features as $f) {
          echo "
          <div class='col-md-4'>
            <div class='card happy-card text-center p-3'>
              <div class='card-body'>
                <div class='emoji'>{$f['emoji']}</div>
                <h5 class='card-title'>{$f['title']}</h5>
                <p class='card-text'>{$f['desc']}</p>
              </div>
            </div>
          </div>";
        }
        ?>
      </div>

      <div class="text-center mt-5">
        <a href="add_appointment.php" class="btn btn-success btn-lg bounce-btn">Book Appointment Now!</a>
      </div>
    </div>
  </section>

  <!-- WhatsApp Popup -->
  <div id="contact-popup" class="contact-popup">
    <p>💬 Need help? <a href="https://wa.me/60193202164" target="_blank" class="popup-link">Contact us now on WhatsApp!</a></p>
    <button class="close-popup" onclick="document.getElementById('contact-popup').style.display='none'">×</button>
  </div>

  <footer class="text-white text-center py-4">
    &copy; <?php echo date('Y'); ?> SmileBright Kids Dental. All Rights Reserved.
  </footer>

  <script>
    setTimeout(() => {
      document.getElementById('contact-popup').style.display = 'block';
    }, 3000);
  </script>

  <script>
  document.addEventListener("DOMContentLoaded", () => {
    const currentPage = window.location.pathname.split("/").pop();
    document.querySelectorAll(".nav-link").forEach(link => {
      if (link.getAttribute("href") === currentPage) {
        link.classList.add("active");
      }
    });
  });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
