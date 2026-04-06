<?php
session_start();
require_once 'rec.php';
$db = new Database();
$con = $db->initConnection();

$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Fetch patient
$stmt = $con->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    $_SESSION['message'] = "Patient not found";
    $_SESSION['message_type'] = "danger";
    header('Location: patients_admin.php');
    exit;
}

$message = $_SESSION['message'] ?? null;
$message_type = $_SESSION['message_type'] ?? 'info';
if ($message) {
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Patient</h2>
    <a href="patients_admin.php" class="btn btn-secondary mb-3">Back to List</a>

    <form action="patients_handler.php" method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?= $patient['id'] ?>">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" value="<?= $patient['first_name'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Middle Name</label>
                <input type="text" name="middle_name" class="form-control" value="<?= $patient['middle_name'] ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control" value="<?= $patient['last_name'] ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Suffix</label>
                <input type="text" name="suffix" class="form-control" value="<?= $patient['suffix'] ?>">
            </div>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= $patient['email'] ?>">
        </div>

        <div class="mb-3">
            <label>Mobile</label>
            <input type="text" name="mobile" class="form-control" value="<?= $patient['mobile'] ?>">
        </div>

        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control" value="<?= $patient['address'] ?>">
        </div>

        <div class="mb-3">
            <label>Birthdate</label>
            <input type="date" name="birthdate" class="form-control" value="<?= $patient['birthdate'] ?>">
        </div>

        <div class="mb-3">
            <label>Gender</label>
            <select name="gender" class="form-control">
                <option value="Male" <?= $patient['gender']=='Male'?'selected':'' ?>>Male</option>
                <option value="Female" <?= $patient['gender']=='Female'?'selected':'' ?>>Female</option>
                <option value="Other" <?= $patient['gender']=='Other'?'selected':'' ?>>Other</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Patient</button>
    </form>
</div>

<!-- Feedback Modal -->
<div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-<?= $message_type ?>">
        <h5 class="modal-title" id="feedbackModalLabel">Notification</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?= $message ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-<?= $message_type ?>" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    <?php if ($message): ?>
        var modal = new bootstrap.Modal(document.getElementById('feedbackModal'));
        modal.show();
    <?php endif; ?>
});
</script>
</body>
</html>