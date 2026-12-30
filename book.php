<?php
require_once 'config/database.php';require_once 'includes/functions.php';require_login();
$id=(int)($_GET['vehicle_id']??$_POST['vehicle_id']??0);$s=$pdo->prepare("SELECT * FROM vehicles WHERE id=? AND status='available'");$s->execute([$id]);$v=$s->fetch();
if(!$v) redirect('cars.php');
$pageTitle='Book '.$v['name'];$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();
$pickup=$_POST['pickup_date']??'';$return=$_POST['return_date']??'';$pt=$_POST['pickup_time']??'';$rt=$_POST['return_time']??'';$location=trim($_POST['pickup_location']??'');
try{
 if(!$pickup||!$return||!$pt||!$rt||!$location) throw new Exception('Please complete all booking fields.');
 $start="$pickup $pt:00";$end="$return $rt:00";
 $startDT=new DateTime($start);$endDT=new DateTime($end);$now=new DateTime();
 if($startDT<$now) throw new Exception('Pickup date and time must be in the future.');
 if($endDT<=$startDT) throw new Exception('Return must be after pickup.');
 $days=max(1,(int)ceil(($endDT->getTimestamp()-$startDT->getTimestamp())/86400));
 $check=$pdo->prepare("SELECT COUNT(*) FROM bookings WHERE vehicle_id=? AND status IN ('pending','confirmed') AND pickup_datetime < ? AND return_datetime > ?");
 $check->execute([$id,$end,$start]);
 if((int)$check->fetchColumn()>0) throw new Exception('This vehicle is already booked for part of your selected period. Please choose different dates.');
 $total=$days*(float)$v['price_per_day'];
 $ins=$pdo->prepare("INSERT INTO bookings(user_id,vehicle_id,pickup_datetime,return_datetime,pickup_location,total_days,total_amount,status) VALUES(?,?,?,?,?,?,?,'pending')");
 $ins->execute([$_SESSION['user']['id'],$id,$start,$end,$location,$days,$total]);
 $_SESSION['flash']=['type'=>'success','message'=>'Booking request submitted. Your booking is pending admin approval.'];redirect('my-bookings.php');
}catch(Exception $ex){$error=$ex->getMessage();}
}
include 'includes/header.php';
?>
<section class="auth-section"><div class="booking-card"><div class="booking-vehicle"><img src="<?= e(image_url($v['image'])) ?>" alt=""><div><span class="eyebrow">YOUR SELECTED VEHICLE</span><h2><?= e($v['name']) ?></h2><b><?= money($v['price_per_day']) ?> <small>/ day</small></b></div></div><h1>Plan your booking.</h1><p class="muted">Choose your pickup and return details. Requests are reviewed by our admin.</p><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form-stack"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="vehicle_id" value="<?= (int)$v['id'] ?>"><div class="form-two"><label>Pickup date<input type="date" name="pickup_date" min="<?= date('Y-m-d') ?>" required></label><label>Pickup time<input type="time" name="pickup_time" required></label></div><div class="form-two"><label>Return date<input type="date" name="return_date" min="<?= date('Y-m-d') ?>" required></label><label>Return time<input type="time" name="return_time" required></label></div><label>Pickup location<input name="pickup_location" placeholder="e.g. F-10 Markaz, Islamabad" required maxlength="180"></label><div class="hint">The estimated total is calculated using the number of rental days. Final confirmation is subject to admin approval.</div><button class="btn btn-primary full-btn">Submit booking request →</button></form></div></section>
<?php include 'includes/footer.php'; ?>
