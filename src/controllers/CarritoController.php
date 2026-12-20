<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Helpers\Sesion;
use CoffeeFactory\Models\CarritoModel;
use CoffeeFactory\Models\ProductoModel;

class CarritoController extends ControladorBase
{
    public function agregar(): void
    {
        $this->exigirCsrf();

        $idproducto = (int) ($_POST['idproducto'] ?? 0);
        $idvariante = (int) ($_POST['idvariante'] ?? 0);
        $producto = ProductoModel::buscar($idproducto);

        if ($producto === null || (int) $producto['estatus'] !== 1) {
            $this->redirigir($this->volverA());
        }

        $nombre = $producto['nombre'];
        $nombreVariante = null;
        $precio = (float) ($producto['precio'] ?? 0);
        $clave = (string) $producto['idproducto'];

        $variantes = ProductoModel::variantes((int) $producto['idproducto']);
        if ($variantes !== []) {
            $variante = $variantes[0];
            foreach ($variantes as $actual) {
                if ((int) $actual['idvariante'] === $idvariante) {
                    $variante = $actual;
                    break;
                }
            }
            $idvariante = (int) $variante['idvariante'];
            $nombreVariante = $variante['nombre'];
            $precio = (float) $variante['precio'];
            $clave = $producto['idproducto'] . '__' . $idvariante;
        }

        CarritoModel::agregar($clave, $nombre, $nombreVariante, $precio);
        Sesion::mensaje('exito', $nombre . ' agregado a la cuenta.');
        $this->redirigir($this->volverA() . '#cart');
    }

    public function actualizar(): void
    {
        $this->exigirCsrf();

        $clave = (string) ($_POST['clave'] ?? '');
        $cambio = (int) ($_POST['cambio'] ?? 0);
        if ($clave !== '' && $cambio !== 0) {
            CarritoModel::cambiar($clave, $cambio);
        }

        $this->redirigir($this->volverA() . '#cart');
    }

    public function limpiar(): void
    {
        $this->exigirCsrf();
        CarritoModel::limpiar();
        Sesion::mensaje('exito', 'Cuenta limpiada.');
        $this->redirigir($this->volverA() . '#cart');
    }

    private function volverA(): string
    {
        $destino = (string) ($_POST['volver'] ?? '');
        if (preg_match('#^/[^/]|^index\.php\?#', $destino)) {
            return $destino;
        }
        return url('r=inicio');
    }
}
