CREATE DATABASE IF NOT EXISTS bdconcesionario;
USE bdconcesionario;

CREATE TABLE IF NOT EXISTS clientes (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    telefono VARCHAR(15) NOT NULL,
    sexo VARCHAR(10) NOT NULL,
    direccion VARCHAR(100) NOT NULL,
    email VARCHAR(50) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS modelos_autos (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    marca VARCHAR(50) NOT NULL,
    modelo VARCHAR(50) NOT NULL,
    año INT(4) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    color VARCHAR(30),
    imagen_url VARCHAR(255),
    descripcion TEXT,
    disponible BOOLEAN DEFAULT TRUE
);

INSERT INTO modelos_autos (marca, modelo, año, precio, color, imagen_url, descripcion, disponible) VALUES
('Toyota', 'Corolla', 2023, 18500000, 'Blanco', 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?q=80&w=800', 'Sedán familiar con gran eficiencia de combustible.', 1),
('Hyundai', 'Santa Fe', 2024, 26700000, 'Gris', 'https://images.unsplash.com/photo-1592198084033-aade902d1aae?q=80&w=800', 'SUV con amplio espacio y tecnología avanzada.', 1),
('Chevrolet', 'Sail', 2022, 12500000, 'Rojo', 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?q=80&w=800', 'Auto compacto ideal para la ciudad.', 1);
