<?php
session_start();
include '../api/db.php';

// Check admin session
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true){
    header("Location: admin_login.php");
    exit;
}

// Get appointment ID from URL
if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit;
}
$id = intval($_GET['id']);
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? '';
    if (!empty($status)) {
        $stmt = $conn->prepare("UPDATE appointments SET status=? WHERE appointment_id=?");
        $stmt->bind_param("si", $status, $id);
        if ($stmt->execute()) {
            $success = "✅ Appointment updated successfully!";
        } else {
            $error = "❌ Failed to update appointment: " . $stmt->error;
        }
    } else {
        $error = "❌ Status is required!";
    }
}

// Get current appointment data
$stmt = $conn->prepare("SELECT * FROM appointments WHERE appointment_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$appointment = $result->fetch_assoc();

if (!$appointment) {
    header("Location: admin_dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Appointment - SmileBright</title>
<link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/minty/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<style>
.navbar { padding-top: 6px; padding-bottom: 6px; background-color: #5dc0b6; border-radius: 0 0 15px 15px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
.navbar-brand { font-size: 1.3rem; }
.navbar-nav .nav-link { font-size: 0.95rem; padding: 6px 12px; }
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.html">SmileBright</a>
    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="btn btn-outline-light ms-3 px-3" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Update Form -->
<div class="container mt-5">
  <div class="card p-4 shadow" style="max-width: 500px; margin: 0 auto;">
    <h3 class="text-center mb-4 text-primary fw-bold">Update Appointment</h3>

    <?php if($error): ?>
      <div class="alert alert-danger text-center"><?= $error ?></div>
    <?php endif; ?>
    <?php if($success): ?>
      <div class="alert alert-success text-center"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status" id="status" class="form-select" required>
          <?php
          $statuses = ['Pending', 'Confirmed', 'Completed', 'Cancelled'];
          foreach ($statuses as $s) {
              $selected = ($appointment['status'] === $s) ? 'selected' : '';
              echo "<option value='$s' $selected>$s</option>";
          }
          ?>
        </select>
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-success w-100">Update Appointment</button>
      </div>
    </form>
  </div>
</div>

</body>
</html>
