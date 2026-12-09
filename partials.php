<?php
function shoe_svg(string $color = 'Black'): string {
    $colors = ['Orange'=>'#f25c2a','Black'=>'#111827','Olive'=>'#b5bba5','Blue'=>'#2f5aa8','Navy'=>'#1e3a8a','Brown'=>'#7b4a2d','White'=>'#ffffff','Cream'=>'#e8dcc5','Burgundy'=>'#7c2945','Volt'=>'#c4e86b','Cyan'=>'#58c8e8','Pink'=>'#e7bac7','Forest'=>'#164b3b','Grey'=>'#b8bbc0','Brown Black'=>'#59402f','Pink White'=>'#e5c4cf','Grey Black'=>'#676b70','Blue White'=>'#3268a2'];
    $c = $colors[$color] ?? '#6b7280';
    $label = h($color);
    return '<svg viewBox="0 0 220 120" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="'.$label.' shoe">'
        .'<ellipse cx="112" cy="108" rx="88" ry="5" fill="#0002"/><path d="M28 74V52Q28 48 40 46L76 40Q92 36 100 24Q108 10 124 8Q138 12 144 30Q152 44 170 48Q200 54 202 66V74Z" fill="'.$c.'"/>'
        .'<path d="M28 74V52L52 48V74Z" fill="#0003"/><g stroke="#fff" stroke-width="5" stroke-linecap="round" opacity=".85"><path d="M96 38l22 20M108 30l22 20M120 24l20 18"/></g>'
        .'<path d="M72 64Q112 56 162 68" stroke="#fffe" stroke-width="5" fill="none" stroke-linecap="round"/><path d="M26 74H202V88Q202 98 192 98H36Q26 98 26 88Z" fill="#fff" stroke="#d1d5db" stroke-width="3"/></svg>';
}

function shoe_sizes(array $shoe): array {
    $min = (int) ($shoe['size_min'] ?? 39);
    $max = (int) ($shoe['size_max'] ?? 44);
    return $min >= 35 && $max <= 50 && $max >= $min ? range($min, $max) : range(39, 44);
}

function shoe_image_html(array $shoe): string {
    $photos = [
        'Campus Court Classic' => 'assets/shoes/adidas-01.png',
        'Adidas Adizero EVO SL EXO' => 'assets/shoes/adidas-01.png',
        'Samba Street Low' => 'assets/shoes/adidas-02.png',
        'Adidas Samba White' => 'assets/shoes/adidas-02.png',
        'Heritage Suede Low' => 'assets/shoes/adidas-03.png',
        'Adidas Samba OG Sumatra' => 'assets/shoes/adidas-03.png',
        'Aero Sprint Elite' => 'assets/shoes/adidas-04.png',
        'Adidas F50 Messi Elite Firm Ground' => 'assets/shoes/adidas-04.png',
        'New Balance 530' => 'assets/shoes/new-balance-530.png',
        'New Balance 574 Unisex' => 'assets/shoes/new-balance-574.png',
        'New Balance 740 Men' => 'assets/shoes/new-balance-740.png',
        'New Balance 9060 Unisex' => 'assets/shoes/new-balance-9060.png',
        'Superblast 3' => 'assets/shoes/asics-superblast-3.png',
        'Novablast 6 Men' => 'assets/shoes/asics-novablast-6.png',
        'Gel 1130 Trusstic' => 'assets/shoes/asics-gel-1130-trusstic.png',
        'GT-2000 14' => 'assets/shoes/asics-gt-2000-14.png',
        'Speedcat Street' => 'assets/shoes/puma-01.png',
        'Softstep Ballet' => 'assets/shoes/puma-02.png',
        'Street Gum Classic' => 'assets/shoes/puma-03.png',
        'Court Block Low' => 'assets/shoes/nike-01.png',
        'Forest Run Low' => 'assets/shoes/nike-02.png',
        'Pastel Court Low' => 'assets/shoes/nike-03.png',
        'Highline Retro' => 'assets/shoes/nike-04.png',
        'XT-6' => 'assets/shoes/salomon-xt6.png',
        'ACS Pro' => 'assets/shoes/salomon-acs-pro.png',
        'Speedcross 6' => 'assets/shoes/salomon-speedcross-6.png',
    ];
    $name = (string) ($shoe['name'] ?? '');
    $image = '';
    $storedImage = (string) ($shoe['image'] ?? '');
    if (preg_match('~^assets/shoes/[a-z0-9][a-z0-9-]*\.(?:png|jpe?g|webp)$~i', $storedImage)) {
        $imagePath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $storedImage);
        if (is_file($imagePath)) {
            $image = $storedImage;
        }
    }
    if ($image === '') {
        $image = $photos[$name] ?? '';
    }
    if ($image === '') {
        return shoe_svg((string) ($shoe['color'] ?? 'Black'));
    }
    $brand = trim((string) ($shoe['brand'] ?? ''));
    return '<img class="shoe-photo" src="'.h($image).'" alt="'.h(trim($brand.' '.$name)).'" loading="lazy" decoding="async">';
}

