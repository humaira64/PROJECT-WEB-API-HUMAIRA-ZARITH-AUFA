<?php 
session_start();
include '../api/db.php';

// Check login session
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin.php");
    exit;
}

// --- Fetch all appointments created by 'zarith' ---
$appointments = [];
$result = $conn->query("
    SELECT * FROM appointments 
    WHERE created_by='zarith'
    ORDER BY date, time
");
while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

// ------------------ AJAX UPDATE STATUS (FROM MODAL) ------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {

    $id = $_POST['appointment_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE appointments SET status=? WHERE appointment_id=?");
    $stmt->bind_param("si", $status, $id);

    echo $stmt->execute() ? "OK" : "ERROR";
    exit;
}

// ------------------ AJAX ADD APPOINTMENT ------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add_appointment') {

    $name = $_POST['name']; 
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $service = $_POST['service'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    if (!$name || !$email || !$service || !$date || !$time) {
        echo json_encode(['success'=>false,'message'=>'All fields except phone are required']);
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO appointments (name,email,phone,service,date,time,status,created_by) 
        VALUES (?,?,?,?,?,?,?,?)
    ");

    $status = "Pending";
    $created_by = "zarith";

    $stmt->bind_param("ssssssss",$name,$email,$phone,$service,$date,$time,$status,$created_by);

    if ($stmt->execute()) {
        echo json_encode([
            "success"=>true,
            "id"=>$stmt->insert_id
        ]);
    } else {
        echo json_encode(["success"=>false]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - Monster Dental Clinic</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<style>
.btn-delete {
    background-color: #dc3545 !important;
    color: white !important;
    border: none !important;
}
.btn-delete:hover {
    background-color: #bb2d3b !important;
}

.btn-save {
    background-color: #28a745 !important;
    color: white !important;
    border: none !important;
}
.btn-save:hover {
    background-color: #218838 !important;
}

.btn-close-modal {
    background-color: #6c757d !important;
    color: white !important;
    border: none !important;
}
.btn-close-modal:hover {
    background-color: #5a6268 !important;
}
</style>
</head>

<body class="p-4">

<div class="container">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Admin Dashboard</h2>
    <a href="index.php" class="btn btn-outline-dark">Logout</a>
  </div>

  <table class="table table-striped mt-4 text-center">
    <thead class="table-primary">
      <tr>
        <th>#</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Service</th>
        <th>Date</th>
        <th>Time</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>

    <tbody id="appointmentTable">
      <?php if(empty($appointments)): ?>
        <tr><td colspan="9">No appointments found.</td></tr>
      <?php else: ?>
        <?php foreach($appointments as $i=>$a): ?>
        <tr data-id="<?= $a['appointment_id'] ?>">
          <td><?= $i+1 ?></td>
          <td><?= htmlspecialchars($a['name']) ?></td>
          <td><?= htmlspecialchars($a['email']) ?></td>
          <td><?= htmlspecialchars($a['phone'] ?: '-') ?></td>
          <td><?= htmlspecialchars($a['service']) ?></td>
          <td><?= htmlspecialchars($a['date']) ?></td>
          <td><?= htmlspecialchars($a['time']) ?></td>
          <td><?= htmlspecialchars($a['status']) ?></td>
          <td>
            <button class="btn btn-sm btn-warning editBtn"
              data-id="<?= $a['appointment_id'] ?>"
              data-status="<?= $a['status'] ?>"
            >Edit</button>

            <button class="btn btn-sm btn-delete delete-btn">Delete</button>
          </td>
        </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="add-box mt-5">
    <h3>Add New Appointment</h3>
    <form id="addAppointmentForm">
      <div class="mb-3">
        <label>Full Name</label>
        <input type="text" id="name" name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Email</label>
        <input type="email" id="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Phone</label>
        <input type="text" id="phone" name="phone" class="form-control">
      </div>

      <div class="mb-3">
        <label>Select Service</label>
        <select id="service" name="service" class="form-control" required>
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
        <label>Date</label>
        <input type="date" id="date" name="date" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Time</label>
        <input type="time" id="time" name="time" class="form-control" required>
      </div>

      <button class="btn btn-primary">Add Appointment</button>
    </form>
  </div>
</div>

<!-- ====== EDIT STATUS MODAL ====== -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content p-3">

      <h4>Edit Status</h4>
      <input type="hidden" id="edit_id">

      <label>Status:</label>
      <select id="edit_status" class="form-select mb-3">
        <option>Pending</option>
        <option>Confirmed</option>
        <option>Completed</option>
        <option>Cancelled</option>
      </select>

      <div class="modal-footer d-flex justify-content-between">
        <button id="saveStatus" type="button" class="btn btn-save">Save</button>
        <button type="button" class="btn btn-close-modal" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ---------- ADD APPOINTMENT ----------
document.getElementById("addAppointmentForm").onsubmit = async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    formData.append("action", "add_appointment");

    const res = await fetch("admin-dashboard.php", {
        method: "POST",
        body: formData
    });

    const data = await res.json();

    if (data.success) {
        alert("✔ Appointment added!");
        location.reload();
    } else {
        alert("❌ Failed to add appointment");
    }
};

// ---------- OPEN EDIT MODAL ----------
document.querySelectorAll(".editBtn").forEach(btn => {
  btn.onclick = function () {
    document.getElementById("edit_id").value = this.dataset.id;
    document.getElementById("edit_status").value = this.dataset.status;

    new bootstrap.Modal(document.getElementById("editModal")).show();
  };
});

// ---------- SAVE STATUS ----------
document.getElementById("saveStatus").onclick = async function() {
    const id = document.getElementById("edit_id").value;
    const status = document.getElementById("edit_status").value;

    const formData = new FormData();
    formData.append("update_status", "1");
    formData.append("appointment_id", id);
    formData.append("status", status);

    const res = await fetch("admin-dashboard.php", { method: "POST", body: formData });
    const text = await res.text();

    if (text === "OK") {
        alert("✔ Status updated!");

        const row = document.querySelector(`tr[data-id='${id}']`);
        row.children[7].textContent = status;

        bootstrap.Modal.getInstance(document.getElementById("editModal")).hide();
    } else {
        alert("❌ Failed to update");
    }
};

// ---------- DELETE ----------
document.querySelectorAll(".delete-btn").forEach(btn => {
  btn.onclick = async function () {
    const row = this.closest("tr");
    const id = row.dataset.id;

    if (!confirm("Delete appointment?")) return;

    const res = await fetch("../api/appointments.php?id="+id, { method:"DELETE" });
    const data = await res.json();

    if(data.success){
      row.remove();
      alert("✔ Deleted!");
    } else alert("❌ Failed");
  };
});
</script>

</body>
</html>
