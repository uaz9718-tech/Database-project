<?php
require_once 'config/database.php';require_once 'includes/functions.php';require_login();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$id=(int)($_POST['booking_id']??0);
$q=$pdo->prepare("UPDATE bookings SET status='cancelled' WHERE id=? AND user_id=? AND status IN ('pending','confirmed') AND pickup_datetime > NOW()");
$q->execute([$id,$_SESSION['user']['id']]);$_SESSION['flash']=['type'=>$q->rowCount()?'success':'error','message'=>$q->rowCount()?'Booking cancelled.':'This booking can no longer be cancelled.'];redirect('my-bookings.php');}
$pageTitle='My bookings';$q=$pdo->prepare("SELECT b.*,v.name AS vehicle_name,v.type,v.image FROM bookings b JOIN vehicles v ON b.vehicle_id=v.id WHERE b.user_id=? ORDER BY b.created_at DESC");$q->execute([$_SESSION['user']['id']]);$rows=$q->fetchAll();
include 'includes/header.php';
?>
<section class="page-hero compact"><div class="container"><span class="eyebrow">YOUR DRIVE EASE ACCOUNT</span><h1>My bookings.</h1><p>Hi <?= e($_SESSION['user']['name']) ?>, here are your reservations.</p></div></section>
<section class="section"><div class="container"><?php if(!$rows): ?><div class="empty-state"><h2>No bookings yet.</h2><p>When you book a vehicle, it will appear here.</p><a class="btn btn-primary" href="cars.php">Explore vehicles</a></div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Vehicle</th><th>Pickup</th><th>Return</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach($rows as $b): ?><tr><td><b><?= e($b['vehicle_name']) ?></b><small><?= e(ucfirst($b['type'])) ?> · #<?= (int)$b['id'] ?></small></td><td><?= e(date('d M Y, h:i A',strtotime($b['pickup_datetime']))) ?></td><td><?= e(date('d M Y, h:i A',strtotime($b['return_datetime']))) ?></td><td><?= money($b['total_amount']) ?></td><td><span class="status <?= e($b['status']) ?>"><?= e(ucfirst($b['status'])) ?></span></td><td><?php if(in_array($b['status'],['pending','confirmed']) && strtotime($b['pickup_datetime'])>time()): ?><form method="post" onsubmit="return confirm('Cancel this booking?')"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>"><button class="btn-small danger">Cancel</button></form><?php else: ?>—<?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></div></section>
<?php include 'includes/footer.php'; ?>
