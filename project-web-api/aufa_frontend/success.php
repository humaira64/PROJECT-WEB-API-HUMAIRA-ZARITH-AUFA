<?php
// Optional: show success message dynamically after booking form submission
// Example usage: success.php?name=Hana
$name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Success - Moshi Dental Clinic</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    :root {
      --green: #0056b3;
      --pink: #d4e7f8;
    }
    body {
      background-color: var(--pink);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      font-family: 'Poppins', sans-serif;
      color: var(--green);
      margin: 0;
    }
    .card {
      background: #ffffff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.1);
      text-align: center;
      animation: fadeIn 0.8s ease;
      max-width: 450px;
      width: 90%;
    }
    h1 {
      font-size: 1.8rem;
      color: var(--green);
      margin-bottom: 10px;
    }
    p {
      font-size: 1rem;
      color: #555;
    }
    a.btn {
      display: inline-block;
      margin-top: 20px;
      background: var(--green);
      color: white;
      padding: 10px 20px;
      border-radius: 8px;
      text-decoration: none;
      transition: 0.3s;
    }
    a.btn:hover {
      background: #00448a;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <div class="card">
    <h1>Appointment Booked!</h1>
    <?php if ($name): ?>
      <p>Thank you, <strong><?= $name ?></strong>, for choosing <strong>Moshi Dental Clinic</strong>.</p>
    <?php else: ?>
      <p>Thank you for choosing <strong>Moshi Dental Clinic</strong>.</p>
    <?php endif; ?>
    <p>Your appointment has been successfully recorded.</p>
    <p style="font-size:0.9rem; color:#777;">Our team will confirm your booking soon via email or phone.</p>

    <a class="btn" href="index.php" style="background:#00448a; margin-left:8px;">Return to Home</a>
  </div>

  <script>
    // Trigger popup automatically when page opens
    Swal.fire({
      title: "Appointment Confirmed!",
      text: "Your booking has been successfully submitted.",
      icon: "success",
      confirmButtonColor: "#516345",
      background: "#ffffff",
      color: "#333333",
      showClass: { popup: 'animate__animated animate__fadeInDown' },
      hideClass: { popup: 'animate__animated animate__fadeOutUp' }
    });
  </script>

</body>
</html>
