<?php

namespace controllers;

use PDO;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use services\Administration\AdministrationService;
use services\Administration\RoleService;
use yasmf\View;

#[CoversClass(AdministrationController::class)]
#[UsesClass(AdministrationService::class)]
class AdministrationControllerTest extends TestCase
{
    private AdministrationController $controller;
    private AdministrationService $adminService;
    private PDO $pdo;

    protected function setUp(): void
    {
        parent::setUp();

        // Reset globals
        $_SESSION = [];
        $_GET = [];

        $_SESSION['isConnect'] = true;
        $_SESSION['idUtilisateur'] = 1;

        // Mock service principal
        $this->adminService = $this->createMock(AdministrationService::class);

        // Mock RoleService
        $roleService = $this->createMock(RoleService::class);
        $roleService->method('recupererRole')->willReturn(1);

        $this->adminService->method('role')->willReturn($roleService);

        // PDO stub
        $this->pdo = $this->createStub(PDO::class);

        $this->controller = new AdministrationController($this->adminService);
    }

    /**
     * Test de la méthode index avec les valeurs par défaut
     */
    public function testIndexRetourneVueAvecDonnees()
    {
        // Given l'utilisateur connecté et un service Administration mocké

        $this->adminService
            ->expects($this->once())
            ->method('getDonneesPourVueAdministration')
            ->with('nom_croissant', '', '', null)
            ->willReturn([
                'membres' => ['user1'],
                'roles' => ['admin']
            ]);

        // When on appelle index() sans paramètres GET

        $view = $this->controller->index($this->pdo);

        // Then la vue retourne les données par défaut avec les rôles et membres injectés

        $this->assertInstanceOf(View::class, $view);
        $this->assertSame("yasmf/views/administration.php", $view->getRelativePath());

        $this->assertSame(['user1'], $view->getVar('membres'));
        $this->assertSame(['admin'], $view->getVar('roles'));
        $this->assertSame(1, $view->getVar('role'));

        $this->assertSame('nom_croissant', $view->getVar('triActuel'));
        $this->assertSame('', $view->getVar('filtreRoleActuel'));
        $this->assertSame('', $view->getVar('rechercheActuelle'));
        $this->assertSame('', $view->getVar('filtreStatut'));
    }

    /**
     * Test de la méthode index avec des paramètres GET
     */
    public function testIndexAvecParametres()
    {
        // Given l'utilisateur connecté et des paramètres GET définis

        $_GET['tri'] = 'nom_desc';
        $_GET['filtre_role'] = 'admin';
        $_GET['recherche'] = 'Dupont';
        $_GET['filtre_statut'] = 'true';

        $this->adminService
            ->expects($this->once())
            ->method('getDonneesPourVueAdministration')
            ->with('nom_desc', 'admin', 'Dupont', 0)
            ->willReturn([]);

        // When on appelle index() avec ces paramètres

        $view = $this->controller->index($this->pdo);

        // Then la vue retourne les filtres appliqués correctement

        $this->assertSame('nom_desc', $view->getVar('triActuel'));
        $this->assertSame('admin', $view->getVar('filtreRoleActuel'));
        $this->assertSame('Dupont', $view->getVar('rechercheActuelle'));
        $this->assertSame('true', $view->getVar('filtreStatut'));
    }

    /**
     * Test de la gestion des erreurs dans index
     */
    public function testIndexGestionErreur()
    {
        //Given le service Administration qui lance une exception

        $this->adminService
            ->method('getDonneesPourVueAdministration')
            ->willThrowException(new \Exception("Erreur test"));

        // When on appelle index()

        $view = $this->controller->index($this->pdo);

        // Then la vue contient un message d'erreur

        $this->assertStringContainsString(
            "Erreur de chargement",
            $view->getVar('msgErreur')
        );
    }

    /**
     * Test de l'affichage d'un flash message de succès
     */
    public function testIndexFlashSucces()
    {
        // Given un flash message de type succès défini dans la session

        $_SESSION['flash_message'] = [
            'type' => 'success',
            'text' => 'OK'
        ];

        $this->adminService
            ->method('getDonneesPourVueAdministration')
            ->willReturn([]);

        // When on appelle index()

        $view = $this->controller->index($this->pdo);

        // Then la vue contient le message valide et la session est nettoyée

        $this->assertSame('OK', $view->getVar('msgValide'));
        $this->assertArrayNotHasKey('flash_message', $_SESSION);
    }

    /**
     * Test de l'affichage d'un flash message d'erreur
     */
    public function testIndexFlashErreur()
    {
        // Given un flash message de type danger défini dans la session

        $_SESSION['flash_message'] = [
            'type' => 'danger',
            'text' => 'Erreur'
        ];

        $this->adminService
            ->method('getDonneesPourVueAdministration')
            ->willReturn([]);

        // When on appelle index()

        $view = $this->controller->index($this->pdo);

        // Then la vue contient le message d'erreur

        $this->assertSame('Erreur', $view->getVar('msgErreur'));
    }
}