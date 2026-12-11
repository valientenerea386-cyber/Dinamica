CREATE DATABASE IF NOT EXISTS dulce_tentacion CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE dulce_tentacion;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    username VARCHAR(20) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20) DEFAULT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(15) NOT NULL UNIQUE,
    nombre VARCHAR(50) NOT NULL,
    descripcion VARCHAR(255),
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    categoria_id INT NOT NULL,
    email_contacto VARCHAR(100) DEFAULT NULL,
    fecha_alta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    estado VARCHAR(20) DEFAULT 'pendiente',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

INSERT IGNORE INTO categorias (nombre, descripcion) VALUES
('Tortas', 'Tortas de cumpleaños y especiales'),
('Cupcakes', 'Cupcakes rellenos y decorados'),
('Alfajores', 'Alfajores artesanales'),
('Galletitas', 'Galletitas y cookies');

INSERT IGNORE INTO productos (codigo, nombre, descripcion, precio, stock, categoria_id) VALUES
('TOR001', 'Torta de chocolate', 'Torta de chocolate para compartir.', 15000.00, 8, (SELECT id FROM categorias WHERE nombre = 'Tortas')),
('TOR002', 'Torta de vainilla', 'Torta suave de vainilla.', 13500.00, 6, (SELECT id FROM categorias WHERE nombre = 'Tortas')),
('CUP001', 'Cupcakes surtidos', 'Caja de seis cupcakes de distintos sabores.', 6500.00, 15, (SELECT id FROM categorias WHERE nombre = 'Cupcakes')),
('ALF001', 'Alfajores de maicena', 'Alfajores artesanales con dulce de leche.', 4200.00, 20, (SELECT id FROM categorias WHERE nombre = 'Alfajores')),
('GAL001', 'Cookies con chips', 'Galletitas con chips de chocolate.', 3800.00, 18, (SELECT id FROM categorias WHERE nombre = 'Galletitas'));
