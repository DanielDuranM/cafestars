<?php

final class CalculosPedido
{
    public static function calcularSubtotal(float $precio, int $cantidad): float
    {
        return round($precio * $cantidad, 2);
    }

    public static function agregarSubtotales(array $lineas): array
    {
        return array_map(static function (array $linea): array {
            $linea['subtotal'] = self::calcularSubtotal((float)$linea['precio'], (int)$linea['cantidad']);
            return $linea;
        }, $lineas);
    }

    public static function total(array $lineas): float
    {
        return round(array_reduce($lineas, static function (float $acumulado, array $linea): float {
            return $acumulado + (float)$linea['subtotal'];
        }, 0.0), 2);
    }
}
