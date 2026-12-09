<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/partials.php';
$orderId=(int)($_GET['order']??($_SESSION['current_order']??0));
$stmt=$pdo->prepare('SELECT * FROM orders WHERE id=?');$stmt->execute([$orderId]);$order=$stmt->fetch();
if(!$order)redirect('cart.php');
$itemStmt=$pdo->prepare('SELECT oi.*,s.name FROM order_items oi JOIN shoes s ON s.id=oi.shoe_id WHERE oi.order_id=?');$itemStmt->execute([$orderId]);$items=$itemStmt->fetchAll();
$methods=['Bank Transfer','E-Wallet','Credit / Debit Card','Cash on Delivery'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $method=$methods[(int)($_POST['method']??0)]??$methods[0];$cod=$method==='Cash on Delivery';
  $pdo->beginTransaction();
  $pdo->prepare('INSERT INTO payments (order_id,method,amount,status,paid_at) VALUES (?,?,?,?,?)')->execute([$orderId,$method,$order['total'],$cod?'Pending':'Verified',$cod?null:date('Y-m-d H:i:s')]);
  if(!$cod){foreach($items as $i){$pdo->prepare('UPDATE shoes SET stock=GREATEST(stock-?,0) WHERE id=?')->execute([(int)$i['quantity'],(int)$i['shoe_id']]);}}
  $pdo->prepare("UPDATE orders SET status=?,payment_method=? WHERE id=?")->execute([$cod?'Pending':'Paid',$method,$orderId]);
  $courier=explode(' ',(string)$order['courier'])[0];
  $pdo->prepare('INSERT INTO shipments (order_id,address,courier,tracking_number,status) VALUES (?,?,?,?,\'Waiting\')')->execute([$orderId,$order['address'],$courier,'']);
  $pdo->commit();redirect('receipt.php?order='.$orderId);
}
$subtotal=(float)$order['total']-(float)$order['shipping_fee'];$methodIndex=(int)($_POST['method']??0);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Payment · StepUp Shoes</title><link rel="stylesheet" href="css/style.css"></head><body>
<?php header_html($pdo,'Shoes');?><main class="wrap"><h1 class="pg">Payment</h1><?=steps_html(3)?><form method="post" class="two w"><div class="card"><h3 class="mb">Select payment method</h3>
<?php foreach($methods as $i=>$m):?><label class="opt <?=($i===$methodIndex?'on':'')?>"><input type="radio" name="method" value="<?=$i?>" <?=$i===$methodIndex?'checked':''?>><div><b><?=h($m)?></b></div></label><?php endforeach;?></div>
<aside class="card sum"><h3>Pay for order</h3><p class="mut" style="margin:4px 0 14px">Order #ORD-<?=str_pad((string)$orderId,4,'0',STR_PAD_LEFT)?></p><div class="ln"><span>Subtotal</span><b><?=rp($subtotal)?></b></div><div class="ln"><span>Shipping</span><b><?=rp($order['shipping_fee'])?></b></div><div class="tot"><span>Amount</span><span><?=rp($order['total'])?></span></div><button class="btn pri full" style="padding:16px">Pay Now</button></aside></form></main></body></html>