function cart_count(PDO $pdo): int {
    $stmt = $pdo->prepare('SELECT COALESCE(SUM(quantity),0) FROM cart_items ci JOIN carts c ON c.id=ci.cart_id WHERE c.session_id=?');
    $stmt->execute([session_id()]);
    return (int) $stmt->fetchColumn();
}

function header_html(PDO $pdo, string $active = 'Home'): void {
    $count = cart_count($pdo);
    $customer = $_SESSION['customer'] ?? null;
    $links = [
        'New & Featured' => ['shoes.php', 'Shoes'],
        'Running' => ['shoes.php?category=Running', 'Running'],
        'Lifestyle' => ['shoes.php?category=Casual', 'Casual'],
        'Formal' => ['shoes.php?category=Formal', 'Formal'],
        'Trail' => ['shoes.php?category=Trail', 'Trail'],
    ];
    $accountLabel = $customer ? explode(' ', trim((string) $customer['name']))[0] : 'Sign in';
    echo '<div class="utility"><div class="wrap"><span>Free delivery on orders over Rp 1.000.000</span><div><a href="shoes.php">Find your fit</a><i></i><a href="register.php">Join StepUp</a><i></i><a href="login.php">'.h($accountLabel).'</a></div></div></div>';
    echo '<header class="top"><div class="wrap">';
    echo '<a class="logo" href="index.php" aria-label="StepUp home"><i aria-hidden="true"><svg viewBox="0 0 32 24"><path d="M3 19h6v-6H3zm10 0h6V8h-6zm10 0h6V3h-6z"/></svg></i><span>STEPUP</span></a>';
    echo '<nav aria-label="Main navigation"><a href="index.php" class="'.($active === 'Home' ? 'on' : '').'">Home</a>';
    foreach ($links as $name => [$url, $section]) {
        $selected = $active === $section || ($active === 'Shoes' && $name === 'New & Featured');
        echo '<a href="'.h($url).'" class="'.($selected ? 'on' : '').'">'.h($name).'</a>';
    }
    echo '</nav><form class="top-search" action="shoes.php"><button type="submit" aria-label="Search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 5 5"></path></svg></button><input name="q" placeholder="Search" aria-label="Search shoes"></form>';
    echo '<div class="r"><a class="bag-link" href="cart.php" aria-label="Shopping bag, '.$count.' items"><span class="bag-icon" aria-hidden="true"></span><span class="bag-label">Bag</span><span class="badge">'.$count.'</span></a>';
    if ($customer) {
        echo '<a class="account-link" href="logout.php" title="Sign out">'.h($accountLabel).'</a>';
    } else {
        echo '<a class="account-link" href="login.php">Sign in</a>';
    }
    echo '</div></div></header>';
    echo '<div class="announcement"><span>MADE FOR YOUR NEXT MOVE</span><a href="shoes.php">Shop the collection <b aria-hidden="true">→</b></a></div>';
}

function steps_html(int $n): string {
    $names = ['Cart','Checkout','Payment','Done'];
    $html = '<div class="steps">';
    foreach ($names as $i => $name) {
        $step = $i + 1;
        if ($i) $html .= '<u></u>';
        $class = $step < $n ? 'ok' : ($step === $n ? 'on' : '');
        $mark = $step < $n ? '✓' : (string) $step;
        $html .= '<span class="'.$class.'" style="display:flex;gap:10px;align-items:center"><b>'.$mark.'</b>'.$name.'</span>';
    }
    return $html . '</div>';
}

function get_cart(PDO $pdo): array {
    $stmt=$pdo->prepare('SELECT id FROM carts WHERE session_id=?');
    $stmt->execute([session_id()]);
    $cart=$stmt->fetch();
    if(!$cart){
        $customer=$_SESSION['customer']['id']??null;
        $stmt=$pdo->prepare('INSERT INTO carts (customer_id,session_id) VALUES (?,?)');
        $stmt->execute([$customer,session_id()]);
        return ['id'=>(int)$pdo->lastInsertId()];
    }
    return $cart;
}
