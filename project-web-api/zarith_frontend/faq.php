<?php
// No backend logic needed for FAQ page yet
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FAQ - Dr. Zarith Dental Care</title>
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
      max-width: 900px;
      background: #fffefb;
      padding: 50px;
      border-radius: 25px;
      box-shadow: 0 8px 20px rgba(112, 141, 129, 0.15);
    }

    h2 {
      color: #708D81;
      font-family: "Playfair Display", serif;
      font-weight: 600;
      text-align: center;
      margin-bottom: 10px;
    }

    .subtitle {
      text-align: center;
      font-style: italic;
      color: #7a6c5d;
      margin-bottom: 40px;
    }

    .faq-item {
      margin-bottom: 20px;
      border-bottom: 1px solid #ddd;
      padding-bottom: 15px;
    }

    .faq-question {
      font-weight: 600;
      font-size: 1.1rem;
      color: #385648;
      cursor: pointer;
      transition: color 0.3s;
    }

    .faq-question:hover {
      color: #8DAA91;
    }

    .faq-answer {
      display: none;
      padding-top: 10px;
      color: #5f5248;
      font-size: 0.95rem;
      line-height: 1.6;
    }

    .back-btn {
      display: block;
      margin: 40px auto 0;
      background: #708D81;
      color: white;
      padding: 10px 22px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 500;
      text-align: center;
      width: fit-content;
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
    <h2>Frequently Asked Questions</h2>
    <p class="subtitle">Find answers to common questions about our dental care services.</p>

    <div class="faq-item">
      <div class="faq-question">🦷 How often should I visit the dentist?</div>
      <div class="faq-answer">We recommend visiting the dentist every 6 months for regular cleaning and check-ups to maintain optimal oral health.</div>
    </div>

    <div class="faq-item">
      <div class="faq-question">✨ Do you provide teeth whitening services?</div>
      <div class="faq-answer">Yes, we offer safe and professional whitening treatments to help you achieve a brighter and confident smile.</div>
    </div>

    <div class="faq-item">
      <div class="faq-question">👶 Do you treat children as well?</div>
      <div class="faq-answer">Absolutely! Our clinic provides gentle and stress-free dental care for children to make their visits comfortable and positive.</div>
    </div>

    <div class="faq-item">
      <div class="faq-question">💳 What payment methods do you accept?</div>
      <div class="faq-answer">We accept cash, debit/credit cards, and e-wallet payments for your convenience.</div>
    </div>

    <div class="faq-item">
      <div class="faq-question">🕒 How can I book an appointment?</div>
      <div class="faq-answer">
        You can book your appointment easily through our 
        <a href="feedback.php" style="color:#708D81; font-weight:500;">Book Appointment</a> page.
      </div>
    </div>

    <a href="index.php" class="back-btn">← Back Home</a>
  </div>

  <script>
    document.querySelectorAll(".faq-question").forEach(item => {
      item.addEventListener("click", () => {
        const answer = item.nextElementSibling;
        answer.style.display = answer.style.display === "block" ? "none" : "block";
      });
    });
  </script>
</body>
</html>
