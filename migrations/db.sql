CREATE DATABASE IF NOT EXISTS absences_tp;
USE absences_tp;

-- Suppression des tables si elles existent
DROP TABLE IF EXISTS validation;
DROP TABLE IF EXISTS absence;
DROP TABLE IF EXISTS absence_type;
DROP TABLE IF EXISTS user;
DROP TABLE IF EXISTS balance;
DROP TABLE IF EXISTS Role;

-- 1. Table Role
CREATE TABLE Role (
    id_role INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE
);

-- 2. Table balance
CREATE TABLE balance (
    id_balance INT AUTO_INCREMENT PRIMARY KEY,
    year INT NOT NULL,
    allocated_days INT NOT NULL
);

-- 3. Table user
CREATE TABLE user (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    id_role INT NOT NULL,
    id_balance INT NOT NULL,
    manager_id INT NULL, -- Auto-référence pour le manager
    CONSTRAINT fk_user_role FOREIGN KEY (id_role) REFERENCES Role(id_role),
    CONSTRAINT fk_user_balance FOREIGN KEY (id_balance) REFERENCES balance(id_balance),
    CONSTRAINT fk_user_manager FOREIGN KEY (manager_id) REFERENCES user(id_user) ON DELETE SET NULL
);

-- 4. Table absence_type
CREATE TABLE absence_type (
    id_absence_type INT AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(50) NOT NULL,
    description VARCHAR(255) NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    deducts_balance BOOLEAN NOT NULL DEFAULT TRUE,
    id_balance INT NOT NULL,
    CONSTRAINT fk_absence_type_balance FOREIGN KEY (id_balance) REFERENCES balance(id_balance)
);

-- 5. Table absence
CREATE TABLE absence (
    id_absence INT AUTO_INCREMENT PRIMARY KEY,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    comment VARCHAR(255) NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'EN_ATTENTE',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    working_days INT NOT NULL,
    is_locked BOOLEAN NOT NULL DEFAULT FALSE,
    id_user INT NOT NULL,
    id_absence_type INT NOT NULL,
    CONSTRAINT fk_absence_user FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE,
    CONSTRAINT fk_absence_type FOREIGN KEY (id_absence_type) REFERENCES absence_type(id_absence_type) ON DELETE RESTRICT
);

-- 6. Table validation
-- La contrainte UNIQUE sur id_absence garantit la cardinalité 0,1 (une seule validation par absence)
CREATE TABLE validation (
    id_validations INT AUTO_INCREMENT PRIMARY KEY,
    decision BOOLEAN NOT NULL,
    comment VARCHAR(255) NULL,
    validated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_absence INT NOT NULL UNIQUE,
    id_user INT NOT NULL, -- Le manager ou RH qui valide
    CONSTRAINT fk_validation_absence FOREIGN KEY (id_absence) REFERENCES absence(id_absence) ON DELETE CASCADE,
    CONSTRAINT fk_validation_user FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE RESTRICT
);