<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewPath = dirname(__DIR__) . '/Views/' . $view . '.php';
        require dirname(__DIR__) . '/Views/layout.php';
    }

    protected function redirect(string $route): never
    {
        [$routeWithQuery, $fragment] = array_pad(explode('#', $route, 2), 2, '');
        $routePath = $routeWithQuery;
        $queryString = '';

        if (str_contains($routePath, '?')) {
            [$routePath, $queryString] = explode('?', $routePath, 2);
        }

        $location = 'index.php?route=' . urlencode($routePath);
        if ($queryString !== '') {
            $location .= '&' . $queryString;
        }
        if ($fragment !== '') {
            $location .= '#' . rawurlencode($fragment);
        }
        header('Location: ' . $location);
        exit;
    }
}
