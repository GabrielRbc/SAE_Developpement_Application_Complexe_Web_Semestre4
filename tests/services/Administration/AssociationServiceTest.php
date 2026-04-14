<?php

namespace services\Administration;

use PHPUnit\Framework\TestCase;
use PDO;
use PDOStatement;
use PDOException;

class AssociationServiceTest extends TestCase
{
    private AssociationService $associationService;
    private PDO $pdoMock;
    private PDOStatement $stmtMock;

    protected function setUp(): void
    {
        parent::setUp();

        // Given un service AssociationService
        $this->associationService = new AssociationService();

        // Mock PDO et PDOStatement
        $this->pdoMock = $this->createMock(PDO::class);
        $this->stmtMock = $this->createMock(PDOStatement::class);

        // Injection du PDO mock dans le service via reflection
        $reflection = new \ReflectionClass($this->associationService);
        $propPDO = $reflection->getProperty('pdo');
        $propPDO->setValue($this->associationService, $this->pdoMock);
    }

    /**
     * Test de la récupération des informations de l'association
     */
    public function testGetInfosAsso(): void
    {
        // Given le PDO mock préparé pour retourner des données
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->willReturn($this->stmtMock);

        $this->stmtMock->expects($this->once())
            ->method('execute');

        $this->stmtMock->method('fetch')
            ->willReturnOnConsecutiveCalls(
                ['nom' => 'Test Asso', 'ville' => 'Paris', 'email' => 'contact@test.fr'],
                false
            );

        // When on appelle getInfosAsso
        $result = $this->associationService->getInfosAsso();

        // Then le résultat doit contenir les informations attendues
        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertSame('Test Asso', $result[0]['nom']);
        $this->assertSame('Paris', $result[0]['ville']);
        $this->assertSame('contact@test.fr', $result[0]['email']);
    }

    /**
     * Test de l'exception PDO lancée en cas d'erreur
     */
    public function testGetInfosAssoThrowsException(): void {

        // Given le PDO mock qui lance une exception lors du prepare

        $this->pdoMock->method('prepare') ->willThrowException(new PDOException('Erreur PDO'));
        $this->expectException(PDOException::class);
        $this->expectExceptionMessage('Erreur PDO');

        // When on appelle getInfosAsso

        $this->associationService->getInfosAsso();
        // Then une PDOException est levée avec le message attendu
    }
}