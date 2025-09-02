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