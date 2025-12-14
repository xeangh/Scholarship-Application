<?php
include 'db.php';

$sid = $_POST['scholarship_id'];
$gpa = $_POST['min_gpa'];
$income = $_POST['income_limit'];

$conn->query("
INSERT INTO scholarship_kpi (scholarship_id, min_gpa, income_limit)
VALUES ($sid,$gpa,$income)
");

header("Location: admin_dashboard.php");
