<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/partials.php';
$cart=get_cart($pdo);
if(isset($_POST['update'])){
  $stmt=$pdo->prepare('UPDATE cart_items SET quantity=? WHERE id=? AND cart_id=?');$stmt->execute([max(1,(int)$_POST['quantity']), (int)$_POST['item'],(int)$cart['id']]);
}
if(isset($_POST['remove'])){
  $stmt=$pdo->prepare('DELETE FROM cart_items WHERE id=? AND cart_id=?');$stmt->execute([(int)$_POST['item'],(int)$cart['id']]);
}
$stmt=$pdo->prepare('SELECT ci.*,s.name,s.brand,s.image,s.price,s.stock FROM cart_items ci JOIN shoes s ON s.id=ci.shoe_id WHERE ci.cart_id=?');
$stmt->execute([$cart['id']]);$items=$stmt->fetchAll();
$subtotal=array_sum(array_map(fn($i)=>(float)$i['price']*(int)$i['quantity'],$items));
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Cart · StepUp Shoes</title><link rel="stylesheet" href="css/style.css"></head><body>
<?php header_html($pdo,'Shoes'); ?><main class="wrap"><h1 class="pg">Shopping Cart</h1><?=steps_html(1)?>
<?php if(!$items):?><div class="card" style="text-align:center;padding:50px"><h2>Your cart is empty</h2><p class="mut">Pick a pair you like and it will show up here.</p><a class="btn pri" href="shoes.php">Browse shoes</a></div>
<?php else:?><div class="two"><div class="tw"><table><thead><tr><th>Shoes</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr></thead><tbody>
<?php foreach($items as $i):?><tr><td><div class="pi"><div class="t"><?=shoe_image_html($i)?></div><div><b><?=h($i['name'])?></b><div class="mut">Size <?=(int)$i['size']?> · <?=h($i['color'])?></div></div></div></td><td><?=rp($i['price'])?></td><td><form method="post" class="qty"><input type="hidden" name="item" value="<?=$i['id']?>"><input class="f" style="width:65px;padding:6px" type="number" name="quantity" min="1" max="<?= (int)$i['stock'] ?>" value="<?= (int)$i['quantity'] ?>"><button class="btn sm" name="update">Set</button></form></td><td><b><?=rp((float)$i['price']*(int)$i['quantity'])?></b></td><td><form method="post"><input type="hidden" name="item" value="<?=$i['id']?>"><button class="btn sm dng" name="remove">Remove</button></form></td></tr><?php endforeach;?></tbody></table></div>
<aside class="card sum"><h3 class="mb">Order summary</h3><div class="ln"><span>Items (<?=array_sum(array_column($items,'quantity'))?>)</span><b><?=rp($subtotal)?></b></div><div class="ln"><span>Shipping</span><span>Calculated at checkout</span></div><div class="tot"><span>Total</span><span><?=rp($subtotal)?></span></div><a class="btn pri full mb" href="checkout.php" style="padding:16px">Checkout Order</a><a class="btn full" href="shoes.php">Continue Shopping</a></aside></div><?php endif;?>
</main></body></html>
