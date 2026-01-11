INSERT INTO `cameo_db`.`ACTIVITY`
(`activity_title`, `activity_type`, `activity_start`, `activity_end`, `activity_places`, `activity_price`, `activity_description`, `activity_contributor`)
VALUES

('Atelier Écriture Créative 1', 'workshop', '2026-01-10 14:00:00', '2026-01-10 15:00:00', 10, 15.00, `Atelier d'écriture pour stimuler votre créativité.`, `Mathilde`),
('Atelier Écriture Créative 2', 'workshop', '2026-01-17 16:00:00', '2026-01-17 17:00:00', 10, 15.00, `Atelier d'écriture pour stimuler votre créativité.`, `Charlotte`),
('Atelier Écriture Créative 3', 'workshop', '2026-01-24 18:00:00', '2026-01-24 19:00:00', 10, 15.00, `Atelier d'écriture pour stimuler votre créativité.`, ``),

('Atelier Couture Débutants', 'workshop', '2026-02-05 10:00:00', '2026-02-05 12:00:00', 3, 25.00, 'Apprenez les bases de la couture en petit groupe.', ``),
('Atelier Couture Avancés', 'workshop', '2026-02-12 14:00:00', '2026-02-12 16:00:00', 3, 25.00, 'Perfectionnez vos techniques de couture.', ``),

('Atelier Cuisine Italienne', 'workshop', '2026-02-20 11:00:00', '2026-02-20 12:30:00', 5, 30.00, 'Préparez de délicieux plats italiens.', ``),
('Atelier Pâtisserie', 'workshop', '2026-02-27 15:00:00', '2026-02-27 16:30:00', 5, 30.00, 'Apprenez à réaliser de savoureuses pâtisseries.', ``),

('Blind Test Musical', 'event', '2026-03-05 19:00:00', '2026-03-05 21:00:00', NULL, 0.00, 'Venez tester vos connaissances musicales en équipe.', `John`),

('Festival de Tatouage', 'event', '2026-03-15 10:00:00', '2026-03-15 18:00:00', NULL, 50.00, `Rencontrez des tatoueurs et découvrez l'univers du tatouage.`, ``),

('Dédicace de Livre avec Auteur', 'event', '2026-03-22 14:00:00', '2026-03-22 16:00:00', NULL, 0.00, 'Rencontrez un auteur et obtenez sa dédicace.', ``);
