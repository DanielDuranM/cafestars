USE cafestars;

ALTER TABLE usuarios
    MODIFY COLUMN rol ENUM('cliente','empleado','admin') NOT NULL DEFAULT 'cliente';

CREATE INDEX idx_pedidos_estado_fecha ON pedidos (estado, fecha_pedido);
CREATE INDEX idx_pedidos_usuario_fecha ON pedidos (id_usuario, fecha_pedido);
