<?php
require_once __DIR__ . '/../php/ColaPedidos.php';
require_once __DIR__ . '/../php/CalculosPedido.php';

echo 'Cantidad,Tiempo promedio (ms),Pedidos procesados' . PHP_EOL;
foreach ([10, 50, 100] as $cantidad) {
    $tiempos = [];
    $procesados = 0;
    for ($repeticion = 0; $repeticion < 20; $repeticion++) {
        $inicio = microtime(true);
        $cola = new ColaPedidos();
        for ($id = 1; $id <= $cantidad; $id++) {
            $cola->agregar(['id_pedido' => $id, 'lineas' => [
                ['precio' => 800.0, 'cantidad' => 2],
                ['precio' => 500.0, 'cantidad' => 1],
            ]]);
        }
        $procesados = 0;
        while (($pedido = $cola->siguiente()) !== null) {
            $lineas = CalculosPedido::agregarSubtotales($pedido['lineas']);
            CalculosPedido::total($lineas);
            $procesados++;
        }
        $tiempos[] = (microtime(true) - $inicio) * 1000;
    }
    $promedio = array_sum($tiempos) / count($tiempos);
    echo $cantidad . ',' . number_format($promedio, 4, '.', '') . ',' . $procesados . PHP_EOL;
}
