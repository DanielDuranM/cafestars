<?php
require_once __DIR__ . '/ReglasPedido.php';

final class Carrito
{
    private array $productos = [];

    public function __construct(array $productos = [])
    {
        foreach ($productos as $id => $cantidad) {
            if (filter_var($id, FILTER_VALIDATE_INT) !== false && (int)$id > 0
                && is_numeric($cantidad) && ReglasPedido::cantidadValida((int)$cantidad)) {
                $this->productos[(int)$id] = (int)$cantidad;
            }
        }
    }

    public function agregar(int $idProducto, int $cantidad): void
    {
        if ($idProducto <= 0 || !ReglasPedido::cantidadValida($cantidad)) {
            throw new InvalidArgumentException('Producto o cantidad no válida.');
        }
        $nuevaCantidad = ($this->productos[$idProducto] ?? 0) + $cantidad;
        if (!ReglasPedido::cantidadValida($nuevaCantidad)) {
            throw new InvalidArgumentException('El máximo permitido es 100 unidades por producto.');
        }
        $this->productos[$idProducto] = $nuevaCantidad;
    }

    public function quitar(int $idProducto): void
    {
        unset($this->productos[$idProducto]);
    }

    public function productos(): array
    {
        return $this->productos;
    }

    public function cantidadTotal(): int
    {
        return array_sum($this->productos);
    }

    public function estaVacio(): bool
    {
        return count($this->productos) === 0;
    }
}
