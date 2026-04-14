<?php

namespace services\Administration;

use PHPUnit\Framework\TestCase;
use PDO;
use PDOStatement;
use PDOException;

class MembreAdministrateurServiceTest extends TestCase
{
    private MembreAdministrateurService $adminService;
    private PDO $pdoMock;
    private PDOStatement $stmtMock;

    protected function setUp(): void
    {
        parent::setUp();

        // Given un service MembreAdministrateurService
        $this->adminService = new MembreAdministrateurService();

        // Given un PDO mock et un PDOStatement mock
        $this->pdoMock = $this->createMock(PDO::class);
        $this->stmtMock = $this->createMock(PDOStatement::class);

        // Injection du PDO mock via Reflection
        $reflection = new \ReflectionClass($this->adminService);
        $propPDO = $reflection->getProperty('pdo');
        $propPDO->setValue($this->adminService, $this->pdoMock);
    }

    /**
     * Test du nombre d'administrateurs correct
     */
    public function testRecupererNombreAdminSuccess(): void
    {
        // Given le PDO mock retourne un statement
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->willReturn($this->stmtMock);

        // Given le statement mock retourne le nombre attendu
        $this->stmtMock->expects($this->once())
            ->method('fetch')
            ->with(PDO::FETCH_ASSOC)
            ->willReturn(['nombre_admin' => 5]);

        // When on appelle recupererNombreAdmin
        $nombre = $this->adminService->recupererNombreAdmin();

        // Then le résultat doit être 5
        $this->assertSame(5, $nombre);
    }

    /**
     * Test du cas où une exception PDO survient
     */
    public function testRecupererNombreAdminThrowsException(): void
    {
        // Given le PDO mock lance une exception
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->will($this->throwException(new PDOException()));

        // When on appelle recupererNombreAdmin
        $nombre = $this->adminService->recupererNombreAdmin();

        // Then le résultat doit être 999
        $this->assertSame(999, $nombre);
    }
}