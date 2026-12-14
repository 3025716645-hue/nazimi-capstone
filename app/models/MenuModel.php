<?php
/**
 * MenuModel holds the two data sources required by the brief:
 *   arrayMenu()  -> a PHP array written in the model (no database at all)
 *   dbMenu()     -> SQLite through a PDO prepared statement at request time
 * The two pages must differ, and the SQLite page must not contain a PHP menu
 * array in the view, so the array lives here and not in the template.
 */

declare(strict_types=1);

final class MenuModel
{
    /** @return array{categories: array<int, array<string, mixed>>, items: array<int, array<string, mixed>>} */
    public static function arrayMenu(): array
    {
        $categories = [
            ['id' => 1, 'name' => 'Starters', 'slug' => 'starters'],
            ['id' => 2, 'name' => 'Sushi and sashimi', 'slug' => 'sushi'],
            ['id' => 3, 'name' => 'Mains', 'slug' => 'mains'],
            ['id' => 4, 'name' => 'Rice and noodles', 'slug' => 'rice-noodles'],
            ['id' => 5, 'name' => 'Desserts', 'slug' => 'desserts'],
        ];

        $items = [
            ['id' => 1,  'category_id' => 1, 'name' => 'Edamame', 'description' => 'Steamed soy beans with sea salt.', 'price_cents' => 600,  'image_path' => 'ramen.jpg',        'dietary' => 'Vegan',        'rating' => 4.5, 'is_available' => 1],
            ['id' => 2,  'category_id' => 1, 'name' => 'Pork gyoza (five pieces)', 'description' => 'Pan-fried dumplings with ponzu dipping sauce.', 'price_cents' => 1200, 'image_path' => 'gyoza.jpg', 'dietary' => '', 'rating' => 4.7, 'is_available' => 1],
            ['id' => 3,  'category_id' => 1, 'name' => 'Agedashi tofu', 'description' => 'Lightly fried tofu in a warm dashi broth.', 'price_cents' => 1100, 'image_path' => 'japanese-set.jpg', 'dietary' => 'Vegetarian', 'rating' => 4.4, 'is_available' => 1],
            ['id' => 4,  'category_id' => 2, 'name' => 'Salmon nigiri (four pieces)', 'description' => 'Hand-pressed sushi with Tasmanian salmon.', 'price_cents' => 1400, 'image_path' => 'sushi-platter.jpg', 'dietary' => 'Gluten free', 'rating' => 4.9, 'is_available' => 1],
            ['id' => 5,  'category_id' => 2, 'name' => 'Tuna sashimi', 'description' => 'Six slices of yellowfin tuna, wasabi and pickled ginger.', 'price_cents' => 1800, 'image_path' => 'sushi-set.jpg', 'dietary' => 'Gluten free', 'rating' => 4.6, 'is_available' => 1],
            ['id' => 6,  'category_id' => 2, 'name' => 'Dragon roll (eight pieces)', 'description' => 'Prawn tempura, avocado and unagi glaze.', 'price_cents' => 2200, 'image_path' => 'sushi-set.jpg', 'dietary' => '', 'rating' => 4.8, 'is_available' => 1],
            ['id' => 7,  'category_id' => 3, 'name' => 'Chicken karaage bento', 'description' => 'Fried chicken, rice, pickles and miso soup.', 'price_cents' => 2400, 'image_path' => 'donburi.jpg', 'dietary' => '', 'rating' => 4.3, 'is_available' => 0],
            ['id' => 8,  'category_id' => 3, 'name' => 'Salmon teriyaki', 'description' => 'Grilled salmon fillet with teriyaki glaze and steamed greens.', 'price_cents' => 2600, 'image_path' => 'japanese-set.jpg', 'dietary' => 'Gluten free on request', 'rating' => 4.6, 'is_available' => 1],
            ['id' => 9,  'category_id' => 3, 'name' => 'Vegetable tempura', 'description' => 'Seasonal vegetables in a light batter with tentsuyu sauce.', 'price_cents' => 1900, 'image_path' => 'tempura.jpg', 'dietary' => 'Vegetarian', 'rating' => 4.2, 'is_available' => 1],
            ['id' => 10, 'category_id' => 4, 'name' => 'Shoyu ramen', 'description' => 'Soy-based broth, chashu pork, egg and nori.', 'price_cents' => 2100, 'image_path' => 'ramen.jpg', 'dietary' => '', 'rating' => 4.8, 'is_available' => 1],
            ['id' => 11, 'category_id' => 4, 'name' => 'Spicy miso ramen', 'description' => 'Miso broth with chilli oil, corn and minced pork.', 'price_cents' => 2300, 'image_path' => 'noodle.jpg', 'dietary' => 'Spicy', 'rating' => 4.7, 'is_available' => 1],
            ['id' => 12, 'category_id' => 4, 'name' => 'Yakisoba', 'description' => 'Stir-fried egg noodles with cabbage and tonkatsu sauce.', 'price_cents' => 2000, 'image_path' => 'noodle.jpg', 'dietary' => 'Vegetarian', 'rating' => 4.1, 'is_available' => 1],
            ['id' => 13, 'category_id' => 5, 'name' => 'Matcha cheesecake', 'description' => 'Baked cheesecake with matcha cream.', 'price_cents' => 900, 'image_path' => 'matcha.jpg', 'dietary' => 'Vegetarian', 'rating' => 4.9, 'is_available' => 1],
            ['id' => 14, 'category_id' => 5, 'name' => 'Mochi ice cream (three pieces)', 'description' => 'Mango, matcha and black sesame.', 'price_cents' => 800, 'image_path' => 'matcha.jpg', 'dietary' => 'Vegetarian', 'rating' => 4.4, 'is_available' => 1],
            ['id' => 15, 'category_id' => 5, 'name' => 'Dorayaki', 'description' => 'Pancake sandwich filled with red bean paste.', 'price_cents' => 700, 'image_path' => 'salad.jpg', 'dietary' => 'Vegetarian', 'rating' => 4.0, 'is_available' => 1],
        ];

        // stock is kept in cents-free units; the sold-out dish has 0
        $stock = [1 => 24, 2 => 18, 3 => 12, 4 => 20, 5 => 10, 6 => 14, 7 => 0, 8 => 9,
                  9 => 16, 10 => 22, 11 => 15, 12 => 17, 13 => 8, 14 => 12, 15 => 11];
        foreach ($items as &$item) {
            $item['quantity_remaining'] = $stock[$item['id']] ?? 12;
        }
        unset($item);

        return ['categories' => $categories, 'items' => $items];
    }

