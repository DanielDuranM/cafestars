CREATE DATABASE IF NOT EXISTS cafestars CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE cafestars;
CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(50) NOT NULL,
    correo VARCHAR(100) UNIQUE NOT NULL,
    contrasena VARCHAR(255) NOT NULL,
    rol ENUM('cliente','empleado','admin') DEFAULT 'cliente',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    tipo ENUM('Café','Queque','Bebida','Otro') DEFAULT 'Café',
    precio DECIMAL(10,2) NOT NULL,
    estado ENUM('Activo','Inactivo') DEFAULT 'Activo',
    descripcion TEXT,
    creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    fecha_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('Pendiente','Preparando','Listo','Entregado','Cancelado') DEFAULT 'Pendiente',
    total DECIMAL(10,2) DEFAULT 0,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    INDEX idx_pedidos_estado_fecha (estado, fecha_pedido),
    INDEX idx_pedidos_usuario_fecha (id_usuario, fecha_pedido)
);
CREATE TABLE IF NOT EXISTS detalle_pedidos (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT DEFAULT 1,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido) ON DELETE CASCADE,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);
CREATE TABLE IF NOT EXISTS favoritos (
    id_favorito INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_producto INT NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto),
    CONSTRAINT unq_favorito UNIQUE (id_usuario, id_producto)
);
INSERT INTO productos (nombre,tipo,precio,estado,descripcion) VALUES
('Espresso','Café',500.00,'Activo','Café espresso concentrado'),
('Cappuccino','Café',800.00,'Activo','Cappuccino con leche espumosa'),
('Queque de vainilla','Queque',600.00,'Activo','Queque casero de vainilla'),
('Smoothie de fresa','Bebida',700.00,'Activo','Smoothie natural de fresa');
