<?php
require_once 'config/database.php'; require_once 'includes/functions.php';
$pageTitle='Home';
$featured=$pdo->query("SELECT * FROM vehicles WHERE status='available' ORDER BY id DESC LIMIT 3")->fetchAll();
include 'includes/header.php';
?>
<section class="hero">
 <div class="hero-shade"></div><div class="container hero-content">
  <span class="eyebrow light">MOVE FREELY WITH DRIVE EASE</span>
  <h1>Your next journey<br><em>starts here.</em></h1>
  <p>Find the right ride for your plans. Choose from our cars and bikes, book ahead, and travel on your schedule.</p>
  <div class="hero-actions"><a class="btn btn-primary" href="cars.php">Explore vehicles <span>↗</span></a><a class="btn btn-ghost" href="#how-it-works">How it works</a></div>
 </div>
 <div class="hero-note"><span class="note-line"></span> THE ROAD IS YOURS</div>
</section>
<section class="search-band"><div class="container search-card">
 <div><span class="eyebrow">START PLANNING</span><h2>What are you looking for?</h2></div>
 <form action="search.php" method="get" class="quick-search">
  <label>Vehicle type<select name="type"><option value="">All vehicles</option><option value="car">Cars</option><option value="bike">Bikes</option></select></label>
  <label>Pickup date<input type="date" name="pickup_date" min="<?= date('Y-m-d') ?>"></label>
  <button class="btn btn-dark" type="submit">Find a ride →</button>
 </form>
</div></section>
<section class="section"><div class="container">
 <div class="section-heading"><div><span class="eyebrow">THE DRIVE EASE COLLECTION</span><h2>Choose your kind of ride.</h2></div><p>From everyday comfort to two-wheel freedom, find a vehicle that fits your journey.</p></div>
 <div class="category-grid">
  <a class="category-card car-category" href="cars.php"><div><span>01 / FOUR WHEELS</span><h3>Cars</h3><p>Comfort for every destination.</p><b>Explore cars ↗</b></div><div class="category-art">🚘</div></a>
  <a class="category-card bike-category" href="bikes.php"><div><span>02 / TWO WHEELS</span><h3>Bikes</h3><p>Take the open road your way.</p><b>Explore bikes ↗</b></div><div class="category-art">🏍</div></a>
 </div>
</div></section>
<section class="section soft-section"><div class="container">
 <div class="section-heading"><div><span class="eyebrow">READY WHEN YOU ARE</span><h2>Featured vehicles.</h2></div><a class="text-link" href="cars.php">View all vehicles ↗</a></div>
 <div class="vehicle-grid">
 <?php foreach($featured as $v): ?>
  <article class="vehicle-card"><img src="<?= e(image_url($v['image'])) ?>" alt="<?= e($v['name']) ?>"><div class="vehicle-info"><div class="vehicle-meta"><span><?= e(ucfirst($v['type'])) ?></span><span><?= e($v['transmission']) ?></span></div><h3><?= e($v['name']) ?></h3><div class="vehicle-bottom"><strong><?= money($v['price_per_day']) ?><small> / day</small></strong><a href="vehicle.php?id=<?= (int)$v['id'] ?>">Details ↗</a></div></div></article>
 <?php endforeach; ?>
 </div>
</div></section>
<section class="section" id="how-it-works"><div class="container"><div class="section-heading"><div><span class="eyebrow">NO COMPLICATED STEPS</span><h2>Rent in three simple steps.</h2></div></div>
 <div class="steps-grid"><div class="step"><span>01</span><h3>Find your ride</h3><p>Browse our cars and bikes and choose the one that suits your plans.</p></div><div class="step"><span>02</span><h3>Choose your dates</h3><p>Set your pickup and return dates and times. Check the estimated rental cost.</p></div><div class="step"><span>03</span><h3>Confirm your booking</h3><p>Send your request and follow its status from your customer account.</p></div></div>
</div></section>
<?php include 'includes/footer.php'; ?>
