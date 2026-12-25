<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Helpers\Sesion;
use CoffeeFactory\Helpers\Vista;
use CoffeeFactory\Models\CategoriaModel;
use CoffeeFactory\Models\TasaCambioModel;

abstract class ControladorBase
{
    protected function mostrar(string $vista, array $datos = [], string $plantilla = 'principal'): void
    {
        $categorias = CategoriaModel::todos();
        $categoriaActiva = (int) ($_GET['categoria'] ?? 0);
        $mensajes = Sesion::consumirMensajes();

        $GLOBALS['valores_anteriores'] = $mensajes['anteriores'] ?? [];

        $comunes = [
            'tituloPagina' => 'Coffee factory — Menú',
            'categorias' => $categorias,
            'categoriaActiva' => $categoriaActiva,
            'busqueda' => trim((string) ($_GET['q'] ?? '')),
            'tasa' => TasaCambioModel::actual(),
            'usuario' => Sesion::usuario(),
            'idiomaAdmin' => Sesion::idiomaAdmin(),
            'mensajes' => $mensajes,
        ];

        Vista::mostrar($vista, array_merge($comunes, $datos), $plantilla);
    }

    protected function redirigir(string $destino): void
    {
        header('Location: ' . $destino);
        exit;
    }

    protected function exigirPersonal(): void
    {
        Sesion::sincronizarUsuario();
        if (Sesion::usuario() === null) {
            Sesion::mensaje('error', t('auth.err_personal'));
            $this->redirigir(url('r=auth/ingresar'));
        }
    }

    /** Acciones reservadas al rol admin (editar / inhabilitar cuentas). */
    protected function exigirAdmin(): void
    {
        $this->exigirPersonal();
        if (!Sesion::esAdmin()) {
            Sesion::mensaje('error', t('auth.err_admin'));
            $this->redirigir(url('r=usuario/listar'));
        }
    }

    protected function exigirCsrf(): void
    {
        if (!Sesion::verificarCsrf()) {
            http_response_code(419);
            Sesion::mensaje('error', t('auth.err_csrf'));
            $this->redirigir($this->destinoSeguroReferrer());
        }
    }

    private function destinoSeguroReferrer(): string
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        if (!is_string($referer) || $referer === '') {
            return url('r=inicio');
        }

        $partes = parse_url($referer);
        if ($partes === false) {
            return url('r=inicio');
        }

        $hostActual = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
        $hostReferer = strtolower((string) ($partes['host'] ?? ''));
        if (isset($partes['port'])) {
            $hostReferer .= ':' . $partes['port'];
        }
        if ($hostReferer !== '' && $hostReferer !== $hostActual) {
            return url('r=inicio');
        }

        $ruta = (string) ($partes['path'] ?? '');
        $consulta = isset($partes['query']) && $partes['query'] !== '' ? '?' . $partes['query'] : '';
        if ($consulta !== '' && preg_match('#[?&](?:r|url)=[^&]*(?:guardar|eliminar|entrar|salir|idioma|cambiar-estatus|actualizar-perfil)#i', $consulta)) {
            return url('r=inicio');
        }

        $destino = $ruta . $consulta;
        if (!preg_match('#^/[^/\\\\][^\r\n]*$#', $destino)) {
            return url('r=inicio');
        }

        return $destino;
    }
}