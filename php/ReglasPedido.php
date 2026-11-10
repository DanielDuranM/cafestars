<?php

final class ReglasPedido
{
    private const CAMBIOS = [
        'Pendiente' => ['Preparando', 'Cancelado'],
        'Preparando' => ['Listo', 'Cancelado'],
        'Listo' => ['Entregado', 'Cancelado'],
        'Entregado' => [],
        'Cancelado' => [],
    ];

    public static function cantidadValida(int $cantidad): bool
    {
        return $cantidad >= 1 && $cantidad <= 100;
    }

    public static function productoDisponible(string $estado, float $precio, int $cantidad): bool
    {
        return $estado === 'Activo' && $precio >= 0 && self::cantidadValida($cantidad);
    }

    public static function transicionesPermitidas(string $estado): array
    {
        return self::CAMBIOS[$estado] ?? [];
    }

    public static function puedeCambiarEstado(string $actual, string $nuevo): bool
    {
        return in_array($nuevo, self::transicionesPermitidas($actual), true);
    }
}
