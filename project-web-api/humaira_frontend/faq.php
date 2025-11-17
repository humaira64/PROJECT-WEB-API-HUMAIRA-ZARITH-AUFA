<?php
// faq.php - SmileBright FAQ Page
// (You can add session_start() or includes here later if needed)
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FAQ - SmileBright</title>
  <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/minty/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <style>
    .navbar {
      padding-top: 6px !important;
      padding-bottom: 6px !important;
      border-radius: 0 0 15px 15px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }
    .navbar-brand { font-size: 1.3rem; }
    .navbar-nav .nav-link {
      font-size: 0.95rem;
      padding: 6px 12px !important;
    }
    .hero-faq {
      text-align: center;
      padding: 60px 20px 40px;
      background: linear-gradient(180deg, #e9fbfa 0%, #ffffff 100%);
    }
    .hero-faq h1 {
      font-size: 2.8rem;
      font-weight: 800;
      color: #004aad;
      margin-bottom: 10px;
    }
    .hero-faq p {
      font-size: 1.2rem;
      color: #333;
      max-width: 700px;
      margin: 0 auto;
    }
    .faq-section {
      padding: 60px 20px;
      background-color: #ffffff;
    }
    .accordion-button {
      background-color: #f8fdfd;
      color: #004aad;
      font-weight: 600;
      border-radius: 10px !important;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      margin-bottom: 10px;
    }
    .accordion-button:focus {
      box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
    }
    .accordion-body {
      background-color: #fefefe;
      border-left: 4px solid #00bfa6;
      border-radius: 8px;
      padding: 15px 20px;
      color: #333;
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
    .contact-popup .popup-link:hover { text-decoration: underline; }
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
      background-color: #004aad;
      margin-top: 50px;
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
          <li class="nav-item"><a class="nav-link active" href="faq.php">FAQ</a></li>
          <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="add_appointment.php">Appointment</a></li>
          <li class="nav-item"><a class="btn btn-outline-light ms-lg-3 px-3" href="admin_login.php">Admin</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-faq">
    <div class="container">
      <h1>Frequently Asked Questions</h1>
      <p>We’re here to help you understand your child’s dental journey better 🦷💙</p>
    </div>
  </section>

  <!-- FAQ Section -->
  <section class="faq-section">
    <div class="container">
      <div class="accordion" id="faqAccordion">
        <div class="accordion-item">
          <h2 class="accordion-header" id="faq1">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
              What age can my child start visiting the dentist?
            </button>
          </h2>
          <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Children can start visiting the dentist as early as 1 year old — it helps them get comfortable and build good habits early.
            </div>
          </div>
        </div>

        <div class="accordion-item">
          <h2 class="accordion-header" id="faq2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
              How often should my child have dental check-ups?
            </button>
          </h2>
          <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              We recommend every 6 months for preventive care and early detection of any dental issues.
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Popup -->
  <div id="contact-popup" class="contact-popup">
    <p>💬 Need help? <a href="https://wa.me/60193202164" target="_blank" class="popup-link">Contact us now on WhatsApp!</a></p>
    <button class="close-popup" onclick="document.getElementById('contact-popup').style.display='none'">×</button>
  </div>

  <script>
    setTimeout(() => {
      document.getElementById('contact-popup').style.display = 'block';
    }, 3000);
  </script>

  <footer class="text-white text-center py-4">
    &copy; <?php echo date('Y'); ?> SmileBright Kids Dental. All Rights Reserved.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
