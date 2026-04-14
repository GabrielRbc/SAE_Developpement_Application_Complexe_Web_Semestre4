<?php
namespace controllers;

use PDO;
use services\AccueilService;
use yasmf\View;

class AccueilController {

    private AccueilService $usersService;

    /**
     * Create a new default controller
     */
    public function __construct(AccueilService $usersService)
    {
        $this->usersService = $usersService;
    }

    /**
     * Default action
     * Aucun utilisateur connecté
     *
     * @param PDO $pdo  the PDO object to connect to the database
     * @return View the default view displaying all users
     */
    public function index(PDO $pdo): View
    {
        $asso = $this->usersService->recupererInfosAsso($pdo);

        if (isset($_SESSION['idUtilisateur'])) {
            $asso['role'] = $this->usersService->recupererRole($pdo, $_SESSION['idUtilisateur']);
        }

        $view = new View("yasmf/views/accueil.php");
        $view->setVar("asso", $asso);

        return $view;
    }
}