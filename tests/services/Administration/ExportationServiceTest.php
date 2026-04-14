<?php

namespace services\Administration;

use PHPUnit\Framework\TestCase;
use PDO;
use PDOStatement;
use Exception;

// Mock global de exportCSV avant l'inclusion du fichier réel
if (!function_exists('exportCSV')) {
    function exportCSV($data, $filename) {
        $GLOBALS['exportCSVCalled'] = true;       // flag pour vérifier l'appel
        $GLOBALS['exportCSVData'] = $data;        // données passées
        $GLOBALS['exportCSVFilename'] = $filename; // nom du fichier
    }
}
// Ce mock permet de retirer les exits de la méthode initiale

require_once __DIR__ . '/../../../application/modele/php/exportDonnees.php';

class ExportationServiceTest extends TestCase
{
    private ExportationService $exportService;
    private PDO $pdoMock;
    private PDOStatement $stmtMock;

    protected function setUp(): void
    {
        parent::setUp();

        // Given un service ExportationService
        $this->exportService = new ExportationService();

        // Mocks PDO et PDOStatement
        $this->pdoMock = $this->createMock(PDO::class);
        $this->stmtMock = $this->createMock(PDOStatement::class);

        // Injection du PDO mock dans le service via Reflection
        $reflection = new \ReflectionClass($this->exportService);
        $propPDO = $reflection->getProperty('pdo');
        $propPDO->setValue($this->exportService, $this->pdoMock);

        // Réinitialisation des flags globaux de exportCSV
        $GLOBALS['exportCSVCalled'] = false;
        $GLOBALS['exportCSVData'] = null;
        $GLOBALS['exportCSVFilename'] = null;
    }

    /**
     * Test de l'export complet de la table utilisateurs
     */
    public function testExporterTableUtilisateurs(): void
    {
        // Given un PDO préparé pour renvoyer des données utilisateurs
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->willReturn($this->stmtMock);

        $this->stmtMock->expects($this->once())
            ->method('execute');

        $this->stmtMock->method('fetch')
            ->willReturnOnConsecutiveCalls(
                ['id_membre' => 1, 'nom' => 'Dupont', 'prenom' => 'Jean', 'identifiant' => 'jdupont'],
                false
            );

        // When on appelle exporterTableUtilisateurs
        $this->exportService->exporterTableUtilisateurs();

        // Then la fonction exportCSV a été appelée
        $this->assertTrue($GLOBALS['exportCSVCalled']);
        $this->assertSame('Dupont', $GLOBALS['exportCSVData'][0]['nom']);
        $this->assertStringContainsString('membres', $GLOBALS['exportCSVFilename']);
    }

    /**
     * Test de l'export personnalisé avec colonnes sélectionnées
     */
    public function testExporterDonneesUtilisateurPersonnalise(): void
    {
        // Given le PDO préparé pour renvoyer des membres
        $this->pdoMock->method('prepare')->willReturn($this->stmtMock);
        $this->stmtMock->method('execute');

        $this->stmtMock->method('fetch')
            ->willReturnOnConsecutiveCalls(
                ['nom' => 'Dupont', 'prenom' => 'Jean', 'mail' => 'test@test.fr'],
                false
            );

        // When on appelle exporterDonneesUtilisateurPersonnalise
        $this->exportService->exporterDonneesUtilisateurPersonnalise(
            'Dupont', 'Jean', 'test@test.fr', '', '', '', ''
        );

        // Then exportCSV a été appelé
        $this->assertTrue($GLOBALS['exportCSVCalled']);
        $this->assertSame('Dupont', $GLOBALS['exportCSVData'][0]['nom']);
    }

    /**
     * Test de l'exception quand aucune colonne n'est sélectionnée
     */
    public function testExporterDonneesUtilisateurPersonnaliseThrowsNoColumns(): void
    {
        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Aucune colonne sélectionnée pour l'export.");

        // Given aucune colonne sélectionnée
        // When on appelle exporterDonneesUtilisateurPersonnalise
        $this->exportService->exporterDonneesUtilisateurPersonnalise('', '', '', '', '', '', '');

        // Then une Exception est levée
    }

    /**
     * Test de l'exception quand aucune donnée à exporter
     */
    public function testExporterDonneesUtilisateurPersonnaliseThrowsNoData(): void
    {
        // Given PDO préparé pour ne renvoyer aucune donnée
        $this->pdoMock->method('prepare')->willReturn($this->stmtMock);
        $this->stmtMock->method('execute');
        $this->stmtMock->method('fetch')->willReturn(false); // pas de données

        $this->expectException(Exception::class);
        $this->expectExceptionMessage("Aucune donnée à exporter pour cette sélection.");

        // When on appelle exporterDonneesUtilisateurPersonnalise
        $this->exportService->exporterDonneesUtilisateurPersonnalise('Dupont', '', '', '', '', '', '');

        // Then une Exception est levée
    }
}