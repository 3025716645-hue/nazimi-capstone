<?php
/**
 * Seed script for the Nazimi capstone database.
 * Run from the command line only:  php database/seed.php
 * It drops and rebuilds every table from schema.sql, then inserts the demo data
 * used in the portfolio screenshots (5 categories, 15 dishes, 1 sold out, 6 orders).
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This script runs from the command line only.\n");
}

require __DIR__ . '/../app/config.php';

$dbFile = DB_PATH;
@mkdir(dirname($dbFile), 0775, true);
if (is_file($dbFile)) {
    unlink($dbFile);
}

$pdo = new PDO('sqlite:' . $dbFile, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));

$categories = [
    ['Starters', 'starters', 1],
    ['Sushi and sashimi', 'sushi', 2],
    ['Mains', 'mains', 3],
    ['Rice and noodles', 'rice-noodles', 4],
    ['Desserts', 'desserts', 5],
];
$catStmt = $pdo->prepare('INSERT INTO categories (name, slug, sort_order) VALUES (?, ?, ?)');
foreach ($categories as $c) {
    $catStmt->execute($c);
}
$catId = [];
foreach ($pdo->query('SELECT id, slug FROM categories') as $row) {
    $catId[$row['slug']] = (int) $row['id'];
}

// name, category slug, description, price in cents, image, dietary label, stock,
// available, rating, vegetarian, vegan, gluten free, spice level, allergens
// The last five are structured facts: the assistant may only read these, never infer them.
$items = [
    ['Edamame', 'starters', 'Steamed soy beans with sea salt.', 600, 'ramen.jpg', 'Vegan', 24, 1, 4.5, 1, 1, 1, 0, 'soy'],
    ['Pork gyoza (five pieces)', 'starters', 'Pan-fried dumplings with ponzu dipping sauce.', 1200, 'gyoza.jpg', '', 18, 1, 4.7, 0, 0, 0, 0, 'gluten, soy, sesame'],
    ['Agedashi tofu', 'starters', 'Lightly fried tofu in a warm dashi broth.', 1100, 'japanese-set.jpg', 'Vegetarian', 12, 1, 4.4, 1, 0, 0, 0, 'soy, fish, gluten'],
    ['Seaweed salad', 'starters', 'Wakame with sesame dressing and cucumber.', 900, 'salad.jpg', 'Vegan', 14, 1, 4.3, 1, 1, 1, 0, 'sesame, soy'],
    ['Miso soup', 'starters', 'White miso broth with tofu and spring onion.', 500, 'ramen.jpg', 'Vegetarian', 30, 1, 4.2, 1, 0, 0, 0, 'soy, fish'],
    ['Vegetable gyoza (five pieces)', 'starters', 'Pan-fried dumplings with cabbage and shiitake.', 1100, 'gyoza.jpg', 'Vegan', 16, 1, 4.4, 1, 1, 0, 0, 'gluten, soy'],
    ['Salmon nigiri (four pieces)', 'sushi', 'Hand-pressed sushi with Tasmanian salmon.', 1400, 'sushi-platter.jpg', 'Gluten free', 20, 1, 4.9, 0, 0, 1, 0, 'fish, soy'],
    ['Tuna sashimi', 'sushi', 'Six slices of yellowfin tuna, wasabi and pickled ginger.', 1800, 'sushi-set.jpg', 'Gluten free', 10, 1, 4.6, 0, 0, 1, 0, 'fish, soy'],
    ['Dragon roll (eight pieces)', 'sushi', 'Prawn tempura, avocado and unagi glaze.', 2200, 'sushi-set.jpg', '', 14, 1, 4.8, 0, 0, 0, 0, 'shellfish, gluten, egg'],
    ['Avocado maki (six pieces)', 'sushi', 'Avocado and cucumber rolled in nori and rice.', 900, 'sushi-set.jpg', 'Vegan', 18, 1, 4.3, 1, 1, 1, 0, 'sesame'],
    ['Chicken karaage bento', 'mains', 'Fried chicken, rice, pickles and miso soup.', 2400, 'donburi.jpg', '', 0, 0, 4.3, 0, 0, 0, 0, 'gluten, soy, egg'],
    ['Chicken katsu curry', 'mains', 'Crumbed chicken, Japanese curry, rice and pickles.', 1850, 'donburi.jpg', '', 12, 1, 4.6, 0, 0, 0, 1, 'gluten, egg, soy'],
    ['Spicy tofu don', 'mains', 'Chilli tofu, rice, sesame and pickled cucumber.', 1450, 'donburi.jpg', 'Vegan, spicy', 15, 1, 4.4, 1, 1, 1, 2, 'soy, sesame'],
    ['Salmon teriyaki', 'mains', 'Grilled salmon fillet with teriyaki glaze and steamed greens.', 2600, 'japanese-set.jpg', 'Gluten free on request', 9, 1, 4.6, 0, 0, 0, 0, 'fish, soy, gluten'],
    ['Grilled mackerel', 'mains', 'Salt-grilled mackerel with grated daikon.', 2800, 'japanese-set.jpg', 'Gluten free', 8, 1, 4.5, 0, 0, 1, 0, 'fish'],
    ['Vegetable tempura', 'mains', 'Seasonal vegetables in a light batter with tentsuyu sauce.', 1900, 'tempura.jpg', 'Vegetarian', 16, 1, 4.2, 1, 0, 0, 0, 'gluten, egg'],
    ['Shoyu ramen', 'rice-noodles', 'Soy-based broth, chashu pork, egg and nori.', 2100, 'ramen.jpg', '', 22, 1, 4.8, 0, 0, 0, 0, 'gluten, soy, egg'],
    ['Spicy miso ramen', 'rice-noodles', 'Miso broth with chilli oil, corn and minced pork.', 2300, 'noodle.jpg', 'Spicy', 15, 1, 4.7, 0, 0, 0, 2, 'gluten, soy'],
    ['Yakisoba', 'rice-noodles', 'Stir-fried egg noodles with cabbage and tonkatsu sauce.', 2000, 'noodle.jpg', 'Vegetarian', 17, 1, 4.1, 1, 0, 0, 0, 'gluten, soy, egg'],
    ['Matcha cheesecake', 'desserts', 'Baked cheesecake with matcha cream.', 900, 'matcha.jpg', 'Vegetarian', 8, 1, 4.9, 1, 0, 0, 0, 'dairy, egg, gluten'],
    ['Mochi ice cream (three pieces)', 'desserts', 'Mango, matcha and black sesame.', 800, 'matcha.jpg', 'Vegetarian', 12, 1, 4.4, 1, 0, 0, 0, 'dairy'],
    ['Dorayaki', 'desserts', 'Pancake sandwich filled with red bean paste.', 700, 'salad.jpg', 'Vegetarian', 11, 1, 4.0, 1, 0, 0, 0, 'gluten, egg, dairy'],
    ['Green tea ice cream', 'desserts', 'Two scoops of matcha ice cream.', 700, 'matcha.jpg', 'Vegetarian', 13, 1, 4.4, 1, 0, 0, 0, 'dairy'],
];
$itemStmt = $pdo->prepare(
    'INSERT INTO menu_items (category_id, name, description, price_cents, image_path, dietary,
                             quantity_remaining, is_available, rating,
                             is_vegetarian, is_vegan, is_gluten_free, spice_level, allergens)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
foreach ($items as $it) {
    $itemStmt->execute([$catId[$it[1]], $it[0], $it[2], $it[3], $it[4], $it[5], $it[6], $it[7], $it[8],
                        $it[9], $it[10], $it[11], $it[12], $it[13]]);
}

// customer accounts (passwords are hashed, never stored in clear)
$userStmt = $pdo->prepare('INSERT INTO users (name, email, phone, password_hash) VALUES (?, ?, ?, ?)');
$userStmt->execute(['Demo Diner', 'demo@nazimi.example', '0400 000 000', password_hash('Nazimi2026!', PASSWORD_DEFAULT)]);

$staffStmt = $pdo->prepare('INSERT INTO staff (name, email, role, password_hash) VALUES (?, ?, ?, ?)');
$staffStmt->execute(['Alex Chen', 'manager@nazimi.example', 'manager', password_hash('Kitchen2026!', PASSWORD_DEFAULT)]);
$staffStmt->execute(['Mia Tanaka', 'kitchen@nazimi.example', 'kitchen', password_hash('Kitchen2026!', PASSWORD_DEFAULT)]);
$staffStmt->execute(['Sam Lee', 'counter@nazimi.example', 'counter', password_hash('Kitchen2026!', PASSWORD_DEFAULT)]);

// six demo orders so the staff screens and the status page have real data
$menuId = [];
foreach ($pdo->query('SELECT id, name FROM menu_items') as $row) {
    $menuId[$row['name']] = (int) $row['id'];
}
$priceOf = [];
foreach ($pdo->query('SELECT id, price_cents FROM menu_items') as $row) {
    $priceOf[(int) $row['id']] = (int) $row['price_cents'];
}

$orders = [
    ['NZ-1001', 'Demo Diner', '0400 000 000', 'delivery', '12 Kent Street, Sydney NSW 2000', 'received', 'unpaid', '-40 minutes', [
        ['Shoyu ramen', 1], ['Pork gyoza (five pieces)', 1],
    ]],
    ['NZ-1002', 'Priya Nair', '0411 111 111', 'pickup', '', 'preparing', 'paid', '-25 minutes', [
        ['Salmon nigiri (four pieces)', 2], ['Matcha cheesecake', 1],
    ]],
    ['NZ-1003', 'Tom Wu', '0422 222 222', 'delivery', '88 Sussex Street, Sydney NSW 2000', 'ready', 'paid', '-15 minutes', [
        ['Vegetable tempura', 1], ['Yakisoba', 1], ['Mochi ice cream (three pieces)', 1],
    ]],
    ['NZ-1004', 'Ana Silva', '0433 333 333', 'pickup', '', 'picked_up', 'paid', '-1 day', [
        ['Dragon roll (eight pieces)', 2],
    ]],
    ['NZ-1005', 'Kenji Ito', '0444 444 444', 'delivery', '5 Barangaroo Avenue, Sydney NSW 2000', 'completed', 'paid', '-3 days', [
        ['Salmon teriyaki', 1], ['Edamame', 1], ['Dorayaki', 2],
    ]],
    ['NZ-1006', 'Lucy Chan', '0455 555 555', 'pickup', '', 'cancelled', 'refunded', '-5 days', [
        ['Spicy miso ramen', 1],
    ]],
];

$orderStmt = $pdo->prepare(
    'INSERT INTO orders (order_number, customer_name, phone, fulfilment, address,
                         subtotal_cents, delivery_fee_cents, total_cents, status, payment_status, placed_at, updated_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, datetime("now", ?), datetime("now", ?))'
);
$lineStmt = $pdo->prepare(
    'INSERT INTO order_items (order_id, item_id, item_name, unit_price_cents, quantity, line_total_cents)
     VALUES (?, ?, ?, ?, ?, ?)'
);

foreach ($orders as $o) {
    [$number, $name, $phone, $fulfil, $address, $status, $pay, $when, $lines] = $o;
    $subtotal = 0;
    foreach ($lines as [$itemName, $qty]) {
        $subtotal += $priceOf[$menuId[$itemName]] * $qty;
    }
    $fee = $fulfil === 'delivery' ? 500 : 0;
    $orderStmt->execute([$number, $name, $phone, $fulfil, $address, $subtotal, $fee, $subtotal + $fee, $status, $pay, $when, $when]);
    $orderId = (int) $pdo->lastInsertId();
    foreach ($lines as [$itemName, $qty]) {
        $id = $menuId[$itemName];
        $lineStmt->execute([$orderId, $id, $itemName, $priceOf[$id], $qty, $priceOf[$id] * $qty]);
    }
}

// one sample support ticket so the staff side is not empty
$pdo->prepare('INSERT INTO support_tickets (name, email, subject, message, ip_address) VALUES (?, ?, ?, ?, ?)')
    ->execute(['Demo Diner', 'demo@nazimi.example', 'Allergy question', 'Does the vegetable tempura contain sesame oil? Thank you.', '127.0.0.1']);

$counts = [];
foreach (['categories', 'menu_items', 'users', 'staff', 'orders', 'order_items', 'support_tickets'] as $t) {
    $counts[$t] = (int) $pdo->query("SELECT COUNT(*) FROM $t")->fetchColumn();
}
printf("Database written to %s\n", $dbFile);
foreach ($counts as $t => $n) {
    printf("  %-16s %d rows\n", $t, $n);
}
