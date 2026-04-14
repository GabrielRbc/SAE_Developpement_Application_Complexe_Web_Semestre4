<?php

namespace services\Administration;

use PDO;
use PDOException;

class MembreAdministrateurService extends AdministrationService
{
    /**
     * Récupère le nombre d'administrateurs dans l'association
     * @return int
     */
    public function recupererNombreAdmin() : int {
        try {
            // On compte sur id_membre pour le rôle 1 (Administrateur)
            $sql = "SELECT COUNT(id_membre) AS nombre_admin 
                    FROM membre_asso 
                    WHERE id_role = 1";

            // $this->pdo vient de AdministrationServiceAbstract
            $stmt = $this->pdo->query($sql);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            return (int) $result['nombre_admin'];

        } catch (PDOException $e) {
            return 999;
        }
    }
}