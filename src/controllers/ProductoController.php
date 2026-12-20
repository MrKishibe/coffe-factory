<?php

namespace CoffeeFactory\Controllers;

use CoffeeFactory\Config\Database;
use CoffeeFactory\Helpers\Sesion;
use CoffeeFactory\Models\CategoriaModel;
use CoffeeFactory\Models\ProductoModel;

class ProductoController extends ControladorBase
{
    public function listar(): void
    {
        $this->exigirPersonal();

        $idEditar = (int) ($_GET['editar'] ?? 0);
        $editando = $idEditar > 0 ? ProductoModel::buscar($idEditar) : null;
        $variantesTexto = '';

        if ($editando !== null) {
            $lineas = [];
            foreach (ProductoModel::variantes($idEditar) as $variante) {
                $lineas[] = $variante['nombre'] . '|' . number_format((float) $variante['precio'], 2, '.', '');
            }
            $variantesTexto = implode("\n", $lineas);
        }

        $this->mostrar('producto/listar', [
            'tituloPagina' => 'Administrar platillos — Coffee factory',
            'productos' => ProductoModel::todosParaAdmin(),
            'editando' => $editando,
            'variantesTexto' => $variantesTexto,
            'listaCategorias' => CategoriaModel::todos(),
        ]);
    }

    public function guardar(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();

        $idproducto = (int) ($_POST['idproducto'] ?? 0);
        $idcategoria = (int) ($_POST['idcategoria'] ?? 0);
        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $nombrechino = trim((string) ($_POST['nombrechino'] ?? ''));
        $descripcion = trim((string) ($_POST['descripcion'] ?? ''));
        $precioTexto = trim((string) ($_POST['precio'] ?? ''));
        $variantesTexto = trim((string) ($_POST['variantes'] ?? ''));
        $estatus = isset($_POST['estatus']) ? 1 : 0;

        $anteriores = [
            'idproducto' => $idproducto,
            'idcategoria' => $idcategoria,
            'nombre' => $nombre,
            'nombrechino' => $nombrechino,
            'descripcion' => $descripcion,
            'precio' => $precioTexto,
            'variantes' => $variantesTexto,
            'estatus' => $estatus,
        ];

        $variantes = leerVariantes($variantesTexto);
        $precio = null;

        if ($variantes === [] && (!is_numeric($precioTexto) || (float) $precioTexto < 0)) {
            $this->volverConError('Indica un precio válido o escribe las variantes.', $anteriores);
        }
        if ($variantes !== []) {
            $precio = null;
        } elseif (is_numeric($precioTexto)) {
            $precio = (float) $precioTexto;
        }

        if ($nombre === '') {
            $this->volverConError('El nombre es obligatorio.', $anteriores);
        }
        if (!CategoriaModel::existe($idcategoria)) {
            $this->volverConError('Selecciona una categoría válida.', $anteriores);
        }

        $idGuardado = ProductoModel::guardar([
            'idproducto' => $idproducto,
            'idcategoria' => $idcategoria,
            'nombre' => $nombre,
            'nombrechino' => $nombrechino,
            'descripcion' => $descripcion,
            'precio' => $precio,
            'estatus' => $estatus,
        ]);
        ProductoModel::guardarVariantes($idGuardado, $variantes);

        Sesion::mensaje('exito', $idproducto > 0 ? 'Platillo actualizado.' : 'Platillo creado.');
        $this->redirigir(url('r=producto/listar'));
    }

    public function eliminar(): void
    {
        $this->exigirPersonal();
        $this->exigirCsrf();

        $idproducto = (int) ($_POST['idproducto'] ?? 0);
        if ($idproducto > 0) {
            ProductoModel::eliminar($idproducto);
            Sesion::mensaje('exito', 'Platillo eliminado.');
        }
        $this->redirigir(url('r=producto/listar'));
    }

    private function volverConError(string $mensaje, array $anteriores): void
    {
        Sesion::mensaje('error', $mensaje);
        Sesion::mensaje('anteriores', $anteriores);
        $editar = (int) ($anteriores['idproducto'] ?? 0);
        $this->redirigir(url('r=producto/listar' . ($editar > 0 ? '&editar=' . $editar : '')));
    }
}
