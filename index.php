<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/partials.php';
$featured = $pdo->query('SELECT * FROM shoes ORDER BY id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Home · StepUp Shoes</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<?php header_html($pdo,'Home'); ?>
<main class="wrap">
  <section class="hero">
    <div class="hero-copy"><span class="tag">STEPUP PERFORMANCE · 2026</span><h1>FIND YOUR<br>FAST.</h1>
      <p>Everyday icons. Race-day energy.<br>Find the pair that moves you forward.</p>
      <div class="hero-actions"><a class="btn dark" href="shoes.php">Shop all shoes <span aria-hidden="true">→</span></a><a class="hero-secondary" href="shoes.php?category=Running">Explore running</a></div>
    </div><div class="hero-visual"><span class="hero-index">01 / STEPUP RUNNING</span><div class="hero-orbit"></div><div class="hero-shoe"><?=isset($featured[0]) ? shoe_image_html($featured[0]) : shoe_svg('Orange')?></div><span class="hero-note">BUILT TO MOVE<br>MADE TO LAST</span><span class="hero-number">S / 01</span></div>
  </section>
  <div class="campaign-ticker" aria-label="StepUp collection highlights"><span>MOVE WITH PURPOSE</span><i>✳</i><span>FIND YOUR PACE</span><i>✳</i><span>TAKE THE LONG WAY</span><i>✳</i><span>MOVE WITH PURPOSE</span></div>
  <div class="sec"><div><p class="eyebrow">THE LATEST</p><h2>Featured shoes</h2></div><div class="chips"><a class="chip on" href="shoes.php">All shoes</a><a class="chip" href="shoes.php?category=Running">Running</a><a class="chip" href="shoes.php?category=Casual">Lifestyle</a><a class="chip" href="shoes.php?category=Formal">Formal</a><a class="chip" href="shoes.php?category=Trail">Trail</a></div></div>
  <div class="grid g4">
  <?php foreach($featured as $s): ?>
    <div class="prod"><a class="im" href="shoes.php?id=<?= (int)$s['id'] ?>"><?=shoe_image_html($s)?></a><?php if((int)$s['stock']==0): ?><span class="tg">Out of stock</span><?php endif; ?>
      <div class="in"><small><?=h($s['brand'])?></small><h3><?=h($s['name'])?></h3><div class="mut"><?=h($s['category'])?> · <?= (int)$s['stock'] ?> in stock</div><div class="pr"><?=rp($s['price'])?></div>
      <?php if((int)$s['stock']==0): ?><button class="btn" disabled>Shoes Unavailable</button><?php else: ?><a class="btn dark" href="shoes.php?id=<?= (int)$s['id'] ?>">Discover shoe <span aria-hidden="true">→</span></a><?php endif; ?></div>
    </div>
  <?php endforeach; ?>
  </div>
  <section class="bottom-cta"><p class="eyebrow">NO FINISH LINE</p><h2>Your next move<br>starts here.</h2><a class="btn dark" href="shoes.php">Find your pair <span aria-hidden="true">→</span></a></section>
  <footer class="store-footer"><a class="logo" href="index.php"><i aria-hidden="true"><svg viewBox="0 0 32 24"><path d="M3 19h6v-6H3zm10 0h6V8h-6zm10 0h6V3h-6z"/></svg></i><span>STEPUP</span></a><div><a href="shoes.php">Shop shoes</a><a href="register.php">Join StepUp</a><a href="admin/index.php">Admin</a></div><p>StepUp · Move your own way.</p></footer>
</main>
</body>
</html>
