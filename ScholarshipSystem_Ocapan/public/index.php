<?php
require_once __DIR__ . '/../function.php';
$stmt=$pdo->query('SELECT * FROM scholarships ORDER BY created_at DESC');
$scholarships=$stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">    
<meta charset="utf-8"><title>Scholarships</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4">
<div class="container">
<div class="d-flex justify-content-between mb-4">
<h2>Available Scholarships</h2>
<div>
<?php if(is_user_logged_in()): ?>
<a href="profile.php" class="btn btn-outline-primary">Profile</a>
<a href="logout.php" class="btn btn-outline-secondary">Logout</a>
<?php else: ?>
<a href="login.php" class="btn btn-primary">Login</a>
<a href="register.php" class="btn btn-secondary">Register</a>
<?php endif; ?>
</div>
</div>
<?php foreach($scholarships as $s): ?>
<div class="card mb-3 p-3">
<h5><?=e($s['title'])?></h5>
<p><?=e($s['description'])?></p>
<p><strong>Deadline:</strong> <?=e($s['deadline'])?></p>
<a href="apply.php?id=<?=$s['id']?>" class="btn btn-success btn-sm">Apply</a>
</div>
<?php endforeach; ?>
</div>
</body>
</html>