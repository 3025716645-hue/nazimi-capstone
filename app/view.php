<?php
/**
 * Minimal view renderer: every page is a PHP template wrapped in layout.php.
 */

declare(strict_types=1);

function render(string $view, array $data = [], string $title = SITE_NAME, string $layout = 'layout'): void
{
    $data['pageTitle'] = $title;
    $data['view'] = $view;
    extract($data, EXTR_SKIP);
    require __DIR__ . '/views/' . $layout . '.php';
}

function partial(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require __DIR__ . '/views/partials/' . $name . '.php';
}
