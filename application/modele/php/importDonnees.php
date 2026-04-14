<?php

/**
 * Gère l'upload d'un fichier CSV de membres et renvoie son chemin temporaire.
 *
 * @param PDO $pdo Connexion PDO (non utilisée ici mais homogène avec les autres signatures)
 * @return string|true Chemin du fichier uploadé ou false en cas d'erreur
 */
function uploadCSVmembres($pdo) {

    $cheminFichierUpload = null;

    try {
        // Vérifier si un fichier a été uploadé
        if (!isset($_FILES['csvMembreAsso']) || $_FILES['csvMembreAsso']['error'] === UPLOAD_ERR_NO_FILE) {
            return "Aucun fichier n'a été sélectionné";
        }
        if ($_FILES['csvMembreAsso']['error'] !== UPLOAD_ERR_OK) {
            return "Erreur lors de l'upload du fichier";
        }

        $dossierUpload = '../donnees/';
        // Création du dossier s'il n'existe pas
        if (!is_dir($dossierUpload)) {
            mkdir($dossierUpload, 0755, true);
        }

        if (!preg_match('/\.(csv)$/i', $_FILES['csvMembreAsso']['name'])) {
            return "Le fichier doit être au format CSV";
        }

        // Vérifier la taille du fichier (max 1Mo)
        if ($_FILES['csvMembreAsso']['size'] > 1048576) {
            return 'La taille du fichier est trop grande.';
        }

        // Génération d'un nom unique (Correction du 'php' en '.')
        $extensionFichier = pathinfo($_FILES['csvMembreAsso']['name'], PATHINFO_EXTENSION);
        $nomFichierUpload = uniqid('membres_', false) . '.' . $extensionFichier;
        $cheminFichierUpload = $dossierUpload . $nomFichierUpload;

        // Déplacement du fichier
        if (move_uploaded_file($_FILES['csvMembreAsso']['tmp_name'], $cheminFichierUpload)) {
            if (ecrireCSVmembreDansBD($pdo, $cheminFichierUpload)) {
                unlink($cheminFichierUpload);
                return true;
            } else {
                unlink($cheminFichierUpload);
                return "Le contenu du fichier n'a pas pu être inséré dans la base de données";
            }
        }
    } catch (Exception $e) {
        if ($cheminFichierUpload && file_exists($cheminFichierUpload)) {
            unlink($cheminFichierUpload);
        }
        return $e->getMessage();
    }

    if ($cheminFichierUpload && file_exists($cheminFichierUpload)) {
        unlink($cheminFichierUpload);
    }
    return "Erreur lors du déplacement du fichier";
}

/**
 * Gère l'upload d'un fichier CSV décrivant un formulaire et renvoie son chemin.
 *
 * @param PDO $pdo
 * @return string|true Chemin du fichier uploadé ou false en cas d'erreur
 */
function uploadCSVformulaire($pdo) {
    $cheminFichierUpload = null;
    try {
        // Vérifier si un fichier a été uploadé
        if (!isset($_FILES['csvFormulaire']) || $_FILES['csvFormulaire']['error'] === UPLOAD_ERR_NO_FILE) {
            return "Aucun fichier n'a été sélectionné";
        }
        if ($_FILES['csvFormulaire']['error'] !== UPLOAD_ERR_OK) {
            return "Erreur lors de l'upload du fichier";
        }

        $dossierUpload = '../donnees/';
        // Création du dossier s'il n'existe pas
        if (!is_dir($dossierUpload)) {
            mkdir($dossierUpload, 0755, true);
        }

        if (!preg_match('/\.(csv)$/i', $_FILES['csvFormulaire']['name'])) {
            return "Le fichier doit être au format CSV";
        }

        // Vérifier la taille du fichier (max 1Mo)
        if ($_FILES['csvFormulaire']['size'] > 1048576) {
            return 'La taille du fichier est trop grande.';
        }

        // Génération d'un nom unique (Correction du 'php' en '.')
        $extensionFichier = pathinfo($_FILES['csvFormulaire']['name'], PATHINFO_EXTENSION);
        $nomFichierUpload = uniqid('formulaire_', false) . '.' . $extensionFichier;
        $cheminFichierUpload = $dossierUpload . $nomFichierUpload;

        if (move_uploaded_file($_FILES['csvFormulaire']['tmp_name'], $cheminFichierUpload)) {
            $reussi = ecrireCSVformulaireDansBD($pdo, $cheminFichierUpload);
            if ($reussi === true) {
                unlink($cheminFichierUpload);
                return true;
            } else {
                unlink($cheminFichierUpload);
                return $reussi;
            }
        }
    } catch (Exception $e) {
        if ($cheminFichierUpload && file_exists($cheminFichierUpload)) {
            unlink($cheminFichierUpload);
        }
        return $e->getMessage();
    }

    if ($cheminFichierUpload && file_exists($cheminFichierUpload)) {
        unlink($cheminFichierUpload);
    }
    return "Erreur lors du déplacement du fichier";
}

/**
 * Lit un CSV de formulaire et insère/écrase sa structure dans la base de données.
 *
 * @param PDO    $pdo                   Connexion PDO
 * @param string $cheminFichierUpload   Chemin du fichier CSV uploadé
 * @return bool|string true si l'opération réussit, message d'erreur sinon
 */
