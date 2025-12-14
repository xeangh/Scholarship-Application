<?php
require_once __DIR__ . '/init.php';

function is_user_logged_in(){return !empty($_SESSION['user_id']);}
function is_admin_logged_in(){return !empty($_SESSION['admin_id']);}

function require_user(){
  if(!is_user_logged_in()){header('Location: login.php');exit;}
}
function require_admin() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: /upload/admin/login.php');
        exit;
    }
}
function current_user($pdo){
  if(!is_user_logged_in())return null;
  $stmt=$pdo->prepare('SELECT * FROM users WHERE id=?');
  $stmt->execute([$_SESSION['user_id']]);
  return $stmt->fetch();
}
function save_uploaded_document($file,$config){
  if(empty($file)||$file['error']!==UPLOAD_ERR_OK)return null;
  $allowed=['application/pdf','image/jpeg','image/png'];
  if(!in_array($file['type'],$allowed))return null;
  $upload_dir=$config['upload_dir'];
  if(!is_dir($upload_dir))mkdir($upload_dir,0755,true);
  $name=uniqid().'-'.basename($file['name']);
  $target=$upload_dir.'/'.$name;
  move_uploaded_file($file['tmp_name'],$target);
  return $name;
}
?>