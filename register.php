<?php
require_once __DIR__.'/admin/auth.php';
require_once __DIR__.'/partials.php';

$type=(string)($_POST['account_type']??$_GET['type']??'customer');
if(!in_array($type,['customer','admin'],true)) $type='customer';
$errors=[];
$values=['name'=>'','phone'=>'','email'=>'','address'=>''];

if($_SERVER['REQUEST_METHOD']==='POST'){
    if($type==='admin') verify_admin_csrf();

    $values['name']=trim((string)($_POST['name']??''));
    $values['email']=trim((string)($_POST['email']??''));

    if($values['name']==='') $errors['name']='Full name is required';
    if(!filter_var($values['email'],FILTER_VALIDATE_EMAIL)) $errors['email']='Enter a valid email';

    if($type==='admin'){
        $inviteCode=(string)($_POST['invite_code']??'');
        $password=(string)($_POST['password']??'');
        $confirmPassword=(string)($_POST['confirm_password']??'');

        if(!isset($adminInviteCode)||$adminInviteCode==='') $errors['invite_code']='Admin registration is not enabled.';
        elseif(!hash_equals($adminInviteCode,$inviteCode)) $errors['invite_code']='Invalid admin invite code.';
        if(strlen($password)<12) $errors['password']='Password must be at least 12 characters';
        if($password!==$confirmPassword) $errors['confirm_password']='Passwords do not match';

        if(!$errors){
            $stmt=$pdo->prepare('SELECT id FROM admin_users WHERE email=?');
            $stmt->execute([$values['email']]);
            if($stmt->fetch()) $errors['email']='Admin email is already registered';
        }

        if(!$errors){
            $stmt=$pdo->prepare('INSERT INTO admin_users (name,email,password_hash) VALUES (?,?,?)');
            $stmt->execute([$values['name'],$values['email'],password_hash($password,PASSWORD_DEFAULT)]);
            redirect('admin/login.php?created=1');
        }
    }else{
        $values['phone']=trim((string)($_POST['phone']??''));
        $values['address']=trim((string)($_POST['address']??''));
        if(!preg_match('/^\d{10,13}$/',str_replace([' ','-'],'',$values['phone']))) $errors['phone']='Phone must be 10–13 digits';
        if($values['address']==='') $errors['address']='Address is required';

        if(!$errors){
            $stmt=$pdo->prepare('SELECT id FROM customers WHERE email=?');
            $stmt->execute([$values['email']]);
            if($stmt->fetch()) $errors['email']='Email is already registered';
        }

        if(!$errors){
            $stmt=$pdo->prepare('INSERT INTO customers (name,address,email,phone) VALUES (?,?,?,?)');
            $stmt->execute([$values['name'],$values['address'],$values['email'],$values['phone']]);
            $id=(int)$pdo->lastInsertId();
            $_SESSION['customer']=['id'=>$id,'name'=>$values['name'],'address'=>$values['address'],'email'=>$values['email'],'phone'=>$values['phone']];
            redirect($_GET['next']??'index.php');
        }
    }
}

