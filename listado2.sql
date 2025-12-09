CREATE DATABASE listado2;
USE listado2;

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE
);

INSERT INTO categorias (nombre) VALUES
    ('Periferico'),
    ('Procesador'),
    ('Gráfica'),
    ('Placa base'),
    ('Memoria RAM');

CREATE TABLE productos (
    codigo VARCHAR(50) NOT NULL PRIMARY KEY,
    descripcion VARCHAR(255) NOT NULL,
    id_categoria INT NOT NULL, 
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id)
);

INSERT INTO productos (codigo, descripcion, id_categoria, precio, stock) VALUES
    ('P001', 'Ratón Logitech G PRO X SUPERLIGHT 2', (SELECT id FROM categorias WHERE nombre = 'Periferico'), 139.99, 4),
    ('P002', 'Teclado inalámbrico Logitech G PRO X TKL LIGHTSPEED', (SELECT id FROM categorias WHERE nombre = 'Periferico'), 166.47, 3),
    ('P003', 'AMD Ryzen 5 7600X', (SELECT id FROM categorias WHERE nombre = 'Procesador'), 174.84, 10),
    ('P004', 'Gigabyte GeForce RTX 4060 WINDFORCE OC 8GB', (SELECT id FROM categorias WHERE nombre = 'Gráfica'), 358.50, 7),
    ('P005', 'Asus ROG Astral GeForce RTX 5090 OC 32GB GDDR7', (SELECT id FROM categorias WHERE nombre = 'Gráfica'), 3259.90, 2),
    ('P006', 'Monitor LG UltraGear 27" QHD 165Hz', (SELECT id FROM categorias WHERE nombre = 'Periferico'), 299.99, 15),
    ('P007', 'Auriculares SteelSeries Arctis Nova 7', (SELECT id FROM categorias WHERE nombre = 'Periferico'), 179.90, 22),
    ('P008', 'Intel Core i7-14700K', (SELECT id FROM categorias WHERE nombre = 'Procesador'), 429.90, 8),
    ('P009', 'AMD Ryzen 9 7950X3D', (SELECT id FROM categorias WHERE nombre = 'Procesador'), 599.99, 5),
    ('P010', 'Gigabyte B650 AORUS ELITE AX', (SELECT id FROM categorias WHERE nombre = 'Placa base'), 219.90, 11),
    ('P011', 'MSI MAG Z790 TOMAHAWK WIFI', (SELECT id FROM categorias WHERE nombre = 'Placa base'), 289.99, 7),
    ('P012', 'Corsair Vengeance DDR5 32GB (2x16GB) 6000MHz', (SELECT id FROM categorias WHERE nombre = 'Memoria RAM'), 129.99, 40),
    ('P013', 'G.Skill Trident Z5 RGB DDR5 64GB (2x32GB) 6400MHz', (SELECT id FROM categorias WHERE nombre = 'Memoria RAM'), 249.90, 10),
    ('P014', 'Sapphire PULSE AMD Radeon RX 7800 XT 16GB', (SELECT id FROM categorias WHERE nombre = 'Gráfica'), 549.90, 6),
    ('P015', 'Zotac GeForce RTX 4070 SUPER Twin Edge 12GB', (SELECT id FROM categorias WHERE nombre = 'Gráfica'), 659.90, 9),
    ('P016', 'Webcam Logitech C920 HD Pro', (SELECT id FROM categorias WHERE nombre = 'Periferico'), 79.99, 30),
    ('P017', 'Intel Core i5-14600K', (SELECT id FROM categorias WHERE nombre = 'Procesador'), 319.90, 12),
    ('P018', 'Asus TUF GAMING A620M-PLUS', (SELECT id FROM categorias WHERE nombre = 'Placa base'), 149.90, 18),
    ('P019', 'Kingston FURY Renegade DDR4 32GB (2x16GB) 3600MHz', (SELECT id FROM categorias WHERE nombre = 'Memoria RAM'), 89.90, 35),
    ('P020', 'Alfombrilla Razer Goliathus Extended', (SELECT id FROM categorias WHERE nombre = 'Periferico'), 34.99, 50),
    ('P021', 'MSI GeForce RTX 4050 Ventus 6GB', (SELECT id FROM categorias WHERE nombre = 'Gráfica'), 249.90, 25),
    ('P022', 'Asus ROG STRIX X670E-F GAMING WIFI', (SELECT id FROM categorias WHERE nombre = 'Placa base'), 459.90, 4),
    ('P023', 'TeamGroup T-Force Delta RGB DDR5 32GB 7200MHz', (SELECT id FROM categorias WHERE nombre = 'Memoria RAM'), 144.99, 14);
    
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR (16) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    nombre_real VARCHAR(50) NOT NULL,
    apellido_real VARCHAR(50) NOT NULL,
    rol INT (1) NOT NULL
);

INSERT INTO usuarios (usuario, clave, nombre_real, apellido_real, rol) 
VALUES 
    ('pepe', SHA2('1234', 256), 'Pepe', 'Navarro', 1),
    ('rafa', SHA2('rafa', 256), 'Rafael', 'Álvarez', 1),
    ('erika', SHA2('pass', 256), 'Erika', 'de la Cerda', 0);