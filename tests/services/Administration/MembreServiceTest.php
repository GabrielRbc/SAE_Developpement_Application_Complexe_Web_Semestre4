<?php

namespace services\Administration;

use PHPUnit\Framework\TestCase;
use PDO;
use PDOStatement;
use PDOException;
use application\yasmf\services\Administration\MembreService;

class MembreServiceTest extends TestCase
{
    private MembreService $membreService;
    private PDO $pdoMock;
    private PDOStatement $stmtMock;

    protected function setUp(): void
    {
        parent::setUp();

        // Given un service MembreService
        $this->membreService = new MembreService();

        // Given un PDO mock et un PDOStatement mock
        $this->pdoMock = $this->createMock(PDO::class);
        $this->stmtMock = $this->createMock(PDOStatement::class);

        // Injection du PDO mock via Reflection
        $reflection = new \ReflectionClass($this->membreService);
        $propPDO = $reflection->getProperty('pdo');
        $propPDO->setValue($this->membreService, $this->pdoMock);
    }

    /**
     * Test getRoleAdherent retourne le rôle sous forme de tableau
     */
    public function testGetRoleAdherentSuccess(): void
    {
        $userId = 42;

        // PDO prépare une requête
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->willReturn($this->stmtMock);

        // Statement bindParam
        $this->stmtMock->expects($this->once())
            ->method('bindParam')
            ->with(':idUser', $userId);

        // Statement execute
        $this->stmtMock->expects($this->once())
            ->method('execute');

        // Statement fetch renvoie un array (simule le résultat PDO)
        $this->stmtMock->expects($this->once())
            ->method('fetch')
            ->willReturn([3]); // retourne un array indexé car la méthode fait $role[0]

        // Appel de la méthode
        $role = $this->membreService->getRoleAdherent($userId);

        $this->assertSame(3, $role);
    }

    /**
     * Test getRoleAdherent lance une exception PDO
     */
    public function testGetRoleAdherentThrowsException(): void
    {
        $userId = 42;

        // Given le PDO mock prépare une requête mais lance une exception
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->will($this->throwException(new PDOException("Erreur BDD")));

        // Then on s'attend à une exception PDOException
        $this->expectException(PDOException::class);
        $this->expectExceptionMessage('Erreur lors de la récupération des données du membre à partir de son ID.');

        // When on appelle getRoleAdherent
        $this->membreService->getRoleAdherent($userId);
    }

    /**
     * Test ajouterMembre réussit
     */
    public function testAjouterMembreSuccess(): void
    {
        $nom = 'Dupont';
        $prenom = 'Jean';
        $mail = 'j.dupont@test.fr';
        $role = 1;

        // Given le PDO mock prépare une requête
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->willReturn($this->stmtMock);

        // Given bindParam et execute simulés
        $this->stmtMock->expects($this->exactly(4))
            ->method('bindParam');
        $this->stmtMock->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        // When on appelle ajouterMembre
        $result = $this->membreService->ajouterMembre($nom, $prenom, $mail, $role);

        // Then l'ajout doit réussir
        $this->assertTrue($result);
    }

    /**
     * Test validerDossierMembre réussit
     */
    public function testValiderDossierMembreSuccess(): void
    {
        $idMembre = 12;

        // Given le PDO mock prépare une requête
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->willReturn($this->stmtMock);

        // Given bindParam et execute simulés
        $this->stmtMock->expects($this->once())
            ->method('bindParam')
            ->with(':id', $idMembre);
        $this->stmtMock->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        // When on appelle validerDossierMembre
        $result = $this->membreService->validerDossierMembre($idMembre);

        // Then la validation doit réussir
        $this->assertTrue($result);
    }

    /**
     * Test recupererMembreTrie avec filtre par rôle et recherche
     */
    public function testRecupererMembreTrieSuccess(): void
    {
        // Given le PDO mock prépare une requête
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->willReturn($this->stmtMock);

        // Given execute retourne vrai
        $this->stmtMock->expects($this->once())
            ->method('execute')
            ->with(['Membre', 1, '%Dupont%', '%Dupont%'])
            ->willReturn(true);

        // Given fetchAll retourne un tableau de membres
        $this->stmtMock->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id_membre' => 1, 'nom' => 'Dupont', 'prenom' => 'Jean', 'role' => 'Membre']
            ]);

        // When on appelle recupererMembreTrie
        $result = $this->membreService->recupererMembreTrie(
            'nom_decroissant',
            'Membre',
            'Dupont',
            1
        );

        // Then le résultat doit contenir le membre
        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertSame('Dupont', $result[0]['nom']);
    }
}