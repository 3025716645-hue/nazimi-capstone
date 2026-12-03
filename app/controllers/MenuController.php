<?php
declare(strict_types=1);

final class MenuController
{
    /** Source 1: the menu built from a PHP array inside MenuModel. No database. */
    public static function fromArray(): void
    {
        $menu = MenuModel::arrayMenu();
        render('menu', [
            'menu'    => $menu,
            'source'  => 'PHP array in the model',
            'slug'    => $_GET['category'] ?? '',
        ], 'Menu · from a PHP array · Nazimi');
    }

    /**
     * Source 2: the same menu read from SQLite with a prepared statement.
     * Customer login is required, which is also what separates the two URLs.
     */
    public static function fromDatabase(): void
    {
        if (empty($_SESSION['customer'])) {
            $_SESSION['after_login'] = url('menu-db');
            header('Location: ' . url('login'));
            exit;
        }

        $slug = isset($_GET['category']) ? (string) $_GET['category'] : '';
        $menu = MenuModel::dbMenu($slug === '' ? null : $slug);

        render('menu', [
            'menu'      => $menu,
            'source'    => 'SQLite through a PDO prepared statement',
            'slug'      => $slug,
            'loggedIn'  => true,
        ], 'Menu · from SQLite · Nazimi');
    }
}
