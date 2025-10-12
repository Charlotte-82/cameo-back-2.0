CREATE TABLE collections (
    id INT AUTO_INCREMENT,
    nom VARCHAR(150),
    PRIMARY KEY(id)
);

CREATE TABLE collection_produits (
    collection_id INT,
    produit_id INT,
    nom_table_produit VARCHAR(50),
    FOREIGN KEY (collection_id) REFERENCES collections(id) ON DELETE CASCADE
);

CREATE TABLE thes_infusions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2),
    categorie VARCHAR(150)
    ingredients TEXT
)

INSERT INTO thes_infusions (id, name, price, categorie, ingredients) VALUES
(1, 'The Crown', 3, 'thé noir', 'thé noir, bleuet, huile essentielle de bergamote'),
(2, 'Indian Palace', 3, 'thé noir', 'thé noir darjeeling'),
(3, 'Le Cercle des Poètes Disparus', 3, 'thé noir', 'thé noir, écorces de citron et d''orange, cannelle, cardamome, girofle, huile essentielle d''orange'),
(4, 'Titanic', 3, 'thé noir', 'thé noir, rose, huile essentielle de bergamote'),
(5, 'Le Parfum', 3, 'thé noir, lavandin de France'),
(6, 'Huit femmes', 3, 'thé noir', 'thé noir, cannelle, cardamome, fenouil, gingembre, badiane'),
(7, 'Les filles du Dr March', 3, 'thé vert', 'thé vert, orange, gingembre, cannelle, cardamome, huile essentielle d''orange'),
(8, 'Anne with an E', 3, 'thé vert', 'thé vert, thé noir, pomme, amande, cannelle, badiane'),
(9, 'Le Château de ma Mère', 3, 'thé vert', 'thé vert, romarin, citron écorce, origan, cassissier, thym, pamplemousse'),
(10, 'Les Citronniers', 3, 'thé vert', 'thé vert, citron, huile essentielle de citron, soucis'),
(11, 'La Source des Femmes', 3, 'thé vert', 'thé vert, menthe verte, menthe poivrée'),
(12, 'Midsommar', 3, 'rooïbos', 'rooïbos, citronnelle, pomme, camomille, lavandin'),
(13, 'Les Émotifs Anonymes', 3, 'rooïbos', 'rooïbos, cacao, cannelle, genièvre'),
(14, 'Big Fish', 3, 'rooïbos', 'rooïbos, pomme, cannelle, cardamome, badiane'),
(15, 'Winnie l''Ourson', 3, 'rooïbos', 'infusion d''arbre à miel semblable au rooïbos'),
(16, 'The Holiday', 3, 'infusion', 'cannelle, orange, pomme, cardamome, bleuet, huile essentielle d''orange'),
(17, 'Il Était Une Fois', 3, 'infusion', 'hibiscus, cynorhodon, cassis, myrtille, fraise, cassissier'),
(18, 'Edmond', 3, 'infusion', 'verveine'),
(19, 'Anna et le Roi', 3, 'infusion', 'coco, pomme, citronnelle, menthe verte, sureau'),
(20, 'Makanai', 3, 'thé vert', 'thé vert bacha, grain de riz soufflé')

CREATE TABLE full_cakes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR (250) NOT NULL,
    price DECIMAL (10, 2),
    photo_filename VARCHAR (250)
)

-- ALTER TABLE user RENAME users;

-- CREATE TABLE users_backup AS SELECT * FROM users;

ALTER TABLE users
  CHANGE COLUMN id_cake cake_id INT NULL;

ALTER TABLE users DROP FOREIGN KEY users_ibfk_1;

ALTER TABLE users
  ADD COLUMN cake_type ENUM('sliced','full') NOT NULL DEFAULT 'sliced' AFTER cake_id;