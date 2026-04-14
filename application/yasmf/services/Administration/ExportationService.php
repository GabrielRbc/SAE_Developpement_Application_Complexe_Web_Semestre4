<?php

namespace services\Administration;

use Exception;
use PDO;
use PDOException;

require_once (__DIR__ . '/../../../modele/php/exportDonnees.php');

class ExportationService extends AdministrationService
{
    function exporterTableUtilisateurs() : void
    {
        try {
            $sql = "
                    SELECT id_membre, nom, prenom, identifiant, mdp, num_tel, mail, id_role, id_association 
                    FROM membre_asso
                   ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();

            $champs = array();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $champs[] = $row;
            }

            exportCSV($champs, "membres");
        } catch (PDOException $e) {
            throw new PDOException($e->getMessage());
        }
    }

    /**
     * Prépare une requete afin de pouvoir exporter les données utilisateur au format CSV
     *
     * @param string $nom
     * @param string $prenom
     * @param string $mail
     * @param string $numTel
     * @param string $identifiant
     * @param string $role
     * @param string $association
     *
     * @throws Exception Si aucun champ n'est sélectionné ou aucune donnée trouvée
     */
    function exporterDonneesUtilisateurPersonnalise(string $nom, string $prenom, string $mail, string $numTel, string $identifiant, string $role, string $association): void
    {
        $selectFields = [];
        $joins = [];

        if ($nom !== "") {
            $selectFields[] = "m.nom";
        }

        if ($prenom !== "") {
            $selectFields[] = "m.prenom";
        }

        if ($mail !== "")   {
            $selectFields[] = "m.mail";
        }

        if ($numTel !== "")  {
            $selectFields[] = "m.num_tel";
        }

        if ($identifiant !== "") {
            $selectFields[] = "m.identifiant";
        }

        if ($role !== "") {
            $selectFields[] = "r.role";
            $joins[] = "JOIN role r ON m.id_role = r.id_role";
        }

        if ($association !== "") {
            $selectFields[] = "a.nom AS association";
            $joins[] = "JOIN association a ON m.id_association = a.id_association";
        }

        if (empty($selectFields)) {
            throw new Exception("Aucune colonne sélectionnée pour l'export.");
        }

        $sql = "SELECT " . implode(", ", $selectFields) . " FROM membre_asso m ";
        if (!empty($joins)) {
            $sql .= implode(" ", $joins);
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        $listeMembres = array();

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $listeMembres[] = $row;
        }

        if (empty($listeMembres)) {
            throw new Exception("Aucune donnée à exporter pour cette sélection.");
        }

        exportCSV($listeMembres, "membres_" . date('Y-m-d'));
    }

}