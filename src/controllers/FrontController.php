<?php

namespace CoffeeFactory\Controllers;

/**
 * Enrutador con la misma lógica que src/controllers/FrontController.php de Idealo.
 * Acepta ?url= o ?r= y también ?controller= & ?action=.
 */
class FrontController
{
    private string $url;
    private string $directory;

    private string $controller = 'InicioController';
    private string $method = 'index';
    private array $params = [];

    private const PERMITIDOS = [
        'InicioController',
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
                $url = 'inicio/index';
            }
        }

        $this->url = (string) $url;
        $this->validarUrl();
    }

    private function validarUrl(): void
    {
        if (!preg_match('/^[a-zA-Z0-9-@\\/.=:_#$ ]{1,700}$/', $this->url)) {
            $this->error404('URL no válida');
        }
        $this->procesarUrl();
    }

    private function procesarUrl(): void
    {
        $segmentos = explode('/', trim($this->url, '/'));

        if (!empty($segmentos[0])) {
            $alias = strtolower($segmentos[0]);
            $mapa = [
                'inicio' => 'InicioController',
                'home' => 'InicioController',
                'auth' => 'AuthController',
                'carrito' => 'CarritoController',
                'cart' => 'CarritoController',
                'producto' => 'ProductoController',
                'usuario' => 'UsuarioController',
                'admin' => 'ProductoController',
            ];
            $this->controller = $mapa[$alias] ?? ucfirst($segmentos[0]) . 'Controller';
        }
        if (!empty($segmentos[1])) {
            $this->method = lcfirst(str_replace(
                ['-', '_', ' '],
                '',
                ucwords($segmentos[1], '-_ ')
            ));
        }
        $this->params = array_slice($segmentos, 2);

        $this->cargarControlador();
    }

    private function cargarControlador(): void
    {
        if (!in_array($this->controller, self::PERMITIDOS, true)) {
            $this->error404("El controlador {$this->controller} no existe");
        }

        $archivo = $this->directory . $this->controller . '.php';
        if (!is_file($archivo)) {
            $this->error404("El archivo {$this->controller}.php no existe");
        }
        require_once $archivo;

        $claseCompleta = __NAMESPACE__ . '\\' . $this->controller;
        if (!class_exists($claseCompleta) || !method_exists($claseCompleta, $this->method)) {
            $this->error404("El método {$this->method} no existe en {$this->controller}");
        }

        call_user_func_array([new $claseCompleta(), $this->method], $this->params);
    }

    private function error404(string $mensaje): void
    {
        http_response_code(404);
        echo '<!doctype html><html lang="es"><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1">'
            . '<title>Error 404</title>'
            . '<link rel="stylesheet" href="' . esc(recurso('css/style.css')) . '">'
            . '<link rel="stylesheet" href="' . esc(recurso('css/app.css')) . '">'
            . '</head><body><div class="auth-card"><h1 class="page-title">Error 404</h1>'
            . '<p class="page-subtitle">' . esc($mensaje) . '</p>'
            . '<a class="btn btn-primary" href="' . esc(url('r=inicio')) . '">Volver al menú</a>'
            . '</div></body></html>';
        exit;
    }
}
