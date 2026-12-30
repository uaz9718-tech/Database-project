<?php
require_once 'config/database.php'; require_once 'includes/functions.php';
if(is_logged_in()) redirect('index.php');
$pageTitle='Login';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$email=trim($_POST['email']??'');$password=$_POST['password']??'';
$q=$pdo->prepare("SELECT * FROM users WHERE email=?");$q->execute([$email]);$u=$q->fetch();
if($u && password_verify($password,$u['password'])){session_regenerate_id(true);$_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];redirect($u['role']==='admin'?'admin/index.php':'index.php');}
$error='Email or password is incorrect.';
}
include 'includes/header.php';
?>
<section class="auth-section"><div class="auth-card"><span class="eyebrow">WELCOME BACK</span><h1>Log in to DriveEase.</h1><p class="muted">Manage your bookings and get ready to go.</p><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form-stack"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><label>Email address<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="btn btn-primary full-btn">Log in</button></form><p class="auth-foot">New to DriveEase? <a href="register.php">Create an account</a></p><div class="demo-login"><b>Demo admin</b><br>admin@driveease.test / Admin@123</div></div></section>
<?php include 'includes/footer.php'; ?>
