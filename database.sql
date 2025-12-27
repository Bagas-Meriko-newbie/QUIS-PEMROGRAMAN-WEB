CREATE DATABASE quis_login;
USE quis_login;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

INSERT INTO users VALUES
(NULL, 'admin', MD5('admin123'));
