-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE biblioteca;

-- Tabla de usuarios
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla de libros
CREATE TABLE libros (
    id_libro INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    descripcion TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertar un usuario de prueba (contraseña: admin123)
INSERT INTO usuarios (nombre, correo, contrasena) 
VALUES ('Administrador', 'admin@biblioteca.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insertar libros de ejemplo
INSERT INTO libros (titulo, autor, categoria, descripcion) VALUES
('Cien años de soledad', 'Gabriel García Márquez', 'Ficción', 'Una obra maestra del realismo mágico'),
('El Quijote', 'Miguel de Cervantes', 'Ficción', 'La historia del ingenioso hidalgo'),
('Sapiens', 'Yuval Noah Harari', 'Historia', 'De animales a dioses: Breve historia de la humanidad'),
('1984', 'George Orwell', 'Ficción', 'Una novela distópica sobre el totalitarismo'),
('Breve historia del tiempo', 'Stephen Hawking', 'Ciencia', 'Del big bang a los agujeros negros'),
('El principito', 'Antoine de Saint-Exupéry', 'Infantil', 'Un cuento filosófico y poético'),
('Homo Deus', 'Yuval Noah Harari', 'Historia', 'Breve historia del mañana'),
('La sombra del viento', 'Carlos Ruiz Zafón', 'Ficción', 'Un misterio en la Barcelona de posguerra');