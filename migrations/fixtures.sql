INSERT INTO roles (id, name) VALUES 
(1, 'ROLE_ADMIN'),
(2, 'ROLE_RH'),
(3, 'ROLE_MANAGER'),
(4, 'ROLE_SALARIE');

INSERT INTO users (id, firstname, lastname, email, password, role_id, manager_id) VALUES
(1, 'Alice', 'Admin', 'admin@test.com', '$2y$13$B.rM2Z...', 1, NULL),
(2, 'Rachel', 'RH', 'rh@test.com', '$2y$13$B.rM2Z...', 2, NULL),
(3, 'Marc', 'Manager', 'manager@test.com', '$2y$13$B.rM2Z...', 3, NULL),
(4, 'Sophie', 'Salarie', 'sophie@test.com', '$2y$13$B.rM2Z...', 4, 3),
(5, 'Jean', 'Salarie', 'jean@test.com', '$2y$13$B.rM2Z...', 4, 3);

INSERT INTO absence_types (id, label, description) VALUES
(1, 'Congés payés', 'Congés annuels légaux'),
(2, 'Maladie', 'Arrêt de travail pour raisons médicales'),
(3, 'RTT', 'Réduction du temps de travail');

INSERT INTO absences (id, start_date, end_date, comment, status, user_id, absence_type_id) VALUES
(1, '2024-06-01 08:00:00', '2024-06-10 18:00:00', 'Vacances d''été', 'EN_ATTENTE', 4, 1),
(2, '2024-05-15 08:00:00', '2024-05-16 18:00:00', 'Rendez-vous médical', 'VALIDEE', 4, 2),
(3, '2024-07-01 08:00:00', '2024-07-15 18:00:00', 'Période de rush', 'REFUSEE', 5, 1);

INSERT INTO validations (id, decision, comment, validated_at, absence_id, user_id) VALUES
(1, 1, 'Bon rétablissement', '2024-05-10 10:00:00', 2, 3),
(2, 0, 'Trop de monde absent sur cette période', '2024-06-15 14:30:00', 3, 3);