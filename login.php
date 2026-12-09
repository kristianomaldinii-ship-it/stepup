<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/partials.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=trim((string)($_POST['email']??'')); $stmt=$pdo->prepare('SELECT * FROM customers WHERE email=?'); $stmt->execute([$email]); $c=$stmt->fetch();
  if($c){$_SESSION['customer']=$c; redirect($_GET['next']??'index.php');} else {$error='Email not found. Please register first.';}
}
$registerSlides=$pdo->query("SELECT name,brand,image FROM shoes WHERE image IS NOT NULL AND image<>'' ORDER BY id")->fetchAll();
$registerSlides=array_values(array_filter($registerSlides,static function(array $slide): bool {
  $imagePath=__DIR__.DIRECTORY_SEPARATOR.str_replace(['/', '\\'],DIRECTORY_SEPARATOR,$slide['image']);
  if(!is_file($imagePath)) return false;
  $dimensions=getimagesize($imagePath);
  return $dimensions!==false&&min($dimensions[0],$dimensions[1])>=350;
}));
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login · StepUp Shoes</title><link rel="stylesheet" href="css/style.css"></head>
<body><div class="auth"><div class="l"><a class="logo" href="index.php"><i><svg viewBox="0 0 32 24"><path d="M3 19h6v-6H3zm10 0h6V8h-6zm10 0h6V3h-6z"/></svg></i><span>STEPUP</span></a><div class="box register-carousel" aria-label="Shoes in the StepUp catalog"><div class="register-carousel-track"><?php foreach($registerSlides as $index=>$slide):?><article class="register-slide" data-slide="<?=$index?>" aria-hidden="<?=$index===0?'false':'true'?>"><img src="<?=h($slide['image'])?>" alt="<?=h($slide['brand'].' '.$slide['name'])?>" <?=($index===0?'':'loading="lazy"')?>><div class="register-slide-caption"><span><?=h($slide['brand'])?></span><b><?=h($slide['name'])?></b></div></article><?php endforeach;?></div><?php if(count($registerSlides)>1):?><button class="register-carousel-arrow prev" type="button" aria-label="Previous shoe" data-carousel-prev>‹</button><button class="register-carousel-arrow next" type="button" aria-label="Next shoe" data-carousel-next>›</button><div class="register-carousel-dots" aria-label="Choose a shoe"><?php foreach($registerSlides as $index=>$slide):?><button type="button" aria-label="Show shoe <?=$index+1?>" aria-current="<?=$index===0?'true':'false'?>" data-carousel-dot="<?=$index?>"></button><?php endforeach;?></div><?php elseif(!$registerSlides):?><div class="register-carousel-empty"><?=shoe_svg('Black')?></div><?php endif;?></div><div><h2>Welcome back.<br>Find your next pair.</h2><p>StepUp shoes for your next move.</p></div></div>
<div class="r"><form method="post"><h1>Sign in</h1><p class="mut" style="margin:6px 0 22px">Enter your registered email.</p><?php if($error):?><div class="alert"><?=h($error)?></div><?php endif;?><div class="mb"><label for="email">Email</label><input class="f" id="email" name="email" type="email" autocomplete="email" required></div><button class="btn pri full" style="padding:16px">Sign in</button><p class="mut" style="text-align:center;margin-top:18px">No account? <a href="<?=isset($_GET['next'])?'register.php?next='.rawurlencode((string)$_GET['next']):'register.php'?>" style="color:var(--or);font-weight:800">Register</a></p></form></div></div><script>
(() => {
  const carousel = document.querySelector('.register-carousel');
  if (!carousel) return;
  const track = carousel.querySelector('.register-carousel-track');
  const slides = Array.from(carousel.querySelectorAll('.register-slide'));
  const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
  if (slides.length < 2) return;
  let active = 0;
  const show = (index) => {
    active = (index + slides.length) % slides.length;
    track.style.transform = `translateX(-${active * carousel.clientWidth}px)`;
    slides.forEach((slide, i) => slide.setAttribute('aria-hidden', String(i !== active)));
    dots.forEach((dot, i) => dot.setAttribute('aria-current', String(i === active)));
  };
  window.addEventListener('resize', () => show(active));
  carousel.querySelector('[data-carousel-prev]').addEventListener('click', () => show(active - 1));
  carousel.querySelector('[data-carousel-next]').addEventListener('click', () => show(active + 1));
  dots.forEach((dot) => dot.addEventListener('click', () => show(Number(dot.dataset.carouselDot))));
  let touchStart = null;
  carousel.addEventListener('touchstart', (event) => { touchStart = event.changedTouches[0].clientX; }, { passive: true });
  carousel.addEventListener('touchend', (event) => {
    if (touchStart === null) return;
    const distance = event.changedTouches[0].clientX - touchStart;
    if (Math.abs(distance) > 40) show(active + (distance < 0 ? 1 : -1));
    touchStart = null;
  }, { passive: true });
})();
</script></body></html>
