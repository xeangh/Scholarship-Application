<?php
require_once __DIR__ . '/../function.php';
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=$_POST['email'];
  $pass=$_POST['password'];
  $stmt=$pdo->prepare('SELECT id,password_hash FROM users WHERE email=?');
  $stmt->execute([$email]);
  $u=$stmt->fetch();
  if($u && password_verify($pass,$u['password_hash'])){
    $_SESSION['user_id']=$u['id'];
    header('Location: index.php');exit;
  } else $errors[]='Invalid credentials.';
}
?>
<!doctype html>
<html><head>
<link rel="stylesheet" href="css/style.css">    
<meta charset="utf-8"><title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4"><div class="container">
<h2>Login</h2>
<?php if($errors): ?><div class="alert alert-danger"><?=implode('<br>',$errors)?></div><?php endif; ?>
<form method="post">
<input name="email" class="form-control mb-2" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<button class="btn btn-primary">Login</button>
</form>
</div></body></html>