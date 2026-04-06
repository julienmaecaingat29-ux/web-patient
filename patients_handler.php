<?php
session_start();
require_once 'rec.php';
$db = new Database();
$con = $db->initConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? 'create';
    $id = $_POST['id'] ?? '';
    $first_name = $_POST['first_name'] ?? '';
    $middle_name = $_POST['middle_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $suffix = $_POST['suffix'] ?? '';
    $email = $_POST['email'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $address = $_POST['address'] ?? '';
    $birthdate = $_POST['birthdate'] ?? '';
    $gender = $_POST['gender'] ?? '';

    $message = '';
    $type = '';

    if ($action === 'create') {
        if ($first_name === '' || $last_name === '') {
            $message = "Missing required fields";
            $type = 'danger';
        } else {
            $stmt = $con->prepare("
                INSERT INTO patients
                (first_name, middle_name, last_name, suffix, email, mobile, address, birthdate, gender)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $success = $stmt->execute([$first_name, $middle_name, $last_name, $suffix, $email, $mobile, $address, $birthdate, $gender]);
            $message = $success ? "Patient added successfully!" : "Insert failed!";
            $type = $success ? "success" : "danger";
        }
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $type;
        header("Location: patients_add.php");
        exit;
    }

    if ($action === 'update') {
        $stmt = $con->prepare("
            UPDATE patients SET
                first_name=?, middle_name=?, last_name=?, suffix=?, email=?, mobile=?, address=?, birthdate=?, gender=?
            WHERE id=?
        ");
        $success = $stmt->execute([$first_name, $middle_name, $last_name, $suffix, $email, $mobile, $address, $birthdate, $gender, $id]);
        $_SESSION['message'] = $success ? "Patient updated successfully!" : "Update failed!";
        $_SESSION['message_type'] = $success ? "success" : "danger";
        header("Location: patients_admin.php");
        exit;
    }

    if ($action === 'delete') {
        $stmt = $con->prepare("DELETE FROM patients WHERE id=?");
        $success = $stmt->execute([$id]);
        $_SESSION['message'] = $success ? "Patient deleted successfully!" : "Delete failed!";
        $_SESSION['message_type'] = $success ? "success" : "danger";
        header("Location: patients_admin.php");
        exit;
    }
}
?>