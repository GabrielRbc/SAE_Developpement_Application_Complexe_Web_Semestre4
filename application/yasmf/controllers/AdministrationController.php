<?php

namespace controllers;

use PDO;
use services\Administration\AdministrationService;
use services\Administration\ExportationService;
use services\Administration\ImporationService;
use yasmf\HttpHelper;
use yasmf\View;
use services\Administration\RoleService;

class AdministrationController
{
    private AdministrationService $adminService;

    public function __construct(AdministrationService $adminService)
    {
        $this->adminService = $adminService;
    }

    /**
     * Affiche la page d'administration avec la liste des membres filtrée
     */
    // Dans AdministrationController.php

    public function index(PDO $pdo): View
    {
        $this->verifierAcces();

        $view = new View("yasmf/views/administration.php");

        // 1. Récupération du rôle et injection dans la vue
        $idUtilisateur = $_SESSION['idUtilisateur'] ?? null;

        if ($idUtilisateur !== null) {
            $roleUser = $this->adminService->role()->recupererRole($idUtilisateur);
            $view->setVar('role', $roleUser);
        } else {
            $view->setVar('role', '');
        }

        // Récupération des filtres
        $tri = HttpHelper::getParam('tri') ?? 'nom_croissant';
        $filtreRole = HttpHelper::getParam('filtre_role') ?? '';
        $recherche = HttpHelper::getParam('recherche') ?? '';
        $filtreStatut = HttpHelper::getParam('filtre_statut') ?? '';
        $statutSQL = ($filtreStatut === 'true') ? 0 : null;

        try {
            $data = $this->adminService->getDonneesPourVueAdministration(
                $tri, $filtreRole, $recherche, $statutSQL
            );

            // Injection des données dans la vue
            foreach ($data as $key => $value) {
                $view->setVar($key, $value);
            }

            // On récupère le nombre d'admins pour bloquer la vue HTML
            $adminServiceMembre = new \services\Administration\MembreAdministrateurService();
            $nbAdmins = $adminServiceMembre->recupererNombreAdmin();
            $view->setVar('nbAdmins', $nbAdmins);

            // On garde les paramètres pour la persistance des filtres
            $view->setVar('triActuel', $tri);
            $view->setVar('filtreRoleActuel', $filtreRole);
            $view->setVar('rechercheActuelle', $recherche);
            $view->setVar('filtreStatut', $filtreStatut);

            if (isset($_SESSION['flash_message'])) {
                $flash = $_SESSION['flash_message'];
                if ($flash['type'] === 'success') {
                    $view->setVar('msgValide', $flash['text']);
                } else {
                    $view->setVar('msgErreur', $flash['text']);
                }
                unset($_SESSION['flash_message']);
            }

        } catch (\Exception $e) {
            $view->setVar('msgErreur', "Erreur de chargement : " . $e->getMessage());
        }

        return $view;
    }

    /**
     * Méthode unique pour gérer toutes les actions POST (Ajout, Suppr, Export, Import)
     * Correspond au bloc "if (isset($_POST['action']))" de ton ancien fichier
     */
    public function traiterAction(PDO $pdo): void
    {
        $this->verifierAcces();
        $action = HttpHelper::getParam('action_type');

        try {
            switch ($action) {
                case 'exportTableMembre':
                    // On instancie le service d'export s'il n'est pas encore dans le Grand Service
                    $exporter = new ExportationService();
                    $exporter->exporterTableUtilisateurs();
                    return; // Arrête l'exécution car le navigateur reçoit un fichier

                case 'exportUtilisateursPersonnalise':
                    $exporter = new ExportationService();
                    $exporter->exporterDonneesUtilisateurPersonnalise(
                        HttpHelper::getParam('nom') ?? '',
                        HttpHelper::getParam('prenom') ?? '',
                        HttpHelper::getParam('email') ?? '',
                        HttpHelper::getParam('numTel') ?? '',
                        HttpHelper::getParam('login') ?? '',
                        HttpHelper::getParam('role') ?? '',
                        HttpHelper::getParam('asso') ?? ''
                    );
                    return;

                case 'importMembres':
                    $importer = new ImporationService();
                    $res = $importer->uploadCSVmembres($pdo);
                    if ($res === true) {
                        $this->setFlash('success', "Import réussi avec succès.");
                    } else {
                        // $res contient le message d'erreur retourné par le catch
                        $this->setFlash('danger', $res);
                    }
                    break;

                case 'ajouter':
                    $this->handleAjouter();
                    break;

                case 'supprimer':
                    $id = (int)HttpHelper::getParam('id_membre');
                    if ($id !== (int)$_SESSION['idUtilisateur'] && $id !== 1) {
                        $this->adminService->membre()->supprimerMembre($id);
                        $this->setFlash('success', "Membre supprimé définitivement.");
                    }
                    break;

                case 'valider':
                    $id = (int)HttpHelper::getParam('id_membre');
                    $this->adminService->membre()->validerDossierMembre($id);
                    $this->setFlash('success', "Dossier validé avec succès.");
                    break;
            }
        } catch (\Throwable $e) {
            $this->setFlash('danger', "Erreur système : " . $e->getMessage());
        }

        // Après chaque action, redirection propre
        header("Location: index.php?controller=Administration&action=index");
        exit();
    }

    /**
     * Sous-logique pour l'ajout d'un membre
     */
    private function handleAjouter() : void
    {
        $nom = HttpHelper::getParam('nom');
        $prenom = HttpHelper::getParam('prenom');
        $email = HttpHelper::getParam('email');
        $role = (int)HttpHelper::getParam('role');

        if ($nom && $prenom && $email && $role) {

            // Blocage de sécurité côté serveur
            if ($role === 1) { // Si l'utilisateur a choisi "Administrateur"
                $adminServiceMembre = new \services\Administration\MembreAdministrateurService();
                $nbAdmins = $adminServiceMembre->recupererNombreAdmin();

                // On revérifie au moment de la création
                if ($nbAdmins >= 2) {
                    $this->setFlash('danger', "Impossible d'ajouter : la limite de 2 administrateurs est déjà atteinte.");
                    return; // Stoppe la fonction ici, le membre n'est PAS créé !
                }
            }

            $this->adminService->membre()->ajouterMembre($nom, $prenom, $email, $role);
            $this->setFlash('success', "Nouveau membre ajouté avec succès.");
        } else {
            $this->setFlash('danger', "Tous les champs sont obligatoires.");
        }
    }

    /**
     * Vérification de sécurité
     */
    private function verifierAcces()
    {
        $idUtilisateur = $_SESSION['idUtilisateur'] ?? null;

        if (!($_SESSION['isConnect'] ?? false) || $idUtilisateur === null) {
            header('Location: index.php');
            exit();
        }

        $roleUser = $this->adminService->role()->recupererRole($idUtilisateur);

        if ($roleUser > 2) {
            header('Location: index.php?controller=Accueil&action=index');
            exit();
        }
    }

    private function setFlash($type, $text)
    {
        $_SESSION['flash_message'] = ['type' => $type, 'text' => $text];
    }
}