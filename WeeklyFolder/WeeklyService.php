<?php
/**
 * WeeklyService
 *
 * Gère toutes les opérations liées aux infos de la pâtisserie de la semaine affichée sur la page d'accueil.
 * Fournit des méthodes CRUD et utilise des transactions pour la création.
 */
class WeeklyService {

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Enregistre les infos de la pâtisserie de la semaine en base avec transaction ou écrase les anciennes avec les nouvelles.
     * @param Weekly $weekly
     * @return int ID des infos de la pâtisserie de la semaine créées
     * @throws Exception si une erreur survient
     */
    public function saveWeeklyPastry(Weekly $weekly): int {
        try {
            $this->db->beginTransaction();

            $this->db->exec("DELETE FROM WEEKLY");

            $stmt = $this->db->prepare("
                INSERT INTO WEEKLY 
                (weekly_name, weekly_price, weekly_filmtitle, weekly_filmreal, weekly_filmdate) 
                VALUES (:name, :price, :filmtitle, :filmreal, :filmdate)
            ");

            $stmt->execute([
                ':name'  => $weekly->getWeeklyName(),
                ':price' => $weekly->getWeeklyPrice(),
                ':filmtitle' => $weekly->getWeeklyFilmTitle(),
                ':filmreal'  => $weekly->getWeeklyFilmReal(),
                ':filmdate' => $weekly->getWeeklyFilmDate(),
            ]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Récupère l'unique pâtisserie
     */
    public function getWeeklyPastry(): ?Weekly {
        $stmt = $this->db->query("SELECT * FROM WEEKLY LIMIT 1");
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Weekly($data) : null;
    }
}
?>