    /**
     * Same shape as arrayMenu(), read from SQLite at request time.
     *
     * @return array{categories: array<int, array<string, mixed>>, items: array<int, array<string, mixed>>}
     */
    public static function dbMenu(?string $slug = null): array
    {
        $pdo = db();

        $categories = $pdo->query('SELECT id, name, slug FROM categories ORDER BY sort_order')->fetchAll();

        if ($slug !== null && $slug !== '') {
            $stmt = $pdo->prepare(
                'SELECT m.id, m.category_id, m.name, m.description, m.price_cents, m.image_path,
                        m.dietary, m.quantity_remaining, m.is_available, m.rating,
                        m.is_vegetarian, m.is_vegan, m.is_gluten_free, m.spice_level, m.allergens
                   FROM menu_items m
                   JOIN categories c ON c.id = m.category_id
                  WHERE c.slug = :slug
                  ORDER BY m.name'
            );
            $stmt->execute([':slug' => $slug]);
        } else {
            $stmt = $pdo->prepare(
                'SELECT id, category_id, name, description, price_cents, image_path, dietary, quantity_remaining,
                        is_available, rating, is_vegetarian, is_vegan, is_gluten_free, spice_level, allergens
                   FROM menu_items
                  ORDER BY category_id, name'
            );
            $stmt->execute();
        }

        return ['categories' => $categories, 'items' => $stmt->fetchAll()];
    }

    /** Inventory rows for the staff page, grouped by category. */
    public static function inventory(): array
    {
        return db()->query(
            'SELECT m.id, m.name, m.quantity_remaining, m.is_available, c.name AS category_name
               FROM menu_items m JOIN categories c ON c.id = m.category_id
              ORDER BY c.sort_order, m.name'
        )->fetchAll();
    }

    /**
     * Staff stock change. The server checks the value again even though the form
     * already limits it: a quantity below zero is refused, and a dish drops to
     * sold out by itself when the count reaches zero.
     * @throws RuntimeException
     */
    public static function updateStock(int $itemId, int $qty): int
    {
        if ($qty < 0) {
            throw new RuntimeException('Stock cannot be negative.');
        }
        $pdo = db();
        $stmt = $pdo->prepare('SELECT name FROM menu_items WHERE id = :id');
        $stmt->execute([':id' => $itemId]);
        if (!$stmt->fetch()) {
            throw new RuntimeException('Unknown dish.');
        }
        $pdo->prepare('UPDATE menu_items SET quantity_remaining = :q, is_available = CASE WHEN :q2 > 0 THEN 1 ELSE 0 END WHERE id = :id')
            ->execute([':q' => $qty, ':q2' => $qty, ':id' => $itemId]);
        return $qty;
    }

