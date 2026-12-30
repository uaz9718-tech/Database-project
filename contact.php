<?php
require_once 'config/database.php';require_once 'includes/functions.php';$pageTitle='Contact us';$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$subject=trim($_POST['subject']??'');$message=trim($_POST['message']??'');
if($name&&filter_var($email,FILTER_VALIDATE_EMAIL)&&$subject&&$message){$q=$pdo->prepare("INSERT INTO messages(name,email,subject,message) VALUES(?,?,?,?)");$q->execute([$name,$email,$subject,$message]);$msg='Your message has been received. Thank you!';}else $msg='Please complete all fields with a valid email.';}
include 'includes/header.php';
?>
<section class="page-hero compact"><div class="container"><span class="eyebrow">WE'RE HERE TO HELP</span><h1>Let's talk.</h1><p>Have a question about a rental? Send our team a message.</p></div></section>
<section class="section"><div class="container contact-layout"><div><h2>Get in touch.</h2><p class="muted">Use the form and our team will be able to review your message from the admin area.</p><p><b>Email</b><br>hello@driveease.test</p><p><b>Location</b><br>Islamabad, Pakistan</p></div><div class="form-panel"><?php if($msg): ?><div class="alert success"><?= e($msg) ?></div><?php endif; ?><form method="post" class="form-stack"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><label>Your name<input name="name" required></label><label>Email<input type="email" name="email" required></label><label>Subject<input name="subject" required></label><label>Message<textarea name="message" rows="5" required></textarea></label><button class="btn btn-primary">Send message →</button></form></div></div></section>
<?php include 'includes/footer.php'; ?>
