<?php
require_once __DIR__ . '/../php/Carrito.php';
require_once __DIR__ . '/../php/CalculosPedido.php';
require_once __DIR__ . '/../php/ColaPedidos.php';

$pruebas = [
    'Cantidad mínima aceptada' => static fn(): bool => ReglasPedido::cantidadValida(1),
    'Cantidad cero rechazada' => static fn(): bool => !ReglasPedido::cantidadValida(0),
    'Producto activo disponible' => static fn(): bool => ReglasPedido::productoDisponible('Activo', 800, 2),
    'Producto inactivo rechazado' =>
        static fn(): bool => !ReglasPedido::productoDisponible('Inactivo', 800, 2),
    'Inicio de preparación permitido' =>
        static fn(): bool => ReglasPedido::puedeCambiarEstado('Pendiente', 'Preparando'),
    'Cambio de pedido entregado rechazado' =>
        static fn(): bool => !ReglasPedido::puedeCambiarEstado('Entregado', 'Pendiente'),
    'Carrito suma cantidades' => static function (): bool {
        $carrito = new Carrito();
        $carrito->agregar(1, 2);
        $carrito->agregar(1, 3);
        return $carrito->cantidadTotal() === 5;
    },
    'Carrito elimina productos' => static function (): bool {
        $carrito = new Carrito([1 => 2, 2 => 1]);
        $carrito->quitar(1);
        return $carrito->productos() === [2 => 1];
    },
    'Funciones calculan el total' => static function (): bool {
        $lineas = CalculosPedido::agregarSubtotales([
            ['precio' => 800, 'cantidad' => 2],
            ['precio' => 500, 'cantidad' => 3],
        ]);
        return CalculosPedido::total($lineas) === 3100.0;
    },
    'Cola conserva el orden de llegada' => static function (): bool {
        $cola = new ColaPedidos();
        $cola->agregar(['id_pedido' => 11]);
        $cola->agregar(['id_pedido' => 12]);
        return $cola->siguiente()['id_pedido'] === 11 && $cola->siguiente()['id_pedido'] === 12;
    },
];

$aprobadas = 0;
foreach ($pruebas as $nombre => $prueba) {
    try {
        $correcta = $prueba();
    } catch (Throwable $error) {
        $correcta = false;
    }
    echo ($correcta ? 'APROBADA' : 'FALLIDA') . ' | ' . $nombre . PHP_EOL;
    if ($correcta) $aprobadas++;
}
echo 'Resultado: ' . $aprobadas . '/' . count($pruebas) . PHP_EOL;
exit($aprobadas === count($pruebas) ? 0 : 1);
