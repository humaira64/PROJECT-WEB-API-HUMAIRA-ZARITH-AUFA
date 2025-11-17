<?php
session_start();

// 🧠 Access Control: Only admin
if (!isset($_SESSION["isAdmin"]) || $_SESSION["isAdmin"] !== true) {
    echo "<script>alert('Access denied! Only admin can view this page.'); window.location.href='login.php';</script>";
    exit();
}

// Connect to DB
include '../api/db.php';

// Fetch only appointments created by Aufa (case-insensitive)
$result = $conn->query("
    SELECT * 
    FROM appointments 
    WHERE LOWER(created_by) = 'aufa' 
    ORDER BY date, time
");

// Store results in array
$appointments = [];
if ($result) {
    while($row = $result->fetch_assoc()){
        $appointments[] = $row;
    }
}

// ---- HANDLE POST REQUESTS (Edit / Delete / Logout) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Edit appointment
    $id     = $_POST['edit_id'] ?? null;
    $service= $_POST['service'] ?? null;
    $date   = $_POST['date'] ?? null;
    $time   = $_POST['time'] ?? null;
    $status = $_POST['status'] ?? null;

    if ($id && $service && $date && $time && $status) {
        $stmt = $conn->prepare("UPDATE appointments SET service=?, date=?, time=?, status=? WHERE appointment_id=?");
        $stmt->bind_param("ssssi", $service, $date, $time, $status, $id);
        if ($stmt->execute()) echo "Updated";
        else echo "Failed to update";
        exit();
    }

    // Delete appointment
    $delete_id = $_POST['delete_id'] ?? null;
    if ($delete_id) {
        $stmt = $conn->prepare("DELETE FROM appointments WHERE appointment_id=?");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) echo "Deleted";
        else echo "Failed to delete";
        exit();
    }

    // Logout
    if (isset($_POST['logout'])) {
        session_destroy();
        header("Location: login.php");
        exit();
    }
}

// ---- FETCH AUFA'S APPOINTMENTS ----
$result = $conn->query("
    SELECT * 
    FROM appointments 
    WHERE LOWER(created_by) = 'aufa'
    ORDER BY date, time
");

$appointments = [];
if ($result) {
    while($row = $result->fetch_assoc()){
        $appointments[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Appointments - Moshi Dental Clinic</title>
<link rel="stylesheet" href="style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
.cards-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 16px; margin-top: 20px; }
.card { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 6px 20px rgba(0,0,0,0.1); }
.card h4 { margin: 0 0 10px 0; color:#0056b3; }
.card p { margin: 4px 0; }
.editBtn, .deleteBtn { margin-top: 10px; padding: 6px 12px; border:none; border-radius:6px; color:white; cursor:pointer; }
.editBtn { background:#0056b3; }
.editBtn:hover { background:#00448a; }
.deleteBtn { background:#b30000; margin-left:8px; }
.deleteBtn:hover { background:#800000; }
.modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center; }
.modal-inner { background:#fff; padding:20px; border-radius:10px; width:300px; }
.row { display:flex; gap:8px; margin-top:8px; }
</style>
</head>

<body>
<header class="site-header">
    <div class="container header-inner">
      <div class="brand">
        <h1>Moshi Dental Clinic</h1>
        <p class="tag">Orthodontics · Braces · Retainers</p>
      </div>

      <form method="POST" style="margin-left:auto;">
        <button type="submit" name="logout" style="
            background:#0056b3; color:white; border:none; padding:8px 14px; border-radius:6px; cursor:pointer;
        ">Logout</button>
      </form>
    </div>
</header>

<main>
<section class="container narrow">
    <h2>Appointments</h2>

    <div id="cards" class="cards-grid">
        <?php if (count($appointments) > 0): ?>
            <?php foreach ($appointments as $row): ?>
                <div class="card">
                    <h4><?= htmlspecialchars($row['name']) ?></h4>
                    <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($row['phone']) ?></p>
                    <p><strong>Service:</strong> <?= htmlspecialchars($row['service']) ?></p>
                    <p><strong>Date:</strong> <?= htmlspecialchars($row['date']) ?></p>
                    <p><strong>Time:</strong> <?= htmlspecialchars($row['time']) ?></p>
                    <p><strong>Status:</strong> <?= htmlspecialchars($row['status']) ?></p>
                    <button class="editBtn"
                        data-id="<?= $row['appointment_id'] ?>"
                        data-service="<?= htmlspecialchars($row['service']) ?>"
                        data-date="<?= $row['date'] ?>"
                        data-time="<?= $row['time'] ?>"
                        data-status="<?= htmlspecialchars($row['status']) ?>"
                    >Edit</button>
                    <button class="deleteBtn" data-id="<?= $row['appointment_id'] ?>">Delete</button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No appointments found for Aufa.</p>
        <?php endif; ?>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal" aria-hidden="true">
        <div class="modal-inner">
            <h3>Edit Appointment</h3>
            <form id="editForm" class="form-card small">
                <input type="hidden" id="edit_id" name="edit_id">
                <label>Service</label>
                <select id="edit_service" name="service">
                    <option value="Braces">Braces</option>
                    <option value="Retainer">Retainer</option>
                    <option value="Consultation">Consultation</option>
                </select>
                <div class="row">
                    <input type="date" id="edit_date" name="date">
                    <input type="time" id="edit_time" name="time">
                </div>
                <label>Status</label>
                <select id="edit_status" name="status">
                    <option>Pending</option>
                    <option>Confirmed</option>
                    <option>Completed</option>
                </select>
                <div class="row" style="justify-content:center; gap:12px; margin-top:12px;">
                    <button type="submit">Save</button>
                    <button type="button" id="cancelEditBtn">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</section>
</main>

<footer class="site-footer">
<div class="container">
  <p>© 2025 Moshi Dental Clinic — All rights reserved</p>
</div>
</footer>

<script src="script.js"></script>
</body>
</html>
