<?php

namespace application\yasmf\services\Administration;

use PDO;
use PDOException;
use services\Administration\AdministrationServiceAbstract;

class MembreService extends AdministrationServiceAbstract
{
    /**
     * Récupère le rôle d'un utilisateur à partir de son ID
     *
     * @param int $idUser l'id de l'utilisateur
     * @return int contenant son rôle
     *
     * @throws PDOException si une erreur ce produit lors de la récupération du rôle d'un utilisateur
     */
    function getRoleAdherent(int $idUser): int
    {
        try {
            $sql = "
                    SELECT role.id_role 
                    FROM role 
                    JOIN membre_asso 
                    ON role.id_role = membre_asso.id_role 
                    WHERE membre_asso.id_membre = :idUser
                   ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':idUser', $idUser);
            $stmt->execute();

            $role = $stmt->fetch();

            return $role[0];

        } catch (PDOException $e) {
            throw new PDOException('Erreur lors de la récupération des données du membre à partir de son ID.');
        }
    }

    /**
     * Ajoute un nouveau membre dans la base de données
     *
     * @param string $nom du nouveau membre
     * @param string $prenom du nouveau membre
     * @param string $mail du nouveau membre
     * @param int $role du nouveau membre
     *
     * @return true si l'ajout a pu être effectué
     *
     * @throws PDOException si une erreur ce produit lors de l'ajout d'un nouveau membre
     */
    function ajouterMembre(string $nom, string $prenom, string $mail, int $role) : bool
    {
        try {
            $sql = "
            INSERT INTO membre_asso (nom, prenom, mail, id_role, id_association) 
            VALUES (:nom, :prenom, :mail, :role, 1)
        ";

            $stmt = $this->pdo->prepare($sql);

            // Les noms ici doivent correspondre EXACTEMENT aux :nom, :prenom, etc. du SQL
            $stmt->bindParam(':nom', $nom);
            $stmt->bindParam(':prenom', $prenom);
            $stmt->bindParam(':mail', $mail);
            $stmt->bindParam(':role', $role);

            return $stmt->execute();

        } catch (PDOException $e) {
            throw new PDOException("Erreur lors de la création du membre : " . $e->getMessage());
        }
    }

    /**
     * Supprime un membre et ses données associées de la base de données
     *
     * @param string $idMembre de l'utilisateur
     *
     * @return bool {@code true} si la suppression s'est bien déroulé
     */
    function supprimerMembre(string $idMembre) : bool
    {
        try {
            $this->pdo->beginTransaction();

            $sql = "
                SELECT id_formulaire_remplis 
                FROM formulaire_remplis 
                WHERE id_membre = :id
            ";

            $stmt = $this->pdo->prepare($sql);

            $stmt->bindParam(':id', $idMembre);
            $stmt->execute();

            $formulaire = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($formulaire) {
                $idForm = $formulaire['id_formulaire_remplis'];

                $delVal = $this->pdo->prepare("DELETE FROM valeur_champ WHERE id_formulaire_remplis = :id");
                $delVal->bindParam('id', $idForm);
                $delVal->execute();

                $delFile = $this->pdo->prepare("DELETE FROM fichier_importer WHERE id_formulaire_remplis = :id");
                $delFile->bindParam('id', $idForm);
                $delFile->execute();

                $delForm = $this->pdo->prepare("DELETE FROM formulaire_remplis WHERE id_formulaire_remplis = :id");
                $delForm->bindParam('id', $idForm);
                $delForm->execute();
            }

            $delMembre = $this->pdo->prepare("DELETE FROM membre_asso WHERE id_membre = :id");
            $delMembre->bindParam('id', $idMembre);
            $delMembre->execute();

            $this->pdo->commit();

            return true;

        } catch (PDOException $e) {
            $this->pdo->rollBack();

            $_SESSION['erreurs'] = "Erreur lors de la suppression du membre.";
            header('Location: pageErreurs.php');
            exit();
        }
    }

    /**
     * Valide le dossier d'un membre
     *
     * @param int $idMembre de l'utilisateur
     *
     * @return bool {@code true} si la validation a pu être effectué
     *              {@code false} sinon
     */
    function validerDossierMembre(int $idMembre): bool
    {
        try {
            $sql = "
                    INSERT INTO formulaire_remplis (id_membre, est_complet, date_creation, date_maj)
                    VALUES (:id, 1, NOW(), NOW())
                    ON DUPLICATE KEY UPDATE est_complet = 1, date_maj = NOW()
                   ";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $idMembre);

            return $stmt->execute();

        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Récupère les membres avec tris, filtres par rôle/statut et recherche textuelle
     *
     * @param string $tri Critère de tri
     * @param string|null $filtreRole Nom du rôle
     * @param string|null $recherche Terme de recherche (nom ou prénom)
     * @param int|null $filtreStatut Statut du formulaire
     * @return array Liste des membres trouvés
     * @throws PDOException
     */
    function recupererMembreTrie(string  $tri,
                                 ?string $filtreRole = null,
                                 ?string $recherche = null,
                                 ?int    $filtreStatut = null): array
    {
        try {
            $params = [];
            $sql = "
                    SELECT m.id_membre, m.nom, m.prenom, m.identifiant, m.mail AS email, r.role, 
                    COALESCE(f.est_complet, 0) as formulaire_ok, f.date_creation, f.date_maj
                    FROM membre_asso m
                    JOIN role r ON r.id_role = m.id_role
                    LEFT JOIN formulaire_remplis f ON m.id_membre = f.id_membre
                    WHERE 1=1
                   ";

            if ($filtreRole) {
                $sql .= " AND r.role = ?";
                $params[] = $filtreRole;
            }
            if ($filtreStatut !== null) {
                $sql .= " AND (f.est_complet = ? OR f.est_complet IS NULL)";
                $params[] = $filtreStatut;
            }
            if ($recherche) {
                $sql .= " AND (m.nom LIKE ? OR m.prenom LIKE ?)";
                $params = array_merge($params, ["%$recherche%", "%$recherche%"]);
            }

            $orderMap = [
                'nom_decroissant'   => "m.nom DESC, m.prenom ASC",
                'date_creation'     => "f.date_creation DESC",
                'date_modification' => "f.date_maj DESC"
            ];

            $sql .= " ORDER BY " . ($orderMap[$tri] ?? "m.nom ASC, m.prenom ASC");

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            throw new PDOException("Erreur sur la recherche des membres: " . $e->getMessage());
        }
    }
}