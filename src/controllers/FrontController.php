<?php

namespace CoffeeFactory\Controllers;

/**
 * Enrutador con la misma lógica que src/controllers/FrontController.php de Idealo.
 * Acepta ?url= o ?r= (alias) y también ?controller= & ?action=.
 */
class FrontController
{
    private string $url;
    private string $directory;

    private string $controller = 'HomeController';
    private string $method = 'index';
    private array $params = [];

    private const ALLOWED = [
        'HomeController',
        'AuthController',
        'CarritoController',
        'ProductoController',
        'UsuarioController',
    ];

    public function __construct()
    {
        $this->directory = dirname(__DIR__) . '/controllers/';

        $url = $_GET['url'] ?? $_GET['r'] ?? null;
        if ($url === null || trim((string) $url) === '') {
            $controller = $_GET['controller'] ?? null;
            if ($controller) {
                $url = $controller . '/' . ($_GET['action'] ?? 'index');
            } else {
                $url = 'home/index';
            }
        }

        $this->url = (string) $url;
        $this->validateURL();
    }

    private function validateURL(): void
    {
        if (!preg_match('/^[a-zA-Z0-9-@\/.=:_#$ ]{1,700}$/', $this->url)) {
            $this->error404('URL no válida');
        }
        $this->processURL();
    }

    private function processURL(): void
    {
        $segments = explode('/', trim($this->url, '/'));

        if (!empty($segments[0])) {
            $this->controller = ucfirst($segments[0]) . 'Controller';
        }
        if (!empty($segments[1])) {
            $this->method = lcfirst(str_replace(
                ['-', '_', ' '],
                '',
                ucwords($segments[1], '-_ ')
            ));
        }
        $this->params = array_slice($segments, 2);

        $this->loadController();
    }

    private function loadController(): void
    {
        if (!in_array($this->controller, self::ALLOWED, true)) {
            $this->error404("El controlador {$this->controller} no existe");
        }

        $file = $this->directory . $this->controller . '.php';
        if (!is_file($file)) {
            $this->error404("El archivo {$this->controller}.php no existe");
        }
        require_once $file;

        $fullClass = __NAMESPACE__ . '\\' . $this->controller;
        if (!class_exists($fullClass) || !method_exists($fullClass, $this->method)) {
            $this->error404("El método {$this->method} no existe en {$this->controller}");
        }

        call_user_func_array([new $fullClass(), $this->method], $this->params);
    }

    private function error404(string $message): void
    {
        http_response_code(404);
        echo '<!doctype html><html lang="es"><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<title>Error 404</title>'
            . '<link rel="stylesheet" href="' . e(asset('css/style.css')) . '">'
            . '<link rel="stylesheet" href="' . e(asset('css/app.css')) . '">'
            . '</head><body><div class="auth-card"><h1 class="page-title">Error 404</h1>'
            . '<p class="page-subtitle">' . e($message) . '</p>'
            . '<a class="btn btn-primary" href="' . e(url('r=home')) . '">Volver al menú</a>'
            . '</div></body></html>';
        exit;
    }
}
