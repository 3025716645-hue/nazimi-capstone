<?php
declare(strict_types=1);

final class HomeController
{
    public static function index(): void
    {
        $pdo = db();
        $featured = $pdo->prepare(
            'SELECT m.*, c.name AS category_name
               FROM menu_items m JOIN categories c ON c.id = m.category_id
              WHERE m.is_available = 1
              ORDER BY m.category_id, m.name
              LIMIT 3'
        );
        $featured->execute();

        render('home', [
            'featured' => $featured->fetchAll(),
            'itemCount' => (int) $pdo->query('SELECT COUNT(*) FROM menu_items')->fetchColumn(),
            'categoryCount' => (int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
        ], 'Nazimi · Japanese kitchen and sushi bar, Sydney CBD');
    }
}
