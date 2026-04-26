-- CREATE DATABASE IF NOT EXISTS agora_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE agora_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS ticket_labels, labels, comments, tickets, users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    pass_hash VARCHAR(255) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    role ENUM('student', 'tutor') NOT NULL DEFAULT 'student',
    language ENUM('fr','en','es') NOT NULL DEFAULT 'fr',
    picture INT NOT NULL DEFAULT 1,
    color_banner VARCHAR(6) NOT NULL DEFAULT '3C6F06',

    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author_id INT NOT NULL,
    assign_to INT,
    title VARCHAR(150) NOT NULL,
    content TEXT NOT NULL,

    category ENUM('CM', 'TD', 'TP') NOT NULL,
    priority ENUM('Basse', 'Moyenne', 'Haute') NOT NULL,
    status ENUM('Ouvert', 'En cours', 'Resolu') NOT NULL DEFAULT 'Ouvert',

    visibility TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assign_to) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,
    author_id INT NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE labels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    color VARCHAR(7) DEFAULT '#6c757d'
);

CREATE TABLE ticket_labels (
    ticket_id INT NOT NULL,
    label_id INT NOT NULL,
    PRIMARY KEY (ticket_id, label_id),
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (label_id) REFERENCES labels(id) ON DELETE CASCADE
);
