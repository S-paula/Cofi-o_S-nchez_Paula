CREATE DATABASE IF NOT EXISTS dwes_t3_library_manager
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE dwes_t3_library_manager;

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL
);

INSERT INTO books (title, author) VALUES
    ('La Biblia', 'Varios'),
    ('Kamasutra', 'Anónimo'),
    ('Teo va a la escuela', 'Violeta Denou'),
    ('Teo va al parque', 'Violeta Denou'),
    ('My Little Pony aprende PHP', 'Johnny Ramírez')
;