$customerUrl='register.php?type=customer';
if(isset($_GET['next'])) $customerUrl.='&next='.rawurlencode((string)$_GET['next']);
$adminInviteConfigured=isset($adminInviteCode)&&$adminInviteCode!=='';
$registerSlides=$pdo->query("SELECT name,brand,image FROM shoes WHERE image IS NOT NULL AND image<>'' ORDER BY id")->fetchAll();
$registerSlides=array_values(array_filter($registerSlides,static function(array $slide): bool {
    $imagePath=__DIR__.DIRECTORY_SEPARATOR.str_replace(['/', '\\'],DIRECTORY_SEPARATOR,$slide['image']);
    if(!is_file($imagePath)) return false;
    $dimensions=getimagesize($imagePath);
    return $dimensions!==false&&min($dimensions[0],$dimensions[1])>=350;
}));
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=($type==='admin'?'Admin registration':'Register')?> · StepUp Shoes</title><link rel="stylesheet" href="css/style.css"></head>
<body><div class="auth"><div class="l"><a class="logo" href="index.php"><i><svg viewBox="0 0 32 24"><path d="M3 19h6v-6H3zm10 0h6V8h-6zm10 0h6V3h-6z"/></svg></i><span>STEPUP</span></a><div class="box register-carousel" aria-label="Shoes in the StepUp catalog"><div class="register-carousel-track"><?php foreach($registerSlides as $index=>$slide):?><article class="register-slide" data-slide="<?=$index?>" aria-hidden="<?=$index===0?'false':'true'?>"><img src="<?=h($slide['image'])?>" alt="<?=h($slide['brand'].' '.$slide['name'])?>" <?=($index===0?'':'loading="lazy"')?>><div class="register-slide-caption"><span><?=h($slide['brand'])?></span><b><?=h($slide['name'])?></b></div></article><?php endforeach;?></div><?php if(count($registerSlides)>1):?><button class="register-carousel-arrow prev" type="button" aria-label="Previous shoe" data-carousel-prev>‹</button><button class="register-carousel-arrow next" type="button" aria-label="Next shoe" data-carousel-next>›</button><div class="register-carousel-dots" aria-label="Choose a shoe"><?php foreach($registerSlides as $index=>$slide):?><button type="button" aria-label="Show shoe <?=$index+1?>" aria-current="<?=$index===0?'true':'false'?>" data-carousel-dot="<?=$index?>"></button><?php endforeach;?></div><?php elseif(!$registerSlides):?><div class="register-carousel-empty"><?=shoe_svg('Black')?></div><?php endif;?></div><div><h2>Every step starts<br>with the right shoes.</h2><p>Free account · Track every order · Fast checkout</p></div></div>
<div class="r"><form method="post" novalidate><h1><?=$type==='admin'?'Create admin account':'Create your account'?></h1><p class="mut" style="margin:6px 0 18px"><?=$type==='admin'?'Register an administrator account for the StepUp store.':'Register to add shoes to your cart and checkout.'?></p>
<div class="chips" style="margin:0 0 22px" aria-label="Choose account type"><a class="chip <?=$type==='customer'?'on':''?>" href="<?=h($customerUrl)?>">Buyer</a><a class="chip <?=$type==='admin'?'on':''?>" href="register.php?type=admin">Admin</a></div>
<?php if($errors): ?><div class="alert">Please fix the highlighted field and try again.</div><?php endif; ?>
<input type="hidden" name="account_type" value="<?=h($type)?>">
<?php if($type==='admin'): ?>
<?php if(!$adminInviteConfigured): ?><div class="alert">Admin registration is not enabled. Configure the admin invite code in config.php first.</div><?php endif; ?>
<input type="hidden" name="csrf_token" value="<?=h(admin_csrf_token())?>">
<div class="mb"><label for="name">Full name</label><input class="f" id="name" name="name" value="<?=h($values['name'])?>" required><div class="err"><?=h($errors['name']??'')?></div></div>
<div class="mb"><label for="email">Email</label><input class="f" id="email" name="email" type="email" value="<?=h($values['email'])?>" required><div class="err"><?=h($errors['email']??'')?></div></div>
<div class="mb"><label for="invite_code">Admin invite code</label><input class="f" id="invite_code" name="invite_code" type="password" autocomplete="off" required><div class="err"><?=h($errors['invite_code']??'')?></div></div>
<div class="mb"><label for="password">Password (minimum 12 characters)</label><input class="f" id="password" name="password" type="password" minlength="12" autocomplete="new-password" required><div class="err"><?=h($errors['password']??'')?></div></div>
<div class="mb"><label for="confirm_password">Confirm password</label><input class="f" id="confirm_password" name="confirm_password" type="password" minlength="12" autocomplete="new-password" required><div class="err"><?=h($errors['confirm_password']??'')?></div></div>
<button class="btn pri full" style="padding:16px" type="submit" <?=$adminInviteConfigured?'':'disabled'?>>Register Admin</button>
<p class="mut" style="text-align:center;margin-top:18px">Already an admin? <a href="admin/login.php" style="color:var(--or);font-weight:800">Login</a></p>
<?php else: ?>
<div class="row2"><div><label for="name">Full name</label><input class="f" id="name" name="name" value="<?=h($values['name'])?>" required><div class="err"><?=h($errors['name']??'')?></div></div><div><label for="phone">Phone</label><input class="f" id="phone" name="phone" value="<?=h($values['phone'])?>" required><div class="err"><?=h($errors['phone']??'')?></div></div></div>
<div class="mb"><label for="email">Email</label><input class="f" id="email" name="email" type="email" value="<?=h($values['email'])?>" required><div class="err"><?=h($errors['email']??'')?></div></div>
<div class="mb"><label for="address">Address</label><textarea class="f" id="address" name="address" style="min-height:110px" required><?=h($values['address'])?></textarea><div class="err"><?=h($errors['address']??'')?></div></div>
<button class="btn pri full" style="padding:16px" type="submit">Register Account</button><p class="mut" style="text-align:center;margin-top:18px">Already have an account? <a href="login.php" style="color:var(--or);font-weight:800">Login</a></p>
<?php endif; ?>
</form></div></div><script>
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
