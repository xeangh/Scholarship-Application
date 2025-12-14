<?php
include 'db.php';
session_start();

$student_id = $_SESSION['student_id'];

$notif = $conn->prepare("
    SELECT * FROM notifications
    WHERE student_id=?
    ORDER BY created_at DESC
");
$notif->bind_param("i", $student_id);
$notif->execute();
$result = $notif->get_result();
?>

<h2>Notifications</h2>

<?php while($row = $result->fetch_assoc()): ?>
    <div style="border:1px solid #ccc;padding:10px;margin-bottom:5px;">
        <p><?php echo $row['message']; ?></p>
        <small><?php echo $row['created_at']; ?></small>
    </div>
<?php endwhile; ?>