function ecrireCSVformulaireDansBD($pdo, $cheminFichierUpload) {
    try {
        if (($pointeurFichier = fopen($cheminFichierUpload, "r")) === FALSE) {
            return "Impossible d'ouvrir le fichier CSV.";
        }

        // ignorer la première ligne qui contiens les noms des colonnes
        fgetcsv($pointeurFichier, 0, ";", '"', '\\');

        $pdo->beginTransaction();

        $requetteSuppressionFormulaire = "DELETE FROM formulaire";
        $stmt = $pdo->prepare($requetteSuppressionFormulaire);
        $stmt->execute();

        $sqlFormulaire = "INSERT INTO formulaire (id_association, id_formulaire, nom) VALUES (?, ?, ?)";
        $requeteFormulaire = $pdo->prepare($sqlFormulaire);

        $sqlRubrique = "INSERT INTO rubrique (id_formulaire, id_rubrique, nom_rubrique, description, position) VALUES (?, ?, ?, ?, ?)";
        $requeteRubrique = $pdo->prepare($sqlRubrique);

        $sqlChamp = "INSERT INTO champ (id_rubrique, id_champ, libelle, type, obligatoire, position, options, texte_aide, nb_max_fichier) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $requeteChamp = $pdo->prepare($sqlChamp);

        $formulairesDejaTraites = [];
        $rubriquesDejaTraitees = [];

        while (($ligne = fgetcsv($pointeurFichier, 0, ";", '"', '\\')) !== FALSE) {

            // Sécurité : ignorer les lignes vides
            if (empty($ligne) || count($ligne) < 17) {
                continue;
            }

            $idFormulaire = $ligne[1];
            $idRubrique = $ligne[4];

            if (!in_array($idFormulaire, $formulairesDejaTraites)) {
                $requeteFormulaire->execute([
                    $ligne[0], // id_association
                    $ligne[1], // id_formulaire
                    $ligne[2]  // nom
                ]);
                $formulairesDejaTraites[] = $idFormulaire;
            }

            if (!in_array($idRubrique, $rubriquesDejaTraitees)) {
                $requeteRubrique->execute([
                    $ligne[1], // id_formulaire (Clé étrangère)
                    $ligne[4], // id_rubrique
                    $ligne[5], // nom_rubrique
                    $ligne[6], // description
                    $ligne[7]  // position
                ]);
                $rubriquesDejaTraitees[] = $idRubrique;
            }

            $requeteChamp->execute([
                $ligne[4],  // id_rubrique (Clé étrangère)
                $ligne[9],  // id_champ
                $ligne[10], // libelle
                $ligne[11], // type
                $ligne[12], // obligatoire
                $ligne[13], // position
                $ligne[14], // options
                $ligne[15], // texte_aide
                $ligne[16]  // nb_max_fichier
            ]);
        }

        $pdo->commit();

        fclose($pointeurFichier);
        return true;

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if (isset($pointeurFichier)) fclose($pointeurFichier);
        $messageErreur = "Erreur lors de l'importation : ";
        if ($e->getCode() == "HY000") {
            $messageErreur .= "le contenus du fichier csv est incorrect";
        } else {
            $messageErreur .= $e->getMessage();
        }
        return $messageErreur;
    }
}

/**
 * Lit un CSV de membres et insère les enregistrements en base de données.
 *
 * @param PDO    $pdo                 Connexion PDO
 * @param string $cheminFichierUpload Chemin du CSV des membres
 * @return bool true en cas de succès, false sinon
 */
function ecrireCSVmembreDansBD($pdo, $cheminFichierUpload) {
    if (($handle = fopen($cheminFichierUpload, "r")) !== FALSE) {

        // Lecture de la première ligne (En-têtes)
        $entetes = fgetcsv($handle, 1000, ";", '"', '\\');

        if (!$entetes) {
            fclose($handle);
            return false;
        }

        // --- NOUVELLE VÉRIFICATION ---
        // On s'assure que la colonne 'id_role' est bien présente
        if (!in_array('id_role', $entetes)) {
            fclose($handle);
            throw new Exception("Le fichier CSV est invalide : il manque la colonne 'id_role'.");
        }

        while (($data = fgetcsv($handle, 1000, ";", '"', '\\')) !== FALSE) {

            // --- LA CORRECTION EST ICI ---
            // Si la ligne n'a pas le même nombre de colonnes que les en-têtes, on l'ignore (ex: ligne vide à la fin)
            if (count($entetes) !== count($data)) {
                continue;
            }
            // -----------------------------

            $membreData = array_combine($entetes, $data);

            // Vérification de l'existence de la clé pour éviter une erreur Undefined array key
            if (!isset($membreData['id_role']) || $membreData['id_role'] == null) {
                continue; // Plutôt que de faire planter tout le fichier, on ignore juste ce membre mal formaté
            }

            $requette = $pdo->prepare("SELECT id_membre FROM membre_asso WHERE identifiant = ?");
            $id = $membreData['identifiant'];
            $requette->execute([$id]);
            $resultat = $requette->fetch();

            if ($resultat == null) {
                $sql = "INSERT INTO membre_asso (nom, prenom, identifiant, mail, mdp, id_role, id_association) 
                        VALUES (:nom, :prenom, :identifiant, :mail, :mdp, :id_role, :id_association)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nom' => $membreData['nom'] ?? '',
                    ':prenom' => $membreData['prenom'] ?? '',
                    ':identifiant' => $membreData['identifiant'] ?? '',
                    ':mail' => $membreData['mail'] ?? '',
                    ':mdp' => isset($membreData['mdp']) ? password_hash($membreData['mdp'], PASSWORD_BCRYPT) : '',
                    ':id_role' => $membreData['id_role'],
                    ':id_association' => $membreData['id_association'] ?? null
                ]);
            }
        }
        fclose($handle);
        return true;
    }
    return false;
}