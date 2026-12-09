<?php
require_once __DIR__.'/config.php';
require_once __DIR__.'/partials.php';
$id=(int)($_GET['id']??0);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Shoes · StepUp Shoes</title><link rel="stylesheet" href="css/style.css"></head><body>
<?php header_html($pdo,'Shoes'); ?><main class="wrap">
<?php if($id): $stmt=$pdo->prepare('SELECT * FROM shoes WHERE id=?');$stmt->execute([$id]);$s=$stmt->fetch(); if(!$s): ?>
<h1 class="pg">Shoes not found</h1><a class="btn" href="shoes.php">Back to shoes</a>
<?php else:
  if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['add'])){
    if((int)$s['stock']>0){
      $size=(int)($_POST['size']??$s['size']);
      if(!in_array($size,shoe_sizes($s),true)){http_response_code(400);exit('Selected shoe size is not available.');}
      $color=trim((string)($_POST['color']??$s['color']));$qty=max(1,min((int)$s['stock'],(int)($_POST['quantity']??1)));
      $cart=get_cart($pdo);
      $stmt=$pdo->prepare('SELECT id,quantity FROM cart_items WHERE cart_id=? AND shoe_id=? AND size=? AND color=?');
      $stmt->execute([$cart['id'],$id,$size,$color]);$item=$stmt->fetch();
      if($item){$qty=min((int)$s['stock'],(int)$item['quantity']+$qty);$stmt=$pdo->prepare('UPDATE cart_items SET quantity=? WHERE id=?');$stmt->execute([$qty,$item['id']]);}
      else{$stmt=$pdo->prepare('INSERT INTO cart_items (cart_id,shoe_id,size,color,quantity) VALUES (?,?,?,?,?)');$stmt->execute([$cart['id'],$id,$size,$color,$qty]);}
      redirect('cart.php');
    }
  }
  $colors=array_filter(array_map('trim',explode(',',(string)$s['colors'])));
?>
<div class="crumb">Shoes › <?=h($s['category'])?> › <b><?=h($s['name'])?></b></div><div class="det">
<div><div class="big"><?=shoe_image_html($s)?></div></div>
<div><small class="mut" style="font-weight:800;letter-spacing:.06em;text-transform:uppercase"><?=h($s['brand'])?></small><h1><?=h($s['name'])?></h1><div class="price"><?=rp($s['price'])?></div>
<span class="stk <?=((int)$s['stock']?'':'no')?>"><?=((int)$s['stock']?'In stock · '.(int)$s['stock'].' pairs left':'Shoes Unavailable')?></span><p class="mut" style="max-width:520px"><?=h($s['description'])?></p>
<form method="post"><label>Color</label><select class="f mb" name="color"><?php foreach($colors as $c):?><option <?=($c===$s['color']?'selected':'')?>><?=h($c)?></option><?php endforeach;?></select>
<label>Size (EU)</label><select class="f mb" name="size"><?php foreach(shoe_sizes($s) as $size):?><option <?=((int)$s['size']===$size?'selected':'')?> <?=((int)$s['stock']?'':'disabled')?>><?=$size?></option><?php endforeach;?></select>
<label>Quantity</label><input class="f mb" type="number" name="quantity" min="1" max="<?=max(1,(int)$s['stock'])?>" value="1">
<button class="btn pri" name="add" value="1" style="padding:18px 0;width:calc(100% - 66px)" <?=((int)$s['stock']?'':'disabled')?>>Add to Cart</button></form></div></div>
<?php endif; else:
$q=trim((string)($_GET['q']??''));$brand=trim((string)($_GET['brand']??''));$category=trim((string)($_GET['category']??''));if($category==='Boots')$category='Trail';$min=(int)($_GET['min']??0);$max=(int)($_GET['max']??6000000);
$where=[];$params=[];
if($q){$where[]='(name LIKE ? OR brand LIKE ? OR category LIKE ?)';$params[]='%'.$q.'%';$params[]='%'.$q.'%';$params[]='%'.$q.'%';}
if($brand){$where[]='brand=?';$params[]=$brand;}
if($category==='Formal'){$where[]="brand IN ('Adidas','Nike','New Balance')";$where[]="category<>'Football'";}elseif($category){$where[]='category=?';$params[]=$category;}
$where[]='price>=?';$params[]=$min;$where[]='price<=?';$params[]=$max;
$sql='SELECT * FROM shoes'.($where?' WHERE '.implode(' AND ',$where):'').' ORDER BY id';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$rows=$stmt->fetchAll();
$brands=$pdo->query('SELECT DISTINCT brand FROM shoes ORDER BY brand')->fetchAll();
?>
<form class="sbar" method="get"><input name="q" value="<?=h($q)?>" placeholder="Search shoes, brands…"><button class="btn pri" style="padding:14px 32px">Search</button></form>
<div class="lay"><aside class="card"><h3 class="mb">Filters</h3><form method="get"><label>Brand</label><?php foreach($brands as $b):?><label class="ck"><input type="checkbox" name="brand" value="<?=h($b['brand'])?>" <?=($brand===($b['brand'])?'checked':'')?>><?=h($b['brand'])?></label><?php endforeach;?>
<label style="margin-top:18px">Price range (Rp)</label><div class="row2" style="margin-bottom:18px"><input class="f" name="min" type="number" value="<?=$min?>"><input class="f" name="max" type="number" value="<?=$max?>"></div><button class="btn pri full">Search Shoes</button></form></aside>
<section><div class="sec" style="margin-top:0"><h2><?=count($rows)?> result<?=count($rows)==1?'':'s'?></h2></div><div class="grid g3">
<?php foreach($rows as $s):$sizes=shoe_sizes($s);?><div class="prod"><a class="im" href="shoes.php?id=<?=$s['id']?>"><?=shoe_image_html($s)?></a><?php if((int)$s['stock']==0):?><span class="tg">Out of stock</span><?php endif;?><div class="in"><small><?=h($s['brand'])?></small><h3><?=h($s['name'])?></h3><div class="mut">Sizes <?=$sizes[0]?>–<?=$sizes[count($sizes)-1]?> · <?=(int)$s['stock']?> in stock</div><div class="pr"><?=rp($s['price'])?></div><?php if((int)$s['stock']==0):?><button class="btn" disabled>Shoes Unavailable</button><?php else:?><a class="btn dark" href="shoes.php?id=<?=$s['id']?>">View Shoes</a><?php endif;?></div></div><?php endforeach;?>
</div></section></div>
<?php endif; ?></main></body></html>
