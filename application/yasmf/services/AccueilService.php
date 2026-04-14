<?php

namespace services;

use PDO;
use PDOStatement;

/**
 * The users service class
 */
class AccueilService {

    /**
     * Permet de récupérer les informations de l'association
     *
     * @param PDO $pdo the pdo object
     */
    public function recupererInfosAsso(PDO $pdo): array
    {
        $sql = "SELECT nom, a_propos, mentions_legales, num_tel, email, ville, code_postal, logo
            FROM association
            WHERE id_association = 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Permet de récupérer le rôle de l'utilisateur
     *
     * @param PDO $pdo the pdo object
     * @return PDOStatement the statement referencing the result set
     */
    public function recupererRole(PDO $pdo, int $idUser): int
    {
        $stmt = $pdo->prepare("
        SELECT role.id_role
        FROM role
        JOIN membre_asso ON role.id_role = membre_asso.id_role
        WHERE membre_asso.id_membre = ?");

        $stmt->execute([$idUser]);

        return (int)$stmt->fetchColumn();
    }
}