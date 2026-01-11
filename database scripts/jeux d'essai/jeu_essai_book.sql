INSERT INTO `cameo_db`.`booking` (`client_id`, `activity_id`, 'created_at', 'updated_at') VALUES
-- Alice Martin réserve un atelier d'écriture et un atelier de cuisine
(1, 1),
(1, 7),

-- Benoît Legrand participe au Blind Test gratuit
(2, 9),

-- Camille Dupont participe à un atelier d'écriture
(3, 2),

-- David Moreau participe à un atelier couture
(4, 4),

-- Élodie Roux participe à un atelier pâtisserie et à la dédicace de livre
(5, 8),
(5, 10),

-- François Petit participe au festival de tatouage
(6, 9),

-- Graziella Nadal participe à un atelier couture et à un atelier d'écriture
(7, 3),
(7, 5),

-- Hugo Bernard participe à un atelier pâtisserie
(8, 8),

-- Inès Faure participe au Blind Test
(9, 9),

-- Julien Lopez participe à un atelier d'écriture et à la dédicace de livre
(10, 2),
(10, 10);

INSERT INTO `cameo_db`.`booking` 
  (`client_id`, `activity_id`, `created_at`, `updated_at`) 
VALUES
-- Alice Martin réserve un atelier d'écriture et un atelier de cuisine
(1, 1, '2025-02-15 10:30:00', '2025-05-20 14:15:00'),
(1, 7, '2025-03-01 15:45:00', '2025-03-01 15:45:00'),

-- Benoît Legrand participe au Blind Test gratuit
(2, 9, '2025-01-20 08:00:00', '2025-01-20 08:00:00'),

-- Camille Dupont participe à un atelier d'écriture
(3, 2, '2025-04-10 11:10:00', '2025-07-05 09:30:00'),

-- David Moreau participe à un atelier couture
(4, 4, '2025-06-25 14:00:00', '2025-06-25 14:00:00'),

-- Élodie Roux participe à un atelier pâtisserie et à la dédicace de livre
(5, 8, '2025-07-01 16:20:00', '2025-08-15 11:45:00'),
(5, 10, '2025-07-03 12:00:00', '2025-07-03 12:00:00'),

-- François Petit participe au festival de tatouage
(6, 9, '2025-09-05 09:30:00', '2025-09-05 09:30:00'),

-- Graziella Nadal participe à un atelier couture et à un atelier d'écriture
(7, 3, '2025-10-10 13:50:00', '2025-10-10 13:50:00'),
(7, 5, '2025-10-12 10:15:00', '2025-11-01 10:00:00'),

-- Hugo Bernard participe à un atelier pâtisserie
(8, 8, '2025-11-20 18:00:00', '2025-11-20 18:00:00'),

-- Inès Faure participe au Blind Test
(9, 9, '2025-12-01 10:40:00', '2025-12-01 10:40:00'),

-- Julien Lopez participe à un atelier d'écriture et à la dédicace de livre
(10, 2, '2025-12-05 17:00:00', '2025-12-05 17:00:00'),
(10, 10, '2025-12-10 11:25:00', '2025-12-10 11:25:00');