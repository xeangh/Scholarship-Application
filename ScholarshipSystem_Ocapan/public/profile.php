<?php
require_once __DIR__ . '/../function.php';
require_user();
$user=current_user($pdo);
$stmt=$pdo->prepare('SELECT a.*,s.title FROM applications a JOIN scholarships s ON s.id=a.scholarship_id WHERE a.user_id=?');
$stmt->execute([$user['id']]);
$apps=$stmt->fetchAll();
?>
<!doctype html>
<html><head>
    <link rel="stylesheet" href="css/style.css">
<meta charset="utf-8"><title>Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4"><div class="container">
<h2><?=e($user['full_name'])?>'s Profile</h2>
<p><strong>Program:</strong> <?=e($user['program'])?> | <strong>GPA:</strong> <?=e($user['gpa'])?></p>
<h3>Your Applications</h3>
<?php foreach($apps as $a): ?>
<div class="card p-3 mb-2">
<strong><?=e($a['title'])?></strong> — <?=e($a['status'])?> on <?=e($a['submitted_at'])?>
<?php if($a['document_path']): ?><br><a href="uploads/<?=e($a['document_path'])?>" target="_blank">View Document</a><?php endif; ?>
</div>
<?php endforeach; ?>
</div></body></html>