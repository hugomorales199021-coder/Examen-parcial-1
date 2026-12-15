CREATE DATABASE IF NOT EXISTS restaurante_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurante_db;

-- Tabla Menus solicitada
CREATE TABLE Menus (
    menu_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    disponible TINYINT(1) DEFAULT 1
);

-- Tabla Clientes solicitada
CREATE TABLE Clientes (
    cliente_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    telefono VARCHAR(20)
);

-- Tabla Ordenes (Cabecera)
CREATE TABLE Ordenes (
    orden_id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10, 2) DEFAULT 0.00,
    estado ENUM('Pendiente', 'Completada', 'Cancelada') DEFAULT 'Pendiente',
    FOREIGN KEY (cliente_id) REFERENCES Clientes(cliente_id) ON DELETE CASCADE
);

-- Tabla Detalle_Orden (Relación N:M entre Ordenes y Menus)
CREATE TABLE Detalle_Orden (
    detalle_id INT AUTO_INCREMENT PRIMARY KEY,
    orden_id INT NOT NULL,
    menu_id INT NOT NULL,
    cantidad INT NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (orden_id) REFERENCES Ordenes(orden_id) ON DELETE CASCADE,
    FOREIGN KEY (menu_id) REFERENCES Menus(menu_id)
);

-- Datos de prueba
INSERT INTO Menus (nombre, descripcion, precio, disponible) VALUES
('Lomo Saltado', 'Trozos de res salteados con cebolla, tomate, papas fritas y arroz', 12.50, 1),
('Ceviche Mixto', 'Pescado y mariscos frescos marinados en limón con camote y cancha', 14.00, 1),
('Jugo de Maracuyá', 'Vaso grande natural refrescante', 3.50, 1);

INSERT INTO Clientes (nombre, apellido, email, telefono) VALUES
('Carlos', 'Mendoza', 'carlos@email.com', '0991234567'),
('Ana', 'Torres', 'ana@email.com', '0987654321');
