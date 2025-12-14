<?php
include 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';
require 'phpmailer/Exception.php';

$app_id = $_POST['app_id'];
$status = $_POST['status'];
$email  = $_POST['email'];

$stmt = $conn->prepare("UPDATE applications SET status=? WHERE id=?");
$stmt->bind_param("si", $status, $app_id);
$stmt->execute();

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'yourgmail@gmail.com';
    $mail->Password   = 'your_app_password';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('yourgmail@gmail.com', 'Scholarship Office');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'Scholarship Application Result';

    if ($status == "Accepted") {
        $mail->Body = "
            <h3>Congratulations!</h3>
            <p>Your scholarship application has been <b>ACCEPTED</b>.</p>
            <p>Please wait for further instructions.</p>
        ";
    } else {
        $mail->Body = "
            <h3>Application Update</h3>
            <p>We regret to inform you that your application was <b>REJECTED</b>.</p>
            <p>Thank you for applying.</p>
        ";
    }

    $mail->send();
    header("Location: admin_dashboard.php?msg=updated");

} catch (Exception $e) {
    echo "Email error: {$mail->ErrorInfo}";
}
?>
