<?php
include 'db.php';

$id = $_GET['id'];

$conn->query("UPDATE notifications SET is_read=1 WHERE id=$id");

header("Location: student_notifications.php");
