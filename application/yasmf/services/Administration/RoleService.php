<?php

namespace services\Administration;

use PDOException;

class RoleService extends AdministrationServiceAbstract
{
    /**
     * Récupère tous les rôles présents de l'associatin
     *
     * @return array des différents role
     */
    function recupererTousLesRoles() : array
    {
        try {
            $sql = "
                    SELECT DISTINCT id_role, role 
                    FROM role 
                    ORDER BY id_role
                   ";
            $stmt = $this->pdo->query($sql);

            $role = array();

            while ($row = $stmt->fetch()) {
                $role[] = $row;
            }

            return $role;

        } catch (PDOException $e) {
            throw new PDOException("Erreur sur tout les roles " . $e->getMessage());
        }
    }

    /**
     * Récupère le rôle d'un utilisateur à partir de son ID
     *
     * @param $idUser l'id de l'utilisateur
     * @return int
     */
    function recupererRole($idUser) : int
    {
        try {
            $sql = "
                   SELECT role.id_role 
                   FROM role 
                   JOIN membre_asso 
                   ON role.id_role = membre_asso.id_role 
                   WHERE membre_asso.id_membre = :id
                   ";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $idUser);
            $stmt->execute();

            $role = $stmt->fetch();

            return $role[0];

        } catch (PDOException $e) {
            throw new PDOException("Erreur lors de la recupération des roles" . $e->getMessage());
        }
    }
}