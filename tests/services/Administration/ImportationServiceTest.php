<?php

namespace services\Administration;

use PHPUnit\Framework\TestCase;
use PDO;
use Exception;

// Mock global de ecrireCSVmembreDansBD
if (!function_exists('ecrireCSVmembreDansBD')) {
    function ecrireCSVmembreDansBD(PDO $pdo, string $cheminFichier): true
    {
        $GLOBALS['ecrireCSVCalled'] = true;
        $GLOBALS['ecrireCSVPath'] = $cheminFichier;
        return true; // on simule que l'insertion en BD réussit
    }
}

require_once __DIR__ . '/../../../application/modele/php/importDonnees.php';

class ImportationServiceTest extends TestCase
{
    private ImporationService $importService;
    private PDO $pdoMock;

    protected function setUp(): void
    {
        parent::setUp();

        // Given un service ImporationService
        $this->importService = new ImporationService();

        // Given un PDO mock
        $this->pdoMock = $this->createMock(PDO::class);

        // Réinitialisation des flags globaux
        $GLOBALS['ecrireCSVCalled'] = false;
        $GLOBALS['ecrireCSVPath'] = null;
    }

    /**
     * Test upload CSV sans fichier
     * @throws Exception
     */
    public function testUploadCSVmembresNoFile(): void
    {
        // Given pas de fichier uploadé
        $_FILES = [];

        // When on appelle uploadCSVmembres
        $result = $this->importService->uploadCSVmembres($this->pdoMock);

        // Then une exception est retournée (texte)
        $this->assertSame("Aucun fichier n'a été sélectionné", $result);
    }

    /**
     * Test upload CSV mauvais format
     * @throws Exception
     */
    public function testUploadCSVmembresWrongFormat(): void
    {
        // Given un fichier non CSV
        $_FILES['csvMembreAsso'] = [
            'name' => 'test.txt',
            'tmp_name' => '/tmp/php123',
            'size' => 1024,
            'error' => UPLOAD_ERR_OK
        ];

        // When on appelle uploadCSVmembres
        $result = $this->importService->uploadCSVmembres($this->pdoMock);

        // Then une erreur est retournée
        $this->assertSame("Le fichier doit être au format CSV", $result);
    }

    /**
     * Test upload CSV trop volumineux
     * @throws Exception
     */
    public function testUploadCSVmembresTooBig(): void
    {
        // Given un fichier trop gros
        $_FILES['csvMembreAsso'] = [
            'name' => 'test.csv',
            'tmp_name' => '/tmp/php123',
            'size' => 2 * 1024 * 1024, // 2Mo
            'error' => UPLOAD_ERR_OK
        ];

        // When on appelle uploadCSVmembres
        $result = $this->importService->uploadCSVmembres($this->pdoMock);

        // Then une erreur est retournée
        $this->assertSame("La taille du fichier est trop grande.", $result);
    }
}