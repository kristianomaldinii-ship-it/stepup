<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/partials.php';
$orderId=(int)($_GET['order']??($_SESSION['current_order']??0));
$stmt=$pdo->prepare('SELECT * FROM orders WHERE id=?');$stmt->execute([$orderId]);$order=$stmt->fetch();
if(!$order) redirect('cart.php');
$stmt=$pdo->prepare('SELECT oi.*,s.name FROM order_items oi JOIN shoes s ON s.id=oi.shoe_id WHERE oi.order_id=?');$stmt->execute([$orderId]);$items=$stmt->fetchAll();
$stmt=$pdo->prepare('SELECT * FROM shipments WHERE order_id=? ORDER BY id DESC LIMIT 1');$stmt->execute([$orderId]);$shipment=$stmt->fetch();
$ok=in_array($order['status'],['Paid','Processing','Shipped','Completed'],true);
$subtotal=array_sum(array_map(fn($i)=>(float)$i['price']*(int)$i['quantity'],$items));
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>E-Receipt · StepUp Shoes</title><link rel="stylesheet" href="css/style.css"></head><body>
<?php header_html($pdo,'Shoes');?><main class="wrap" id="app"><div class="okh"><i><?=$ok?'✓':'…'?></i><div><h1><?=$ok?'Payment successful':'Order received'?></h1><div class="mut">Thank you, <?=h(explode(' ',(string)$order['recipient_name'])[0])?>!</div></div></div><?=steps_html(4)?>
<div class="two w"><div class="card"><div style="display:flex;justify-content:space-between;align-items:center" class="mb"><h3>E-Receipt</h3><span class="st <?=$ok?'g':'y'?>">Status: <?=h($ok?'Successful':$order['status'])?></span></div><div class="row2"><div><span class="mut">Order ID</span><br><b>#ORD-<?=str_pad((string)$orderId,4,'0',STR_PAD_LEFT)?></b></div><div><span class="mut">Order date</span><br><b><?=h(substr((string)$order['created_at'],0,10))?></b></div><div><span class="mut">Customer</span><br><b><?=h($order['recipient_name'])?></b></div><div><span class="mut">Payment method</span><br><b><?=h($order['payment_method']??'-')?></b></div></div>
<table><thead><tr><th>Shoes</th><th>Size</th><th>Qty</th><th>Price</th></tr></thead><tbody><?php foreach($items as $i):?><tr><td><?=h($i['name'])?></td><td><?=(int)$i['size']?></td><td><?=(int)$i['quantity']?></td><td><?=rp((float)$i['price']*(int)$i['quantity'])?></td></tr><?php endforeach;?><tr><td colspan="3" class="mut">Shipping (<?=h($order['courier'])?>)</td><td><?=rp($order['shipping_fee'])?></td></tr></tbody></table><div style="display:flex;justify-content:space-between;font-size:22px;font-weight:800;border-top:2px solid var(--line);margin:8px 0 20px;padding-top:14px"><span>Total paid</span><span><?=rp($order['total'])?></span></div><button class="btn dark" onclick="window.print()">Download Receipt</button> <a class="btn" href="shoes.php">Back to Shop</a></div>
<div class="card"><h3>Shipping &amp; tracking</h3><p class="mut" style="margin:4px 0 0"><?=h($shipment['courier']??$order['courier'])?> · Tracking No. <b style="color:var(--ink)"><?=h($shipment['tracking_number']?:'Not yet assigned')?></b></p><div class="dv"><small>Deliver to</small><?=h($order['address'])?></div></div></div></main></body></html>
