CREATE DATABASE IF NOT EXISTS absences;

DROP TABLE IF EXISTS validations;
DROP TABLE IF EXISTS absences;
DROP TABLE IF EXISTS absence_types;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    manager_id INT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_user_role FOREIGN KEY (role_id) REFERENCES roles(id),
    CONSTRAINT fk_user_manager FOREIGN KEY (manager_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE absence_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255) NULL
);

CREATE TABLE absences (
    id INT AUTO_INCREMENT PRIMARY KEY,
    start_date DATETIME NOT NULL,
    end_date DATETIME NOT NULL,
    comment VARCHAR(255) NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'EN_ATTENTE',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    user_id INT NOT NULL,
    absence_type_id INT NOT NULL,
    CONSTRAINT fk_absence_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_absence_type FOREIGN KEY (absence_type_id) REFERENCES absence_types(id) ON DELETE RESTRICT
);

CREATE TABLE validations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    decision BOOLEAN NOT NULL,
    comment VARCHAR(255) NULL,
    validated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    absence_id INT NOT NULL UNIQUE, 
    user_id INT NOT NULL,
    CONSTRAINT fk_validation_absence FOREIGN KEY (absence_id) REFERENCES absences(id) ON DELETE CASCADE,
    CONSTRAINT fk_validation_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);