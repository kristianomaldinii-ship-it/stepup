<?php
function h(mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
$mysqli = new mysqli('127.0.0.1', 'root', '');
if ($mysqli->connect_error) {
    exit('Cannot connect to MySQL: ' . h($mysqli->connect_error));
}
$sql = file_get_contents(__DIR__ . '/schema.sql');
if (!$mysqli->multi_query($sql)) {
    exit('Schema error: ' . h($mysqli->error));
}
do {
    if ($mysqli->more_results() && !$mysqli->next_result()) {
        exit('Schema error: ' . h($mysqli->error));
    }
} while ($mysqli->more_results());

$pdo = new PDO('mysql:host=127.0.0.1;dbname=stepup_store;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$imageColumn = $pdo->query("SHOW COLUMNS FROM shoes LIKE 'image'")->fetch();
if (!$imageColumn) {
    $pdo->exec('ALTER TABLE shoes ADD image VARCHAR(255) NULL AFTER description');
}
foreach (['size_min' => 'INT NOT NULL DEFAULT 39', 'size_max' => 'INT NOT NULL DEFAULT 44'] as $column => $definition) {
    $sizeColumn = $pdo->query("SHOW COLUMNS FROM shoes LIKE '{$column}'")->fetch();
    if (!$sizeColumn) {
        $pdo->exec("ALTER TABLE shoes ADD {$column} {$definition}");
    }
}

$renameShoe = $pdo->prepare('UPDATE shoes SET name=?,category=?,size=39,size_min=39,size_max=46,price=? WHERE brand=? AND name=?');
$renameShoe->execute(['Adidas Adizero EVO SL EXO', 'Running', 2650000, 'Adidas', 'Campus Court Classic']);
$renameShoe->execute(['Adidas F50 Messi Elite Firm Ground', 'Football', 459000, 'Adidas', 'Aero Sprint Elite']);
$pdo->prepare("UPDATE shoes SET name='Adidas Samba White',price=1299000 WHERE brand='Adidas' AND name='Samba Street Low'")->execute();
$pdo->prepare("UPDATE shoes SET name='Adidas Samba OG Sumatra',price=2299000 WHERE brand='Adidas' AND name='Heritage Suede Low'")->execute();

$shoePhotos = [
    'Adidas Adizero EVO SL EXO' => 'assets/shoes/adidas-01.png',
    'Adidas Samba White' => 'assets/shoes/adidas-02.png',
    'Adidas Samba OG Sumatra' => 'assets/shoes/adidas-03.png',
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

$shoes = [
    ['Adidas Adizero EVO SL EXO', 'Adidas', 'Running', 39, 'Cream', 'Cream,Black', 2650000, 12, 'Lightweight performance running shoe with a responsive, cushioned ride.'],
    ['Adidas Samba White', 'Adidas', 'Casual', 41, 'White', 'White,Black', 1299000, 25, 'A versatile low-profile sneaker made for everyday city wear.'],
    ['Adidas Samba OG Sumatra', 'Adidas', 'Casual', 43, 'Burgundy', 'Burgundy,Black', 2299000, 8, 'A burgundy Samba-inspired classic with a textured upper and grippy sole.'],
    ['Adidas F50 Messi Elite Firm Ground', 'Adidas', 'Football', 39, 'Cyan', 'Cyan,White', 459000, 40, 'Lightweight firm-ground football boot with a close, responsive fit.'],
    ['New Balance 530', 'New Balance', 'Casual', 39, 'White', 'White,Black,Black/White,Brown/White', 1899000, 10, 'New Balance 530 lifestyle sneaker. Available in white, black, black/white, and brown/white.'],
    ['New Balance 574 Unisex', 'New Balance', 'Casual', 38, 'Brown/White', 'Brown/White,Blue/White,Stone Pink/White', 800000, 10, 'Unisex New Balance 574. Available in brown/white, blue/white, and stone pink/white.'],
    ['New Balance 740 Men', 'New Balance', 'Casual', 38, 'White', 'White,Brown/White,Black,Blue/Grey/White', 1899000, 15, "Men's New Balance 740. Available in white, brown/white, black, and blue/grey/white."],
    ['New Balance 9060 Unisex', 'New Balance', 'Casual', 38, 'Grey/White', 'Grey/White,White,Full Black,Black/White,Brown/White', 1820000, 6, 'Unisex New Balance 9060. Available in grey/white, white, full black, black/white, and brown/white.'],
    ['Speedcat Street', 'Puma', 'Casual', 42, 'Black', 'Black,Pink', 1099000, 8, 'A sleek low-profile silhouette with a flexible everyday fit.'],
    ['Softstep Ballet', 'Puma', 'Casual', 42, 'Pink', 'Pink,Black', 1350000, 5, 'A light, easy-wearing casual shoe with a soft padded upper.'],
    ['Street Gum Classic', 'Puma', 'Casual', 41, 'Orange', 'Orange,Black', 799000, 16, 'A casual suede-inspired trainer with a contrast gum-style outsole.'],
    ['Court Block Low', 'Nike', 'Casual', 42, 'Orange', 'Orange,White', 1199000, 14, 'A bold court-inspired low top with layered panels and everyday cushioning.'],
    ['Forest Run Low', 'Nike', 'Casual', 43, 'Forest', 'Forest,White', 1299000, 10, 'A clean retro court profile in deep green and crisp neutral tones.'],
    ['Pastel Court Low', 'Nike', 'Casual', 40, 'Cream', 'Cream,Pink', 1399000, 9, 'A soft-toned casual sneaker with a cushioned collar and comfortable fit.'],
    ['Highline Retro', 'Nike', 'Casual', 44, 'Pink', 'Pink,Black', 1599000, 7, 'A high-top retro silhouette with supportive ankle padding.'],
    ['Fresh Foam Daily', 'New Balance', 'Running', 42, 'Grey', 'Grey,Blue', 1499000, 12, 'A cushioned daily trainer designed for smooth, comfortable miles.'],
    ['Gel Pulse Motion', 'Asics', 'Running', 43, 'Blue', 'Blue,Black', 1399000, 11, 'A stable running shoe with a breathable upper and responsive cushioning.'],
    ['Superblast 3', 'Asics', 'Running', 38, 'Blue', 'Blue,White,Black,Blue/Orange,Black/White', 3399000, 7, 'ASICS Superblast 3 running shoe. Available in blue, white, black, blue/orange, and black/white.'],
    ['Novablast 6 Men', 'Asics', 'Running', 39, 'Black', 'Black,White,White/Black,White/Blue,Full Cyan,White/Brown', 2300000, 5, "Men's ASICS Novablast 6 running shoe with multiple color options."],
    ['Gel 1130 Trusstic', 'Asics', 'Running', 38, 'Full Black', 'Full Black,Black/Grey,Full White,White/Pink', 1700000, 15, 'ASICS Gel 1130 Trusstic running shoe in four color options.'],
    ['GT-2000 14', 'Asics', 'Running', 38, 'Full White', 'Full White,Full Grey,Grey/White,Blue/Orange,Neon Green/White', 2800000, 9, "Men's and women's ASICS GT-2000 14 running shoe."],
    ['XT-6', 'Salomon', 'Trail', 43, 'Black', 'White,Black,Brown', 3899000, 6, 'A technical trail shoe with a supportive fit and durable grip.'],
    ['ACS Pro', 'Salomon', 'Trail', 43, 'Black', 'Black,White,Brown Black,Pink White', 4799000, 5, 'A rugged technical outdoor shoe with a protective, stable construction.'],
    ['Speedcross 6', 'Salomon', 'Trail', 43, 'Blue White', 'Black,Grey Black,White,Brown,Blue White', 3499000, 7, 'A trail-running shoe with an aggressive outsole for confident grip.'],
];
$insertShoe = $pdo->prepare('INSERT INTO shoes (name,brand,category,size,color,colors,price,stock,description,image) VALUES (?,?,?,?,?,?,?,?,?,?)');
$updateShoe = $pdo->prepare('UPDATE shoes SET name=?,brand=?,category=?,size=?,color=?,colors=?,price=?,stock=?,description=?,image=? WHERE id=?');
$count = (int) $pdo->query('SELECT COUNT(*) FROM shoes')->fetchColumn();

if ($count === 0) {
    foreach ($shoes as $shoe) {
        $insertShoe->execute(array_merge($shoe, [$shoePhotos[$shoe[0]] ?? null]));
    }
} else {
    $legacyMap = [
        'Veloce Run 2' => 0,
        'Arkana Street Low' => 1,
        'Nordic Trail GTX' => 2,
        'Stride Classic Canvas' => 3,
        'Veloce Court Pro' => 4,
        'Arkana Leather Derby' => 5,
    ];
    $legacyRows = $pdo->query("SELECT id,name FROM shoes WHERE brand IN ('Veloce','Arkana','Nordic','Stride') ORDER BY id")->fetchAll();
    $migratedIndexes = [];
    foreach ($legacyRows as $legacy) {
        $index = $legacyMap[$legacy['name']] ?? null;
        if ($index === null || isset($migratedIndexes[$index])) {
            continue;
        }
        $updateShoe->execute(array_merge($shoes[$index], [$shoePhotos[$shoes[$index][0]] ?? null, (int) $legacy['id']]));
        $migratedIndexes[$index] = true;
    }
    $pdo->exec("UPDATE shoes SET brand=CASE brand WHEN 'Veloce' THEN 'Nike' WHEN 'Arkana' THEN 'Adidas' WHEN 'Nordic' THEN 'Salomon' WHEN 'Stride' THEN 'Puma' END WHERE brand IN ('Veloce','Arkana','Nordic','Stride')");

    $legacySalomonId = $pdo->query("SELECT id FROM shoes WHERE brand='Salomon' AND name='Trail Move XT' ORDER BY id LIMIT 1")->fetchColumn();
    if ($legacySalomonId) {
        $xt6Seed = null;
        foreach ($shoes as $shoe) {
            if ($shoe[0] === 'XT-6') {
                $xt6Seed = $shoe;
                break;
            }
        }
        if ($xt6Seed !== null) {
            $updateShoe->execute(array_merge($xt6Seed, [$shoePhotos[$xt6Seed[0]], (int) $legacySalomonId]));
        }
    }

    foreach ($shoes as $shoe) {
        $findShoe = $pdo->prepare('SELECT id FROM shoes WHERE name=? AND brand=? LIMIT 1');
        $findShoe->execute([$shoe[0], $shoe[1]]);
        $shoeId = $findShoe->fetchColumn();
        $photo = $shoePhotos[$shoe[0]] ?? null;
        if (!$shoeId) {
            $insertShoe->execute(array_merge($shoe, [$photo]));
        } elseif ($photo !== null) {
            $setPhoto = $pdo->prepare('UPDATE shoes SET image=? WHERE id=?');
            $setPhoto->execute([$photo, (int) $shoeId]);
        }
    }
}

$pdo->prepare("UPDATE shoes SET category='Running',size=39,size_min=39,size_max=46,price=2650000 WHERE brand='Adidas' AND name='Adidas Adizero EVO SL EXO'")->execute();
$pdo->prepare("UPDATE shoes SET category='Football',size=39,size_min=39,size_max=46 WHERE brand='Adidas' AND name='Adidas F50 Messi Elite Firm Ground'")->execute();
$pdo->prepare("UPDATE shoes SET size=39,size_min=39,size_max=46 WHERE brand='New Balance' AND name='New Balance 530'")->execute();
$pdo->prepare("UPDATE shoes SET size=38,size_min=38,size_max=46 WHERE brand='New Balance' AND name IN ('New Balance 574 Unisex','New Balance 740 Men','New Balance 9060 Unisex')")->execute();
$pdo->prepare("UPDATE shoes SET category='Running',size=38,size_min=38,size_max=46 WHERE brand='Asics' AND name IN ('Superblast 3','Gel 1130 Trusstic','GT-2000 14')")->execute();
$pdo->prepare("UPDATE shoes SET category='Running',size=39,size_min=39,size_max=46 WHERE brand='Asics' AND name='Novablast 6 Men'")->execute();

echo '<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="css/style.css"><title>Setup</title></head>';
echo '<body><main class="wrap"><div class="card" style="margin-top:40px"><h1>Database ready</h1><p class="mut">Database <b>stepup_store</b> and shoe catalog were created or updated successfully.</p><a class="btn pri" href="index.php">Open StepUp Website</a></div></main></body></html>';
