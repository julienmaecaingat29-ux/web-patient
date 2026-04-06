<?php
session_start();
require_once 'rec.php';
$db = new Database();
$con = $db->initConnection();

// Capture session message for modal
$message = $_SESSION['message'] ?? null;
$message_type = $_SESSION['message_type'] ?? 'info';
if ($message) {
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// Fetch all patients
$stmt = $con->prepare("SELECT * FROM patients ORDER BY last_name, first_name");
$stmt->execute();
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patients List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>All Patients</h2>
    <div>
        <a href="index.php" class="btn btn-secondary me-2">Back to Home</a>
        <a href="patients_add.php" class="btn btn-primary">Add New Patient</a>
    </div>
</div>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Middle Name</th>
                <th>Last Name</th>
                <th>Suffix</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Address</th>
                <th>Birthdate</th>
                <th>Gender</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($patients)): ?>
                <tr>
                    <td colspan="11" class="text-center">No patients found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($patients as $patient): ?>
                    <tr>
                        <td><?= $patient['id'] ?></td>
                        <td><?= $patient['first_name'] ?></td>
                        <td><?= $patient['middle_name'] ?></td>
                        <td><?= $patient['last_name'] ?></td>
                        <td><?= $patient['suffix'] ?></td>
                        <td><?= $patient['email'] ?></td>
                        <td><?= $patient['mobile'] ?></td>
                        <td><?= $patient['address'] ?></td>
                        <td><?= $patient['birthdate'] ?></td>
                        <td><?= $patient['gender'] ?></td>
                        <td>
                            <a href="patients_view.php?id=<?= $patient['id'] ?>" class="btn btn-info btn-sm">View</a>
                            <a href="patients_edit.php?id=<?= $patient['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="patients_delete.php?id=<?= $patient['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this patient?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Notification Modal -->
<?php if ($message): ?>
<div class="modal fade" id="feedbackModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-<?= $message_type ?>">
        <h5 class="modal-title">Notification</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body"><?= $message ?></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-<?= $message_type ?>" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    var modal = new bootstrap.Modal(document.getElementById('feedbackModal'));
    modal.show();
</script>
<?php endif; ?>
</body>
</html>