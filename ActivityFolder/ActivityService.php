<?php
/**
 * ActivityService
 *
 * Gère toutes les opérations liées aux activités organisées par le salon de thé.
 * Fournit des méthodes CRUD et utilise des transactions pour la création et la mise à jour.
 */
class ActivityService {

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Crée une activité en base avec transaction.
     * @param Activity $activity
     * @return int ID de l'activité créée
     * @throws Exception si une erreur survient
     */
    public function create(Activity $activity): int {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO ACTIVITY
                (activity_title, activity_type, activity_start, activity_end, activity_places, activity_price, activity_description, activity_contributor, activity_featured)
                VALUES (:title, :type, :start, :end, :places, :price, :description, :contributor, :featured)
            ");

            $stmt->execute([
                ':title'  => $activity->getActivityTitle(),
                ':type'   => $activity->getActivityType(),
                ':start'       => $activity->getActivityStart()->format('Y-m-d H:i:s'),
                ':end'        => $activity->getActivityEnd()->format('Y-m-d H:i:s'),
                ':places' => $activity->getActivityPlaces(),
                ':price'  => $activity->getActivityPrice(),
                ':description' => $activity->getActivityDescription(),
                ':contributor' => $activity->getActivityContributor(),
                ':featured' => $activity->getActivityFeatured()
            ]);

            $activityId = (int)$this->db->lastInsertId();
            $this->db->commit();

            return $activityId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Met à jour une activité avec transaction.
     * @param Activity $activity
     * @return bool succès
     * @throws Exception
     */
    public function update(Activity $activity): bool {
        if ($activity->getActivityId() === 0) {
            throw new InvalidArgumentException("Impossible de mettre à jour une activité sans ID.");
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                UPDATE ACTIVITY SET
                    activity_title = :title,
                    activity_type  = :type,
                    activity_start = :start,
                    activity_end = :end,
                    activity_places = :places,
                    activity_price = :price,
                    activity_description = :description,
                    activity_contributor = :contributor,
                    activity_featured = :featured
                WHERE id_activity = :id
            ");

            $success = $stmt->execute([
                ':title' => $activity->getActivityTitle(),
                ':type'  => $activity->getActivityType(),
                ':start'      => $activity->getActivityStart() instanceof DateTime 
                          ? $activity->getActivityStart()->format('Y-m-d H:i:s') 
                          : $activity->getActivityStart(),
                ':end'       => $activity->getActivityEnd() instanceof DateTime 
                          ? $activity->getActivityEnd()->format('Y-m-d H:i:s') 
                          : $activity->getActivityEnd(),
                ':places'=> $activity->getActivityPlaces(),
                ':price' => $activity->getActivityPrice(),
                ':description' => $activity->getActivityDescription(),
                ':contributor' => $activity->getActivityContributor(),
                ':featured' => $activity->getActivityFeatured(),
                ':id'        => $activity->getActivityId(),
            ]);

            $this->db->commit();
            return $success;

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Met à jour le statut 'featured' d'une activité.
     * @throws Exception
     */
    public function updateFeaturedStatus(int $id): bool {
        try {
            $this->db->beginTransaction();

            $this->db->exec("UPDATE ACTIVITY SET activity_featured = 0");

            $stmt = $this->db->prepare("UPDATE ACTIVITY SET activity_featured = 1 WHERE id_activity = :id");
            $stmt->execute([':id' => $id]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Supprime une activité
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM ACTIVITY WHERE id_activity = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    /**
 * Récupère une activité par ID avec le nombre de places restantes
 */
    public function getActivityById(int $id): ?Activity {
        $stmt = $this->db->prepare("
            SELECT 
                A.*,
                (A.activity_places - COALESCE(SUM(B.places_reserved), 0)) AS remaining_places
            FROM ACTIVITY A
            LEFT JOIN BOOKING B ON B.activity_id = A.id_activity
            WHERE A.id_activity = :id
            GROUP BY A.id_activity
        ");
        
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$data) return null;
        
        $activity = new Activity($data);
        return $activity;
    }

    /**
     * Récupère une ou plusieurs activités par type
     * @return Activities[]|array
     */
    public function getActivitiesByType(string $type): array { 
        $stmt = $this->db->prepare("SELECT * FROM ACTIVITY WHERE activity_type = :type");
        $stmt->execute([':type' => $type]);

        $activities = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
            $activities[] = new Activity($row);
        }
        return $activities; 
    }

    /**
     * Récupère toutes les activités avec le nombre de places restantes
     */
   public function getAllWithRemainingPlaces(): array {
    $stmt = $this->db->prepare("
        SELECT 
            A.*,
            (A.activity_places - COALESCE(SUM(B.places_reserved), 0)) AS remaining_places
        FROM ACTIVITY A
        LEFT JOIN BOOKING B ON B.activity_id = A.id_activity
        GROUP BY A.id_activity
    ");

    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $activities = [];

    foreach ($rows as $row) {
        $activity = new Activity($row);
        $activity->setRemainingPlaces((int) $row['remaining_places']);
        $activities[] = $activity;
    }

    return $activities;
}


    /**
     * Désigne l'activité affichée en page d'accueil
     */
    public function setFeatured(int $id): bool {
    try {
        $this->db->beginTransaction();

        $this->db->exec("UPDATE ACTIVITY SET is_featured = 0");

        $stmt = $this->db->prepare("UPDATE ACTIVITY SET is_featured = 1 WHERE id_activity = :id");
        $stmt->execute([':id' => $id]);

        $this->db->commit();
        return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}
?>