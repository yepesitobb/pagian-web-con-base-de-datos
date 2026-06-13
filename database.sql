CREATE DATABASE IF NOT EXISTS sistema;
USE sistema;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('administrador', 'invitado') NOT NULL
);

CREATE TABLE contacto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO usuarios (usuario, password, rol) VALUES
('admin', '$2y$10$74tQe0dwIVKyukZIm55SIe1MNWSbsP9URwC86TfJ6e/JpdyaLjzs.', 'administrador'),
('invitado', '$2y$10$0MD/wJpRccWmhrgST/yksOZV6m3RAVVZ9nW/mEicnGKfYUl75q8dW', 'invitado');