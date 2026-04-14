<?php

namespace services\Administration;

use PHPUnit\Framework\TestCase;
use PDO;
use PDOStatement;
use PDOException;

class RoleServiceTest extends TestCase
{
    private RoleService $roleService;
    private PDO $pdoMock;
    private PDOStatement $stmtMock;

    protected function setUp(): void
    {
        parent::setUp();

        // Given un service RoleService
        $this->roleService = new RoleService();

        // Given un PDO mock et un PDOStatement mock
        $this->pdoMock = $this->createMock(PDO::class);
        $this->stmtMock = $this->createMock(PDOStatement::class);

        // Injection du PDO mock via Reflection
        $reflection = new \ReflectionClass($this->roleService);
        $propPDO = $reflection->getProperty('pdo');
        $propPDO->setValue($this->roleService, $this->pdoMock);
    }

    /**
     * Test de récupération de tous les rôles
     */
    public function testRecupererTousLesRolesSuccess(): void
    {
        // Given le PDO mock retourne un statement
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->willReturn($this->stmtMock);

        // Given le statement mock renvoie plusieurs rôles
        $this->stmtMock->expects($this->exactly(3))
            ->method('fetch')
            ->willReturnOnConsecutiveCalls(
                ['id_role' => 1, 'role' => 'Admin'],
                ['id_role' => 2, 'role' => 'Membre'],
                false
            );

        // When on appelle recupererTousLesRoles
        $roles = $this->roleService->recupererTousLesRoles();

        // Then on doit recevoir un tableau avec 2 éléments
        $this->assertIsArray($roles);
        $this->assertCount(2, $roles);
        $this->assertSame('Admin', $roles[0]['role']);
        $this->assertSame('Membre', $roles[1]['role']);
    }

    /**
     * Test de récupération de tous les rôles quand PDO lance une exception
     */
    public function testRecupererTousLesRolesThrowsException(): void
    {
        // Given le PDO mock lance une exception
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->will($this->throwException(new PDOException("Erreur BDD")));

        // Then on s'attend à une exception PDOException
        $this->expectException(PDOException::class);
        $this->expectExceptionMessage("Erreur sur tout les roles Erreur BDD");

        // When on appelle recupererTousLesRoles
        $this->roleService->recupererTousLesRoles();
    }

    /**
     * Test de récupération du rôle d'un utilisateur
     */
    public function testRecupererRoleSuccess(): void
    {
        $userId = 42;

        // Given le PDO mock prépare une requête
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->willReturn($this->stmtMock);

        // Given le statement mock simule bindParam et execute
        $this->stmtMock->expects($this->once())
            ->method('bindParam')
            ->with(':id', $userId);

        $this->stmtMock->expects($this->once())
            ->method('execute');

        // Given le statement mock retourne le rôle
        $this->stmtMock->expects($this->once())
            ->method('fetch')
            ->willReturn([3]); // id_role = 3

        // When on appelle recupererRole
        $roleId = $this->roleService->recupererRole($userId);

        // Then le rôle retourné doit être 3
        $this->assertSame(3, $roleId);
    }

    /**
     * Test de récupération du rôle d'un utilisateur avec exception PDO
     */
    public function testRecupererRoleThrowsException(): void
    {
        $userId = 42;

        // Given le PDO mock prépare une requête mais lance une exception
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->will($this->throwException(new PDOException("Erreur BDD")));

        // Then on s'attend à une exception PDOException
        $this->expectException(PDOException::class);
        $this->expectExceptionMessage("Erreur lors de la recupération des rolesErreur BDD");

        // When on appelle recupererRole
        $this->roleService->recupererRole($userId);
    }
}