<?php

namespace controllers;

use PDO;
use PDOStatement;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use services\AccueilService;

#[CoversClass(AccueilController::class)]
#[UsesClass(AccueilService::class)]
class AccueilControllerTest extends TestCase {

    private AccueilController $accueilController;
    private AccueilService $accueilService;
    private PDO $pdo;
    private PDOStatement $pdoStatement;

    public function setUp(): void
    {
        /* Initialisation de l'accueil service avec des valeurs par défaut dans les méthodes afin de les
        utiliser dans les tests et de ne pas faire réellement d'appel au vrai service */
        parent::setUp();
        $this->accueilService = $this->createStub(AccueilService::class);
        $this->pdo = $this->createStub(PDO::class);
        $this->accueilService->method('recupererInfosAsso')->willReturn([
            'nom' => 'Test Asso',
            'email' => 'test@mail.com'
        ]);
        // Given un service et un controleur Accueil
        $this->accueilService->method('recupererRole')->willReturn(1);
        $this->accueilController = new AccueilController($this->accueilService);
    }

    public function testIndex()
    {
        // When j'utilise un accueilControleur et que j'utilise la méthode index
        $view = $this->accueilController->index($this->pdo);

        // Then Une vue est retourné et des valeurs sont envoyés
        self::assertEquals("yasmf/views/accueil.php", $view->getRelativePath());
        self::assertEquals(
            ['nom' => 'Test Asso', 'email' => 'test@mail.com'],
            $view->getVar("asso")
        );
    }

}