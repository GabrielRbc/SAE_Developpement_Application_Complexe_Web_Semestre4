<?php

namespace services\Administration;

use PHPUnit\Framework\TestCase;
use application\yasmf\services\Administration\MembreService;

class AdministrationServiceTest extends TestCase
{
    private AdministrationService $adminService;
    private $mockAssociationService;
    private $mockMembreService;
    private $mockRoleService;

    protected function setUp(): void
    {
        parent::setUp();

        // Mocks des sous-services
        $this->mockAssociationService = $this->createMock(AssociationService::class);
        $this->mockMembreService = $this->createMock(MembreService::class);
        $this->mockRoleService = $this->createMock(RoleService::class);

        // Crée l'instance réelle du service
        $this->adminService = new AdministrationService();

        // Injection des services mockés via Reflection
        $reflection = new \ReflectionClass($this->adminService);

        $propAssoc = $reflection->getProperty('associationService');
        $propAssoc->setValue($this->adminService, $this->mockAssociationService);

        $propMembre = $reflection->getProperty('membreService');
        $propMembre->setValue($this->adminService, $this->mockMembreService);

        $propRole = $reflection->getProperty('roleService');
        $propRole->setValue($this->adminService, $this->mockRoleService);
    }

    /**
     * Test de getDonneesPourVueAdministration
     */
    public function testGetDonneesPourVueAdministration(): void
    {
        // Given un service Administration avec les sous-services mockés
        $this->mockAssociationService
            ->method('getInfosAsso')
            ->willReturn([['nom' => 'asso1']]);
        $this->mockRoleService
            ->method('recupererTousLesRoles')
            ->willReturn(['admin', 'user']);
        $this->mockMembreService
            ->method('recupererMembreTrie')
            ->with('tri', 'role', 'recherche', 1)
            ->willReturn(['membre1', 'membre2']);

        // When on appelle getDonneesPourVueAdministration
        $result = $this->adminService->getDonneesPourVueAdministration('tri', 'role', 'recherche', 1);

        // Then le résultat contient les clés et valeurs attendues
        $this->assertIsArray($result);
        $this->assertArrayHasKey('infoAssociation', $result);
        $this->assertArrayHasKey('listeRoles', $result);
        $this->assertArrayHasKey('listeMembres', $result);

        $this->assertSame(['nom' => 'asso1'], $result['infoAssociation']);
        $this->assertSame(['admin', 'user'], $result['listeRoles']);
        $this->assertSame(['membre1', 'membre2'], $result['listeMembres']);
    }

    /**
     * Test des getters pour les sous-services
     */
    public function testGettersReturnCorrectService(): void
    {
        // Given un service Administration avec les sous-services mockés

        // When on appelle les getters
        $membreService = $this->adminService->membre();
        $associationService = $this->adminService->association();
        $roleService = $this->adminService->role();

        // Then chaque getter retourne bien le mock correspondant
        $this->assertSame($this->mockMembreService, $membreService);
        $this->assertSame($this->mockAssociationService, $associationService);
        $this->assertSame($this->mockRoleService, $roleService);
    }
}