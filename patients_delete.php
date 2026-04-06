<?php
session_start();
require_once 'rec.php';
$db = new Database();
$con = $db->initConnection();

// Get patient ID from GET or POST
$id = isset($_GET['id']) ? intval($_GET['id']) : (isset($_POST['id']) ? intval($_POST['id']) : 0);

if ($id <= 0) {
    $_SESSION['message'] = "Invalid patient ID";
    $_SESSION['message_type'] = "danger";
    header("Location: patients_admin.php");
    exit;
}

// Delete the patient
$stmt = $con->prepare("DELETE FROM patients WHERE id = ?");
$success = $stmt->execute([$id]);

if ($success) {
    $_SESSION['message'] = "Patient deleted successfully!";
    $_SESSION['message_type'] = "success";
} else {
    $_SESSION['message'] = "Failed to delete patient!";
    $_SESSION['message_type'] = "danger";
}

// Redirect back to the patients list
header("Location: patients_admin.php");
exit;
?>