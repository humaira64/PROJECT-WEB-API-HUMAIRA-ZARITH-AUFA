<?php
session_start();
include '../api/db.php'; // make sure this points to your db.php

// Check if user is admin
$isAdmin = isset($_SESSION['isAdmin']) && $_SESSION['isAdmin'] === true;

// If the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $phone   = $_POST['phone'] ?? '';
    $service = $_POST['service'] ?? '';
    $date    = $_POST['date'] ?? '';
    $time    = $_POST['time'] ?? '';
    $created_by = 'aufa'; // assign this frontend identity

    // Prepared statement
    $stmt = $conn->prepare("INSERT INTO appointments (name, email, phone, service, date, time, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $email, $phone, $service, $date, $time, $created_by);

    if ($stmt->execute()) {
        echo "<script>
            alert('Appointment booked successfully!');
            window.location.href = 'book.php';
        </script>";
    } else {
        echo "<script>
            alert('Error: " . $stmt->error . "');
        </script>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Book Appointment - Moshi Dental Clinic</title>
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
        <a href="faq.php">FAQ</a>
        <a href="book.php" class="active btn-cta">Book</a>
        <a href="login.php" class="btn-admin">Admin Login</a>
      </nav>
    </div>
  </header>

  <main>
    <section class="form-section">
      <form id="appointmentForm" class="form-card" method="POST" action="book.php">
        <h2>Book Appointment</h2>

        <input type="text" name="name" placeholder="Full name" required>
        <input type="email" name="email" placeholder="Email address" required>
        <input type="text" name="phone" placeholder="Phone number (optional)">
        <select name="service" required>
          <option value="">Select service</option>
          <option value="Braces">Braces</option>
          <option value="Retainer">Retainer</option>
          <option value="Consultation">Consultation</option>
        </select>
        <div class="row">
          <input type="date" name="date" required>
          <input type="time" name="time" required>
        </div>

        <button type="submit">Submit</button>
      </form>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container"><p>© 2025 Moshi Dental Clinic — All rights reserved</p></div>
  </footer>
</body>
</html>
