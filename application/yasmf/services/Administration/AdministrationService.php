<?php

namespace services\Administration;

use application\yasmf\services\Administration\MembreService;

class AdministrationService extends AdministrationServiceAbstract
{
    private AssociationService $associationService;
    private MembreService $membreService;
    private RoleService $roleService;

    public function __construct()
    {
        parent::__construct();
        // Initialisation des sous-services
        $this->associationService = new AssociationService();
        $this->membreService = new MembreService();
        $this->roleService = new RoleService();
    }

    /**
     * Regroupe toutes les données nécessaires pour la vue Administration
     */
    public function getDonneesPourVueAdministration(string $tri, string $filtreRole, string $recherche, ?int $statutSQL): array
    {
        return [
            'infoAssociation' => $this->associationService->getInfosAsso()[0] ?? [],
            'listeRoles'      => $this->roleService->recupererTousLesRoles(),
            'listeMembres'    => $this->membreService->recupererMembreTrie(
                $tri, $filtreRole, $recherche, $statutSQL
            )
        ];
    }

    public function membre(): MembreService
    {
        return $this->membreService;
    }
    public function association(): AssociationService
    {
        return $this->associationService;
    }

    public function role(): RoleService
    {
        return $this->roleService;
    }


}