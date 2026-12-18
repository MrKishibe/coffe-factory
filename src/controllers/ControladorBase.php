<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Helpers\Session;
use CoffeeFactory\Helpers\View;
use CoffeeFactory\Models\CategoriaModel;
use CoffeeFactory\Models\CarritoModel;
use CoffeeFactory\Models\TasaCambioModel;

/**
 * Controlador base: datos comunes para todas las vistas y utilidades de respuesta.
 */
abstract class ControladorBase
{
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        $categories = CategoriaModel::all();
        $activeCategory = (string) ($_GET['cat'] ?? 'all');
        $cart = CarritoModel::items();
        $flash = Session::consumeFlash();

        // Los valores antiguos de formularios deben seguir disponibles en la vista.
        $GLOBALS['cf_old'] = $flash['old'] ?? [];

        $defaults = [
            'pageTitle' => 'Coffee factory — Menú & Calculadora',
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'q' => trim((string) ($_GET['q'] ?? '')),
            'rate' => TasaCambioModel::current(),
            'cart' => $cart,
            'cartTotals' => CarritoModel::totals($cart),
            'user' => Session::user(),
            'flash' => $flash,
            'bodyCategory' => $activeCategory !== 'all' ? $activeCategory : ($categories[0]['id'] ?? 'cafe-caliente'),
        ];

        View::render($view, array_merge($defaults, $data), $layout);
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    protected function requireCsrf(): void
    {
        if (!$this->isPost() || !Session::checkCsrf()) {
            Session::flash('error', 'Solicitud inválida. Vuelve a intentarlo.');
            $this->redirect(url('r=home'));
        }
    }

    protected function returnTo(): string
    {
        $candidate = $_POST['return_to'] ?? $_SERVER['HTTP_REFERER'] ?? '';
        $base = base_url();

        if (is_string($candidate) && $candidate !== '') {
            if (strpos($candidate, $base) !== false && strpos($candidate, 'index.php') !== false) {
                if (preg_match('/^https?:\/\//', $candidate) === 1) {
                    $host = parse_url($candidate, PHP_URL_HOST);
                    if ($host === ($_SERVER['HTTP_HOST'] ?? '')) {
                        return $candidate;
                    }
                } else {
                    return $candidate;
                }
            }
        }

        return url('r=home');
    }

    protected function requireLogin(): void
    {
        if (Session::user() === null) {
            Session::flash('error', 'Debes iniciar sesión para acceder a esta sección.');
            $this->redirect(url('r=auth/login'));
        }
    }

    protected function requireAdmin(): void
    {
        $user = Session::user();
        if ($user === null || $user['role'] !== 'admin') {
            Session::flash('error', 'Esta sección es solo para administradores.');
            $this->redirect(url('r=home'));
        }
    }
}
