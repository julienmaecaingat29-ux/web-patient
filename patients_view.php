<?php
require_once 'Patients_class.php'; 
$patientObj = getPatient();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header("Location: patients_admin.php?error=Invalid patient ID");
    exit;
}

$patient = $patientObj->getById($id);
if (!$patient) {
    header("Location: patients_admin.php?error=Patient not found");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Patient Details</h2>
    <a href="patients_admin.php" class="btn btn-secondary mb-3">Back to List</a>

    <div class="card">
        <div class="card-header bg-primary text-white">
            Patient #<?= $patient['id'] ?>
        </div>
        <div class="card-body">
            <p><strong>First Name:</strong> <?= $patient['first_name'] ?></p>
            <p><strong>Middle Name:</strong> <?= $patient['middle_name'] ?></p>
            <p><strong>Last Name:</strong> <?= $patient['last_name'] ?></p>
            <p><strong>Suffix:</strong> <?= $patient['suffix'] ?></p>
            <p><strong>Email:</strong> <?= $patient['email'] ?></p>
            <p><strong>Mobile:</strong> <?= $patient['mobile'] ?></p>
            <p><strong>Address:</strong> <?= $patient['address'] ?></p>
            <p><strong>Birthdate:</strong> <?= $patient['birthdate'] ?></p>
            <p><strong>Gender:</strong> <?= $patient['gender'] ?></p>
            <p><strong>Created At:</strong> <?= $patient['created_at'] ?></p>
        </div>
    </div>
</div>
</body>
</html>