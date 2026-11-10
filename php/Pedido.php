<?php
require_once __DIR__ . '/Carrito.php';
require_once __DIR__ . '/CalculosPedido.php';

final class Pedido
{
    public static function registrar(mysqli $conexion, int $idUsuario, Carrito $carrito): int
    {
        if ($idUsuario <= 0 || $carrito->estaVacio()) {
            throw new InvalidArgumentException('El carrito no contiene productos válidos.');
        }

        mysqli_begin_transaction($conexion);
        try {
            $lineas = [];
            $consulta = mysqli_prepare($conexion,
                'SELECT id_producto, precio, estado
                 FROM productos
                 WHERE id_producto = ? FOR UPDATE'
            );
            foreach ($carrito->productos() as $idProducto => $cantidad) {
                mysqli_stmt_bind_param($consulta, 'i', $idProducto);
                mysqli_stmt_execute($consulta);
                $resultado = mysqli_stmt_get_result($consulta);
                $producto = mysqli_fetch_assoc($resultado);
                if (!$producto || !ReglasPedido::productoDisponible(
                    $producto['estado'],
                    (float)$producto['precio'],
                    $cantidad
                )) {
                    throw new RuntimeException('Hay productos que ya no están disponibles.');
                }
                $lineas[] = [
                    'id_producto' => $idProducto,
                    'cantidad' => $cantidad,
                    'precio' => (float)$producto['precio'],
                ];
            }
            mysqli_stmt_close($consulta);

            $lineas = CalculosPedido::agregarSubtotales($lineas);
            $total = CalculosPedido::total($lineas);

            $nuevo = mysqli_prepare($conexion, 'INSERT INTO pedidos (id_usuario, total) VALUES (?, ?)');
            mysqli_stmt_bind_param($nuevo, 'id', $idUsuario, $total);
            if (!mysqli_stmt_execute($nuevo)) {
                throw new RuntimeException('No se pudo guardar el pedido.');
            }
            $idPedido = mysqli_insert_id($conexion);
            mysqli_stmt_close($nuevo);

            $detalle = mysqli_prepare($conexion,
                'INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, subtotal)
                 VALUES (?, ?, ?, ?)'
            );
            foreach ($lineas as $linea) {
                $idProducto = $linea['id_producto'];
                $cantidad = $linea['cantidad'];
                $subtotal = $linea['subtotal'];
                mysqli_stmt_bind_param($detalle, 'iiid', $idPedido, $idProducto, $cantidad, $subtotal);
                if (!mysqli_stmt_execute($detalle)) {
                    throw new RuntimeException('No se pudo guardar el detalle del pedido.');
                }
            }
            mysqli_stmt_close($detalle);
            mysqli_commit($conexion);
            return $idPedido;
        } catch (Throwable $error) {
            mysqli_rollback($conexion);
            throw $error;
        }
    }
}
