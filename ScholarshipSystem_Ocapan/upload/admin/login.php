<?php
ob_start();
session_start();
require_once '../../../function.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = $_POST['username'];
  $pass = trim(htmlspecialchars($_POST['password']));

  $query = $pdo->prepare('SELECT id, password_hash FROM admins WHERE username = :username LIMIT 1');
  $query->bindParam(':username', $user);
  $query->execute();
  $a = $query->fetch();

  // Correct verification
  if ($a && password_verify($pass, $a['password_hash'])) {
    $_SESSION['admin_id'] = $a['id'];
    header('Location: dashboard.php');
    exit;
  } else {
    $errors[] = 'Invalid admin credentials.';
  }
}
?>
<!doctype html>
<html>
<head>
<link rel="stylesheet" href="../public/css/style.css">    
<meta charset="utf-8">
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
<h2>Admin Login</h2>

<?php if ($errors): ?>
<div class="alert alert-danger"><?= implode('<br>', $errors) ?></div>
<?php endif; ?>

<form method="post">
<input name="username" class="form-control mb-2" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<button class="btn btn-primary">Login</button>
</form>

</div>
</body>
</html>