    /** True only when the dish is switched on AND has stock left. */
    public static function isAvailable(array $dish): bool
    {
        return ((int) $dish['is_available'] === 1) && ((int) ($dish['quantity_remaining'] ?? 0) > 0);
    }

    /** Public JSON feed used by api/menu.php and, later, the live filter. */
    public static function jsonFeed(?string $slug = null): string
    {
        $data = self::dbMenu($slug);
        return json_encode([
            'generated_at' => date('c'),
            'categories'   => $data['categories'],
            'items'        => array_map(static function (array $row): array {
                $row['price'] = money((int) $row['price_cents']);
                return $row;
            }, $data['items']),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    // ---------------------------------------------------------------- assistant
    /**
     * Everything the assistant is allowed to know. One row per dish, read from
     * SQLite at request time: no menu text is ever pasted into the prompt.
     */
    public static function aiDishes(): array
    {
        return db()->query(
            'SELECT m.name, m.description, m.price_cents, m.dietary, m.quantity_remaining,
                    m.is_available, m.is_vegetarian, m.is_vegan, m.is_gluten_free,
                    m.spice_level, m.allergens, c.name AS category
               FROM menu_items m JOIN categories c ON c.id = m.category_id
              ORDER BY c.sort_order, m.name'
        )->fetchAll();
    }

    /** One readable line per dish for the model's context window. */
    public static function contextLine(array $d): string
    {
        $facts = [];
        if ((int) $d['is_vegan'] === 1) {
            $facts[] = 'vegan';
        } elseif ((int) $d['is_vegetarian'] === 1) {
            $facts[] = 'vegetarian';
        }
        if ((int) $d['is_gluten_free'] === 1) {
            $facts[] = 'gluten free';
        }
        $spice = (int) $d['spice_level'];
        if ($spice > 0) {
            $facts[] = 'spice level ' . $spice . ' of 3';
        }
        if (trim((string) $d['allergens']) !== '') {
            $facts[] = 'allergens: ' . $d['allergens'];
        }
        $available = self::isAvailable($d) ? 'available' : 'not available today';
        return sprintf('%s (%s) - %s - %s - %s',
            $d['name'], $d['category'], money((int) $d['price_cents']),
            $facts ? implode(', ', $facts) : 'no dietary flags', $available);
    }

    /** The whole context block handed to the model. */
    public static function aiContext(): string
    {
        $lines = [];
        foreach (self::aiDishes() as $d) {
            $lines[] = '- ' . self::contextLine($d);
        }
        return implode("\n", $lines);
    }

    /** Distinct allergen words present in the data, for the extension. */
    public static function allergenList(): array
    {
        $all = [];
        foreach (db()->query("SELECT allergens FROM menu_items WHERE allergens <> ''") as $row) {
            foreach (array_map('trim', explode(',', $row['allergens'])) as $a) {
                if ($a !== '') {
                    $all[strtolower($a)] = true;
                }
            }
        }
        $keys = array_keys($all);
        sort($keys);
        return $keys;
    }

    /** Dishes whose allergen column contains the given word (LIKE is fine: the list is short). */
    public static function byAllergen(string $allergen): array
    {
        $stmt = db()->prepare(
            "SELECT name, allergens, price_cents FROM menu_items
              WHERE lower(allergens) LIKE :a ORDER BY name"
        );
        $stmt->execute([':a' => '%' . strtolower(trim($allergen)) . '%']);
        return $stmt->fetchAll();
    }

    /**
     * Cheapest pair of available dishes in one category that fits a budget.
     * The arithmetic happens here, in integer cents, so it can be checked
     * against the database: the model never adds anything up.
     *
     * @return array{0: array, 1: array, 2: int}|null  [dishA, dishB, totalCents]
     */
    public static function cheapestPair(string $category, int $budgetCents): ?array
    {
        $stmt = db()->prepare(
            "SELECT m.name, m.price_cents, m.quantity_remaining, m.is_available
               FROM menu_items m JOIN categories c ON c.id = m.category_id
              WHERE c.slug = :slug
              ORDER BY m.price_cents ASC"
        );
        $stmt->execute([':slug' => $category]);
        $rows = array_values(array_filter($stmt->fetchAll(), [self::class, 'isAvailable']));
        $n = count($rows);
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $total = (int) $rows[$i]['price_cents'] + (int) $rows[$j]['price_cents'];
                if ($total <= $budgetCents) {
                    return [$rows[$i], $rows[$j], $total];
                }
            }
        }
        return null;
    }
}
