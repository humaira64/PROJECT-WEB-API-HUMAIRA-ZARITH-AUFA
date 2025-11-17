<?php
include '../api/db.php'; // include DB

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $created_by = "zarith"; // fixed value
    $status     = "Pending"; // default
    $created_at = date("Y-m-d H:i:s"); // timestamp

    $name     = $_POST['name'] ?? '';
    $email    = $_POST['email'] ?? '';
    $phone    = $_POST['phone'] ?? '';
    $service  = $_POST['service'] ?? '';
    $date     = $_POST['date'] ?? '';
    $time     = $_POST['time'] ?? '';

    // Insert data
    $stmt = $conn->prepare("
        INSERT INTO appointments 
        (created_by, name, email, phone, service, date, time, status, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sssssssss",
        $created_by,
        $name,
        $email,
        $phone,
        $service,
        $date,
        $time,
        $status,
        $created_at
    );

    if ($stmt->execute()) {
        $success = "Your appointment has been submitted successfully!";
    } else {
        $error = "Failed to submit appointment: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Book Appointment - Monster Dental Clinic</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body class="p-4">
  <div class="container">
    <h2>Book Appointment</h2>
    <p>Please fill out the form below and we’ll confirm your appointment via email.</p>

    <?php if (!empty($success)): ?>
      <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form id="appointmentForm" method="POST">

      <div class="mb-3">
        <label>Full Name</label>
        <input name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Email Address</label>
        <input name="email" type="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Phone Number</label>
        <input name="phone" type="text" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Select Service</label>
        <select name="service" class="form-control" required>
          <option value="">-- Choose Service --</option>
          <option>Scaling & Polishing</option>
          <option>Braces Consultation</option>
          <option>Tooth Extraction</option>
          <option>Filling</option>
          <option>Root Canal</option>
          <option>Whitening</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Preferred Date</label>
        <input name="date" type="date" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Preferred Time</label>
        <input name="time" type="time" class="form-control" required>
      </div>

      <button class="btn">Submit</button>
    </form>

    <a href="index.php" class="btn mt-3">← Back Home</a>
  </div>
</body>
</html>
