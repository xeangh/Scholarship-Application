<?php
include 'db.php';
include 'email_config.php';

$id = $_GET['id'];
$status = $_GET['status'];

$update = $conn->prepare("UPDATE applications SET status=? WHERE id=?");
$update->bind_param("si", $status, $id);
$update->execute();

$getEmail = $conn->prepare("
    SELECT students.email 
    FROM applications 
    JOIN students ON applications.student_id = students.id 
    WHERE applications.id=?
");
$getEmail->bind_param("i", $id);
$getEmail->execute();
$result = $getEmail->get_result();
$row = $result->fetch_assoc();

$email = $row['email'];

if ($status == 'accepted') {
    $subject = "Scholarship Application Accepted";
    $message = "
        <h3>Congratulations!</h3>
        <p>Your scholarship application has been <strong>approved</strong>.</p>
    ";
} else {
    $subject = "Scholarship Application Result";
    $message = "
        <h3>Application Update</h3>
        <p>We regret to inform you that your scholarship application was <strong>not approved</strong>.</p>
    ";
}

sendEmail($email, $subject, $message);

header("Location: admin_dashboard.php");
