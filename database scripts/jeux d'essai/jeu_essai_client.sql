INSERT INTO `cameo_db`.`CLIENT`
  (`client_firstname`, `client_lastname`, `client_mail`, `client_telephone`, `client_newsletter_agreement`, `client_password`, `product_id`)
VALUES
  ('Alice',    'Martin',   'alice.martin@example.com',   '0612345678', 1, 'motdepasse1', 5),
  ('Benoît',   'Legrand',  'benoit.legrand@example.com', '0698765432', 0, 'bonjour123',  NULL),
  ('Camille',  'Dupont',   'camille.dupont@example.com', '0633344556', 1, 'camillepwd',  1),
  ('David',    'Moreau',   'david.moreau@example.com',   NULL,         0, 'pass1234',    6),
  ('Élodie',   'Roux',     'elodie.roux@example.com',    '0677889900', 1, 'elodiePwd!',  NULL),
  ('François', 'Petit',    'francois.petit@example.com', '0644556677', 0, 'francois',    7),
  ('Graziella','Nadal',    'graziella.nadal@example.com','0622334455', 1, 'grazpwd',     2),
  ('Hugo',     'Bernard',  'hugo.bernard@example.com',   '0655123412', 0, 'hugo2025',    3),
  ('Inès',     'Faure',    'ines.faure@example.com',     '0611223344', 1, 'inespass',    NULL),
  ('Julien',   'Lopez',    'julien.lopez@example.com',   '0688776655', 0, 'julienpwd',   4);


INSERT INTO `cameo_db`.`CLIENT`
  (`client_firstname`, `client_lastname`, `client_mail`, `client_telephone`, `client_newsletter_agreement`, `client_password`, `product_id`)
VALUES
  ('Alice',   'Martin',  'alice.martin@example.com',  '0612345678', 1, '$2y$10$wN9iJqM.pZ9Lq2X8yU5u4.VvH2hQ8O0xY3hT4iF7/gA/tL1uG0oM2', 5),
  ('Benoît',  'Legrand', 'benoit.legrand@example.com', '0698765432', 0, '$2y$10$zS7kG1fM4hT6jP2qR9vC5wX0yL3bN8aE/cI0dF4hJ7gK8eI9lO3m',  NULL),
  ('Camille', 'Dupont',  'camille.dupont@example.com', '0633344556', 1, '$2y$10$rY2oZ7pU3xW4sA9vB6qD8nJ1mC0hK5eL7tI9uF3gY5jH8lM0oP1q',  1),
  ('David',   'Moreau',  'david.moreau@example.com',  NULL,         0, '$2y$10$eT4jI7lK9oP3qR6sU0vW1bX5yZ8aC2dE/fG3hJ6kL9mN2oP5qR8s',   6),
  ('Élodie',  'Roux',    'elodie.roux@example.com',   '0677889900', 1, '$2y$10$uV1wX4yZ7aB9cD2eF5gH8iJ0kL3mN6oP9qR2sT5uV8wX0yZ3aB6c', NULL),
  ('François', 'Petit',  'francois.petit@example.com', '0644556677', 0, '$2y$10$hK5eI8lM0oP3qR6sU9vW1bX4yZ7aC0dE/fG3hJ6kL9mN2oP5qR8s',   7),
  ('Graziella','Nadal',  'graziella.nadal@example.com','0622334455', 1, '$2y$10$sC0dF3gH6jK9lM2oP5qR8sU1vW4xY7zB0aC3dE/fG6hJ9kL2mN5oP',    2),
  ('Hugo',    'Bernard', 'hugo.bernard@example.com',  '0655123412', 0, '$2y$10$mD9nO2pQ5rS8tU1vW4xY7zB0aC3dE/fG6hJ9kL2mN5oP8qR1sT4u',   3),
  ('Inès',    'Faure',   'ines.faure@example.com',    '0611223344', 1, '$2y$10$yB6qD9nJ1mC0hK5eL7tI9uF3gY5jH8lM0oP1qR4sT7uV0wX3yZ6a',   NULL),
  ('Julien',  'Lopez',   'julien.lopez@example.com',  '0688776655', 0, '$2y$10$aE3bC6dF9gH2jK5lM8oP1qR4sT7uV0wX3yZ6aB9cD2eF5gH8iJ0k',  4);