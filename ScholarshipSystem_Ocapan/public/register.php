<?php
require_once __DIR__ . '/../function.php';
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=filter_var($_POST['email'],FILTER_VALIDATE_EMAIL);
  $pass=$_POST['password'];
  $full=trim($_POST['full_name']);
  $program=trim($_POST['program']);
  $gpa=(float)$_POST['gpa'];
  if(!$email||strlen($pass)<6||!$full)$errors[]='Fill all required fields correctly.';
  if(!$errors){
    $hash=password_hash($pass,PASSWORD_DEFAULT);
    $stmt=$pdo->prepare('INSERT INTO users(email,password_hash,full_name,program,gpa)VALUES(?,?,?,?,?)');
    try{
      $stmt->execute([$email,$hash,$full,$program,$gpa]);
      $_SESSION['user_id']=$pdo->lastInsertId();
      header('Location: index.php');exit;
    }catch(PDOException $e){$errors[]='Email already exists.';}
  }
}
?>
<!doctype html>
<html><head>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="utf-8"><title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="p-4"><div class="container">
<h2>Student Registration</h2>
<?php if($errors): ?><div class="alert alert-danger"><?=implode('<br>',$errors)?></div><?php endif; ?>
<form method="post">
<input name="email" class="form-control mb-2" placeholder="Email" required>
<input name="full_name" class="form-control mb-2" placeholder="Full Name" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<input name="program" class="form-control mb-2" placeholder="Program">
<input name="gpa" class="form-control mb-2" placeholder="GPA" type="number" step="0.01">
<button class="btn btn-primary">Register</button>
</form>
</div></body></html>