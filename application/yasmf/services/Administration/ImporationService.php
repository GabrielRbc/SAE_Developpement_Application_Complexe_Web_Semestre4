<?php

namespace services\Administration;

use Exception;
use PDO;

require_once (__DIR__ . '/../../../modele/php/importDonnees.php');

class ImporationService extends AdministrationService
{
    /**
     * Gère l'upload d'un fichier CSV de membres et renvoie son chemin temporaire.
     *
     * @return true
     *
     * @throws Exception si auncun fichier sélectionner
     *                   si l'upload n'a pas pu être effectué
     *                   si le fichier n'est pas au format CSV
     *                   si la taille du fichier n'est pas respecté
     *                   si le contenu du fichier ne peut être inseré dans la BD
     */
    // On passe PDO en paramètre et on retire le type de retour strict ": bool"
    function uploadCSVmembres(PDO $pdo)
    {
        $cheminFichierUpload = null; // On l'initialise à null pour éviter les erreurs dans le catch

        try {
            if (!isset($_FILES['csvMembreAsso']) || $_FILES['csvMembreAsso']['error'] === UPLOAD_ERR_NO_FILE) {
                throw new Exception("Aucun fichier n'a été sélectionné");
            }
            if ($_FILES['csvMembreAsso']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("Erreur lors de l'upload du fichier");
            }

            $dossierUpload = '../donnees/';
            // Création du dossier s'il n'existe pas
            if (!is_dir($dossierUpload)) {
                mkdir($dossierUpload, 0755, true);
            }

            if (!preg_match('/\.(csv)$/i', $_FILES['csvMembreAsso']['name'])) {
                throw new Exception("Le fichier doit être au format CSV");
            }

            // Vérifier la taille du fichier (max 1Mo)
            if ($_FILES['csvMembreAsso']['size'] > 1048576) {
                throw new Exception("La taille du fichier est trop grande.");
            }

            // Génération d'un nom unique
            $extensionFichier = pathinfo($_FILES['csvMembreAsso']['name'], PATHINFO_EXTENSION);
            $nomFichierUpload = uniqid('membres_', false) . '.' . $extensionFichier;
            $cheminFichierUpload = $dossierUpload . $nomFichierUpload;

            if (move_uploaded_file($_FILES['csvMembreAsso']['tmp_name'], $cheminFichierUpload)) {
                // On utilise le $pdo passé en paramètre
                if (ecrireCSVmembreDansBD($pdo, $cheminFichierUpload)) {
                    unlink($cheminFichierUpload);
                    return true;
                } else {
                    unlink($cheminFichierUpload);
                    throw new Exception("Le contenu du fichier n'a pas pu être inséré dans la base de données.");
                }
            }
            throw new Exception("Impossible de déplacer le fichier téléchargé.");

        } catch (Exception $e) {
            // Sécurité : on supprime le fichier seulement s'il a été créé
            if ($cheminFichierUpload && file_exists($cheminFichierUpload)) {
                unlink($cheminFichierUpload);
            }
            // On retourne le texte de l'erreur
            return $e->getMessage();
        }
    }
}