<?php
include 'db.php';

$result = $conn->query("
SELECT students.email, applications.status
FROM applications
JOIN students ON applications.student_id = students.id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Scholarship Report</title>
<style>
@media print {
    button { display: none; }
}
table { width:100%; border-collapse: collapse; }
td,th { border:1px solid black; padding:8px; }
</style>
</head>
<body>

<h2>Scholarship Application Report</h2>

<table>
<tr>
    <th>Email</th>
    <th>Status</th>
</tr>

<?php while($row=$result->fetch_assoc()): ?>
<tr>
    <td><?= $row['email'] ?></td>
    <td><?= strtoupper($row['status']) ?></td>
</tr>
<?php endwhile; ?>
</table>

<br>
<button onclick="window.print()">Print Report</button>

</body>
</html>
