
CREATE database barberia;

use barberia;

-- Tabla de usuarios (login)
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    correo VARCHAR(100) UNIQUE,
    telefono VARCHAR(20),
    estado ENUM('activo','inactivo') DEFAULT 'activo',
    password VARCHAR(255), -- encriptada
    rol ENUM('cliente','barbero','admin') NOT NULL DEFAULT 'cliente'
);

-- Tabla de clientes (info adicional de clientes)
CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNIQUE,
    foto_perfil VARCHAR(255),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

-- Tabla de barberos (info adicional de barberos)
CREATE TABLE barberos (
    id_barbero INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNIQUE,
    foto_barbero VARCHAR(255), -- ruta de la foto del barbero
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

-- Tabla de servicios
CREATE TABLE servicios (
    id_servicio INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    precio DECIMAL(10,2),
    duracion INT, -- en minutos
    estado ENUM('activo','inactivo') DEFAULT 'activo',
    foto_servicio VARCHAR(255) -- ruta de la foto del servicio
);

-- Tabla de citas
CREATE TABLE citas (
    id_cita INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT,
    id_barbero INT,
    id_servicio INT,
    fecha DATE,
    hora TIME,
    estado ENUM('pendiente','completada','cancelada') DEFAULT 'pendiente',
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_barbero) REFERENCES barberos(id_barbero),
    FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio)
);
