<?php

namespace services\Administration;

class AssociationService extends AdministrationServiceAbstract
{
    /**
     * Récupère les informations publiques de l'association (nom, à propos, coordonnées, logo, couleurs...).
     *
     * @return array des informations l'association
     *
     * @throws PDOException si une erreur ce produit lors de la récupération des données de l'association
     */
    function getInfosAsso(): array
    {
        try {
            $sql = "
                    SELECT nom, a_propos, mentions_legales, num_tel, email, ville, code_postal, logo
                    FROM association
                    WHERE id_association = 1
                   ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();

            $champs = array();

            while ($row = $stmt->fetch()) {
                $champs[] = $row;
            }

            return $champs;

        } catch (PDOException $e) {
            throw new PDOException('Erreur lors de la récupération des données de l\'association.');
        }
    }
}