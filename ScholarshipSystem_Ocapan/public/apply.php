<?php
require_once __DIR__ . '/../function.php';  
require_user();
$id=(int)$_GET['id'];
$stmt=$pdo->prepare('SELECT * FROM scholarships WHERE id=?');
$stmt->execute([$id]);
$s=$stmt->fetch();
if(!$s){header('Location:index.php');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'){
  $info=trim($_POST['additional_info']);
  $scholarship_id = (int)$_POST['scholarship_id'];
  $user_id = $_SESSION['user_id'];  
  $doc=save_uploaded_document($_FILES['document'],$config);
  $stmt=$pdo->prepare('INSERT INTO applications(user_id,scholarship_id,additional_info,document_path)VALUES(?,?,?,?)');
  $stmt->execute([$_SESSION['user_id'],$s['id'],$info,$doc]);
  header('Location: profile.php');exit;
}
?>
<!doctype html>
<html><head>
<link rel="stylesheet" href="css/style.css">    
<meta charset="utf-8"><title>Apply</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4"><div class="container">
<h2>Apply for <?=e($s['title'])?></h2>
<form method="post" enctype="multipart/form-data">
<textarea name="additional_info" class="form-control mb-2" placeholder="Additional info"></textarea>
<input type="file" name="document" class="form-control mb-2">
<button class="btn btn-success">Submit</button>
</form>
</div></body></html>

