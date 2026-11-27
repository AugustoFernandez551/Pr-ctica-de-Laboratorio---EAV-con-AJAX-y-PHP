CREATE DATABASE IF NOT EXISTS laboratorio_eav_ajax CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE laboratorio_eav_ajax;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS valores_productos;
DROP TABLE IF EXISTS productos;
DROP TABLE IF EXISTS atributos;
DROP TABLE IF EXISTS categorias;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    id_categoria INT NOT NULL,
    CONSTRAINT fk_productos_categoria FOREIGN KEY (id_categoria) REFERENCES categorias(id)
) ENGINE=InnoDB;

CREATE TABLE atributos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE valores_productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_producto INT NOT NULL,
    id_atributo INT NOT NULL,
    valor VARCHAR(150) NOT NULL,
    CONSTRAINT fk_valores_productos_producto FOREIGN KEY (id_producto) REFERENCES productos(id),
    CONSTRAINT fk_valores_productos_atributo FOREIGN KEY (id_atributo) REFERENCES atributos(id)
) ENGINE=InnoDB;

INSERT INTO categorias (id, nombre) VALUES
(1, 'Ropa de Hombre'),
(2, 'Teléfonos');

INSERT INTO atributos (id, nombre) VALUES
(1, 'Marca'),
(2, 'Color'),
(3, 'Talla'),
(4, 'Año'),
(5, 'Sist. Operativo'),
(6, 'Almacenamiento');

INSERT INTO productos (id, nombre, id_categoria) VALUES
(1, 'Polo Casual', 1),
(2, 'Smartphone X1', 2),
(3, 'Camisa Oxford', 1),
(4, 'Pantalón Chino', 1),
(5, 'Casaca Denim', 1),
(6, 'Camiseta Básica', 1),
(7, 'iPhone 16', 2),
(8, 'Xiaomi Redmi Note 14', 2),
(9, 'Motorola Edge 50', 2),
(10, 'Google Pixel 9', 2);

INSERT INTO valores_productos (id_producto, id_atributo, valor) VALUES
-- Ropa de Hombre
(1, 1, 'Lacoste'), (1, 2, 'Rojo'), (1, 3, 'L'),
(3, 1, 'Lacoste'), (3, 2, 'Blanco'), (3, 3, 'M'),
(4, 1, 'Dockers'), (4, 2, 'Beige'), (4, 3, '32'),
(5, 1, 'Levis'), (5, 2, 'Azul'), (5, 3, 'L'),
(6, 1, 'Nike'), (6, 2, 'Negro'), (6, 3, 'M'),
-- Teléfonos
(2, 1, 'Samsung'), (2, 4, '2025'), (2, 5, 'Android 15'), (2, 6, '256GB'), (2, 2, 'Azul'),
(7, 1, 'Apple'), (7, 4, '2025'), (7, 5, 'iOS 18'), (7, 6, '128GB'), (7, 2, 'Negro'),
(8, 1, 'Xiaomi'), (8, 4, '2025'), (8, 5, 'Android 15'), (8, 6, '256GB'), (8, 2, 'Verde'),
(9, 1, 'Motorola'), (9, 4, '2025'), (9, 5, 'Android 15'), (9, 6, '256GB'), (9, 2, 'Azul'),
(10, 1, 'Google'), (10, 4, '2025'), (10, 5, 'Android 15'), (10, 6, '128GB'), (10, 2, 'Blanco');
