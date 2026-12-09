<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/partials.php';
$customer=$_SESSION['customer']??null;
if(!$customer) redirect('register.php?next=checkout.php');
$cart=get_cart($pdo);
$stmt=$pdo->prepare('SELECT ci.*,s.name,s.brand,s.image,s.price FROM cart_items ci JOIN shoes s ON s.id=ci.shoe_id WHERE ci.cart_id=?');
$stmt->execute([$cart['id']]);$items=$stmt->fetchAll();
if(!$items) redirect('cart.php');
$couriers=[['JNE Reguler',18000],['SiCepat BEST',26000],['J&T Express',16000]];
$errors=[];$selected=(int)($_POST['courier']??0);$selected=max(0,min(2,$selected));
$recipient=$customer['name'];$phone=$customer['phone'];$address=$customer['address'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $recipient=trim((string)$_POST['recipient']);$phone=trim((string)$_POST['phone']);$address=trim((string)$_POST['address']);
  if($recipient==='')$errors['recipient']='Recipient name is required';
  if(!preg_match('/^\d{10,13}$/',str_replace([' ','-'],'',$phone)))$errors['phone']='Phone must be 10–13 digits';
  if($address==='')$errors['address']='Shipping address is required';
  if(!$errors){
    $subtotal=array_sum(array_map(fn($i)=>(float)$i['price']*(int)$i['quantity'],$items));
    $total=$subtotal+$couriers[$selected][1];
    try{
      $pdo->beginTransaction();
      $stmt=$pdo->prepare('INSERT INTO orders (customer_id,recipient_name,address,phone,courier,shipping_fee,total,status) VALUES (?,?,?,?,?,?,?,\'Pending\')');
      $stmt->execute([$customer['id'],$recipient,$address,$phone,$couriers[$selected][0],$couriers[$selected][1],$total]);
      $orderId=(int)$pdo->lastInsertId();
      $itemStmt=$pdo->prepare('INSERT INTO order_items (order_id,shoe_id,size,color,quantity,price) SELECT ?,shoe_id,size,color,quantity,(SELECT price FROM shoes WHERE id=cart_items.shoe_id) FROM cart_items WHERE cart_id=?');
      $itemStmt->execute([$orderId,$cart['id']]);
      $pdo->prepare('DELETE FROM cart_items WHERE cart_id=?')->execute([$cart['id']]);
      $pdo->commit();
      $_SESSION['current_order']=$orderId;
      redirect('payment.php?order='.$orderId);
    }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();exit('Unable to create order.');}
  }
}
$subtotal=array_sum(array_map(fn($i)=>(float)$i['price']*(int)$i['quantity'],$items));
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Checkout · StepUp Shoes</title><link rel="stylesheet" href="css/style.css"></head><body>
<?php header_html($pdo,'Shoes');?><main class="wrap"><h1 class="pg">Checkout</h1><?=steps_html(2)?><div class="two w">
<form class="card" method="post"><h3 class="mb">Shipping information</h3><div class="row2"><div><label>Recipient name</label><input class="f" name="recipient" value="<?=h($recipient)?>"><div class="err"><?=h($errors['recipient']??'')?></div></div><div><label>Phone</label><input class="f" name="phone" value="<?=h($phone)?>"><div class="err"><?=h($errors['phone']??'')?></div></div></div><div class="mb"><label>Shipping address</label><textarea class="f" name="address" style="min-height:100px"><?=h($address)?></textarea><div class="err"><?=h($errors['address']??'')?></div></div><h3 class="mb" style="margin-top:24px">Courier</h3>
<?php foreach($couriers as $i=>$c):?><label class="opt <?=($i==$selected?'on':'')?>"><input type="radio" name="courier" value="<?=$i?>" <?=$i==$selected?'checked':''?>><div><b><?=h($c[0])?></b></div><b><?=rp($c[1])?></b></label><?php endforeach;?>
<button class="btn pri full" style="padding:16px">Continue to Payment</button></form>
<aside class="card sum"><h3 class="mb">Order summary</h3><?php foreach($items as $i):?><div class="pi s mb"><div class="t"><?=shoe_image_html($i)?></div><div style="flex:1"><b><?=h($i['name'])?></b><div class="mut">Size <?=(int)$i['size']?> · Qty <?=(int)$i['quantity']?></div></div><b><?=rp((float)$i['price']*(int)$i['quantity'])?></b></div><?php endforeach;?><div class="ln"><span>Subtotal</span><b><?=rp($subtotal)?></b></div><div class="ln"><span>Shipping</span><b><?=rp($couriers[$selected][1])?></b></div><div class="tot"><span>Total</span><span><?=rp($subtotal+$couriers[$selected][1])?></span></div></aside>
</div></main></body></html>
