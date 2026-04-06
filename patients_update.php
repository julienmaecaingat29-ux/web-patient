<?php
require_once 'Patients_class.php';
$patientClass = getPatient();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header("Location: patients_view.php?error=Invalid patient ID");
    exit;
}

$patient = $patientClass->getById($id);

if (!$patient) {
    header("Location: patients_view.php?error=Patient not found");
    exit;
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
    <a href="patients_view.php" class="btn btn-secondary mb-3">Back to List</a>

    <form action="patients_handler.php" method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?= $patient['id'] ?>">

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" value="<?= $patient['first_name'] ?>" required>
            </div>
            <div class="col-md-4 mb-3">
                <label>Middle Name</label>
                <input type="text" name="middle_name" class="form-control" value="<?= $patient['middle_name'] ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control" value="<?= $patient['last_name'] ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label>Suffix</label>
            <input type="text" name="suffix" class="form-control" value="<?= $patient['suffix'] ?>">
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
            <select name="gender" class="form-control" required>
                <option value="">Select Gender</option>
                <option value="Male" <?= $patient['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $patient['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Patient</button>
    </form>
</div>
</body>
</html>