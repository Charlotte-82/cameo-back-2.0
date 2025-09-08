<?php
require_once __DIR__ . '/../models/collectionModel.php';

class CollectionService {
    private PDO $conn;

   public function __construct(PDO $db) {
        $this->conn = $db;
    }

public function getAllCollections(): array {
    $query = "SELECT id, nom FROM collections";
    $stmt = $this->conn->query($query);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getCollectionAndItsProducts(int $collectionId): array {
    // La table de correspondance est correcte.
    $idMapping = [
        'boissons_froides' => 'id_boissonsfroides',
        'boissons_chaudes' => 'id_boissonschaudes',
        'cake' => 'id_cake',
        'glaces' => 'id_glace',
        'thes_infusions' => 'id'
    ];

    // Utilisation de requêtes préparées pour la sécurité
    $stmtCollection = $this->conn->prepare("SELECT id, nom FROM collections WHERE id = ? LIMIT 1");
    $stmtCollection->execute([$collectionId]);
    $collectionInfo = $stmtCollection->fetch(PDO::FETCH_ASSOC);

    if (!$collectionInfo) {
        return [];
    }

    $stmtProduits = $this->conn->prepare("SELECT produit_id, nom_table_produit FROM collection_produits WHERE collection_id = ?");
    $stmtProduits->execute([$collectionId]);
    $produitsLies = $stmtProduits->fetchAll(PDO::FETCH_ASSOC);

    $resultatFinal = [
        'info_collection' => $collectionInfo,
        'produits' => []
    ];

    foreach ($produitsLies as $produit) {
        $idProduit = $produit['produit_id'];
        $nomTable = $produit['nom_table_produit'];
        
        // Correction de l'inversion des noms de variable
        $idColumnName = $idMapping[$nomTable] ?? 'id';
        
        // Requête correcte : FROM la table, WHERE la bonne colonne
        $queryDetails = "SELECT * FROM `$nomTable` WHERE `$idColumnName` = ?";
        
        // Utilisation de requêtes préparées
        $stmtDetails = $this->conn->prepare($queryDetails);
        $stmtDetails->execute([$idProduit]);
        $produitDetails = $stmtDetails->fetch(PDO::FETCH_ASSOC);

        if ($produitDetails) {
            $produitDetails['type_produit'] = $nomTable;
            $resultatFinal['produits'][] = $produitDetails;
        }
    }
    
    return $resultatFinal;
}

public function createCollection(string $nom, array $produits): bool {
    try {
        $this->conn->beginTransaction();
        
        // Utilisation de requêtes préparées pour la sécurité
        $stmtCreate = $this->conn->prepare("INSERT INTO collections (nom) VALUES (?)");
        $stmtCreate->execute([$nom]);
        $newCollectionId = $this->conn->lastInsertId();

        foreach ($produits as $produit) {
            $produitId = $produit['id'];
            $nomTable = $produit['type'];
            
            $stmtLier = $this->conn->prepare("INSERT INTO collection_produits (collection_id, produit_id, nom_table_produit) VALUES (?, ?, ?)");
            $stmtLier->execute([$newCollectionId, $produitId, $nomTable]);
        }
        
        $this->conn->commit();
        return true;
    } catch (Exception $e) {
        $this->conn->rollBack();
        return false;
    }
}

    public function updateCollection(int $id, array $produits): bool {
        try {
            $this->conn->beginTransaction();
            
            $queryDelete = "DELETE FROM collection_produits WHERE collection_id = $id";
            $this->conn->exec($queryDelete);

            foreach ($produits as $produit) {
                $produitId = $produit['id'];
                $nomTable = $produit['table'];
                $queryLier = "INSERT INTO collection_produits (collection_id, produit_id, nom_table_produit) VALUES ($id, $produitId, '$nomTable')";
                $this->conn->exec($queryLier);
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function deleteCollection(int $id): bool {
        try {
            $query = "DELETE FROM collections WHERE id = $id";
            $this->conn->exec($query);
            
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public function getCollectionByNom(string $nom) {
    $stmt = $this->conn->prepare("SELECT id FROM collections WHERE name = ?");
    $stmt->execute([$nom]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        return $this->getCollectionAndItsProducts($result['id']);
    }
    return null;
}

}
?>