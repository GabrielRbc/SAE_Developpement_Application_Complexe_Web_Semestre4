<?php

namespace services;

use PDO;
use PDOStatement;
use PHPUnit\Framework\TestCase;

class AccueilServiceTest extends TestCase
{
    private AccueilService $service;
    private $pdoMock;
    private $stmtMock;

    protected function setUp(): void
    {
        parent::setUp();

        // Given un service AccueilService et un PDO mocké
        $this->service = new AccueilService();
        $this->pdoMock = $this->createMock(PDO::class);
        $this->stmtMock = $this->createMock(PDOStatement::class);
    }

    /**
     * Test de la récupération des informations de l'association
     */
    public function testRecupererInfosAsso(): void
    {
        // Given un PDO mocké qui renvoie un PDOStatement
        $expectedData = [
            'nom' => 'Asso1',
            'a_propos' => 'À propos',
            'mentions_legales' => 'Mentions',
            'num_tel' => '0123456789',
            'email' => 'test@asso.com',
            'ville' => 'Paris',
            'code_postal' => '75001',
            'logo' => 'logo.png'
        ];

        $this->pdoMock
            ->method('prepare')
            ->with($this->stringContains('SELECT nom, a_propos'))
            ->willReturn($this->stmtMock);

        $this->stmtMock
            ->method('execute')
            ->willReturn(true);

        $this->stmtMock
            ->method('fetch')
            ->with(PDO::FETCH_ASSOC)
            ->willReturn($expectedData);

        // When on appelle recupererInfosAsso
        $result = $this->service->recupererInfosAsso($this->pdoMock);

        // Then on obtient les données de l'association
        $this->assertIsArray($result);
        $this->assertSame($expectedData, $result);
    }

    /**
     * Test de la récupération du rôle d'un utilisateur
     */
    public function testRecupererRole(): void
    {
        // Given un utilisateur avec un rôle
        $idUser = 42;
        $expectedRole = 3;

        $this->pdoMock
            ->method('prepare')
            ->with($this->stringContains('SELECT role.id_role'))
            ->willReturn($this->stmtMock);

        $this->stmtMock
            ->method('execute')
            ->with([$idUser])
            ->willReturn(true);

        $this->stmtMock
            ->method('fetchColumn')
            ->willReturn($expectedRole);

        // When on appelle recupererRole
        $role = $this->service->recupererRole($this->pdoMock, $idUser);

        // Then le rôle retourné correspond à celui attendu
        $this->assertIsInt($role);
        $this->assertSame($expectedRole, $role);
    }
}