<?php
include '../api/db.php'; // Your db.php file for MySQL connection

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $service = trim($_POST['service']);
    $date = $_POST['date'];
    $time = $_POST['time'];
    $created_by = 'humaira'; // assign this frontend identity

    if (empty($name) || empty($email) || empty($phone) || empty($service) || empty($date) || empty($time)) {
        $error = "❌ All fields are required!";
    } else {
        $stmt = $conn->prepare("INSERT INTO appointments (name, email, phone, service, date, time, status, created_by) VALUES (?, ?, ?, ?, ?, ?, 'Pending', ?)");
        $stmt->bind_param("sssssss", $name, $email, $phone, $service, $date, $time, $created_by);

        if ($stmt->execute()) {
            $success = "✅ Appointment added successfully!";
        } else {
            $error = "❌ Failed to add appointment!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Appointment - SmileBright</title>
  <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/minty/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <style>
    .navbar { padding-top: 6px !important; padding-bottom: 6px !important; background-color: #5dc0b6 !important; border-radius: 0 0 15px 15px; box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1); }
    .navbar-brand { font-size: 1.3rem; }
    .navbar-nav .nav-link { font-size: 0.95rem; padding: 6px 12px !important; }

    .hero-appointment { text-align: center; padding: 70px 20px 30px; background: linear-gradient(180deg, #e9fbfa 0%, #ffffff 100%); }
    .hero-appointment h1 { font-size: 2.8rem; font-weight: 800; color: #004aad; margin-bottom: 10px; }
    .hero-appointment p { font-size: 1.1rem; color: #333; max-width: 700px; margin: 0 auto; }

    .appointment-card { max-width: 600px; margin: 40px auto; background-color: #ffffff; border-radius: 1rem; box-shadow: 0 4px 10px rgba(0,0,0,0.1); padding: 30px; }

    .btn-success { background-color: #28c76f; border: none; padding: 12px 35px; border-radius: 50px; font-size: 1.1rem; transition: all 0.3s ease; }
    .btn-success:hover { background-color: #20b765; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(32, 183, 101, 0.4); }

    footer { background-color: #5dc0b6; }
    .nav-link.active { font-weight: bold; color: #fff !important; }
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
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="faq.php">FAQ</a></li>
          <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link active" href="add_appointment.php">Appointment</a></li>
          <li class="nav-item"><a class="btn btn-outline-light ms-lg-3 px-3" href="admin_login.php">Admin</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-appointment">
    <h1>Add New Appointment</h1>
    <p>Schedule your child’s next visit with our friendly dental team.</p>
  </section>

  <!-- Appointment Form -->
  <div class="appointment-card">

    <?php if($error): ?>
      <div class="alert alert-danger text-center"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if($success): ?>
      <div class="alert alert-success text-center"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="mb-3">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" class="form-control" name="name" placeholder="Enter full name" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" class="form-control" name="email" placeholder="example@email.com" required>
      </div>

      <div class="mb-3">
        <label for="phone" class="form-label">Phone Number</label>
        <input type="tel" class="form-control" name="phone" placeholder="012-3456789" required>
      </div>

      <div class="mb-3">
        <label for="service" class="form-label">Select Service</label>
        <select class="form-select" name="service" required>
          <option value="">-- Select a Service --</option>
          <option>Routine Checkup</option>
          <option>Teeth Cleaning</option>
          <option>Emergency Care</option>
          <option>Orthodontics</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="date" class="form-label">Appointment Date</label>
        <input type="date" class="form-control" name="date" required>
      </div>

      <div class="mb-3">
        <label for="time" class="form-label">Appointment Time</label>
        <input type="time" class="form-control" name="time" required>
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-success btn-lg">Book Appointment</button>
      </div>
    </form>
  </div>

  <footer class="text-white text-center py-4">
    &copy; 2025 SmileBright Kids Dental. All Rights Reserved.
  </footer>

  <script>
document.getElementById("bookingForm").addEventListener("submit", async (e) => {
  e.preventDefault();

  const data = {
    name: document.getElementById("name").value,
    email: document.getElementById("email").value,
    phone: document.getElementById("phone").value,
    service: document.getElementById("service").value,
    date: document.getElementById("date").value,
    time: document.getElementById("time").value
  };

  try {
    const res = await fetch("appointments.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(data)
    });

    const result = await res.json();
    if(res.ok){
      alert("✅ Appointment added successfully!");
      document.getElementById("bookingForm").reset();
      window.location.href = "report.html"; // or admin dashboard
    } else {
      alert("❌ Failed: " + (result.error || "Unknown error"));
    }
  } catch (err) {
    console.error(err);
    alert("⚠️ Cannot connect to server!");
  }
});
</script>

</body>
</html>
