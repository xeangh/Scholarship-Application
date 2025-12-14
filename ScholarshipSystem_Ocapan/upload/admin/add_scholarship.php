<?php
include 'db.php';

$name = $_POST['name'];
$desc = $_POST['description'];

$conn->query("INSERT INTO scholarships (name, description) VALUES ('$name','$desc')");
header("Location: admin_dashboard.php");