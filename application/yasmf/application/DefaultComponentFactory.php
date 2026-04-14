<?php

namespace application\yasmf\application;

use controllers\accueilController;
use controllers\AdministrationController;
use services\AccueilService;
use services\Administration\AdministrationService;
use yasmf\ComponentFactory;
use yasmf\NoControllerAvailableForNameException;
use yasmf\NoServiceAvailableForNameException;

/**
 *  The controller factory
 */
class DefaultComponentFactory implements ComponentFactory
{

    private ?AccueilService $accueilService = null;

    private ?AdministrationService $administrationService = null;

    /**
     * @param string $controller_name the name of the controller to instanciate
     * @return mixed the controller
     * @throws NoControllerAvailableForNameException when controller is not found
     */
    public function buildControllerByName(string $controller_name): mixed {

        $clean_name = strtok($controller_name, '$');

        return match ($clean_name) {
            "Accueil" => $this->buildAccueilController(),
            "Administration" => $this->buildAdministrationController(),
            default => throw new NoControllerAvailableForNameException($controller_name)
        };
    }

    /**
     * @param string $service_name the name of the service
     * @return mixed the created service
     * @throws NoServiceAvailableForNameException when service is not found
     */
    public function buildServiceByName(string $service_name): mixed
    {
        return match($service_name) {
            "Accueil" => $this->buildAccueilService(),
            "Administration" => $this->buildAdministrationService(),
            default => throw new NoServiceAvailableForNameException($service_name)
        };
    }

    /**
     * @return AccueilService
     */
    private function buildAccueilService(): AccueilService
    {
        if ($this->accueilService == null) {
            $this->accueilService = new AccueilService();
        }
        return $this->accueilService;
    }

    /**
     * @return accueilController
     * @throws NoServiceAvailableForNameException
     */
    private function buildAccueilController(): accueilController
    {
        return new accueilController($this->buildServiceByName('Accueil'));
    }

    /**
     * @return AdministrationService
     */
    private function buildAdministrationService(): AdministrationService
    {
        if ($this->administrationService == null) {
            $this->administrationService = new AdministrationService();
        }
        return $this->administrationService;
    }

    /**
     * @return AdministrationController
     * @throws NoServiceAvailableForNameException
     */
    private function buildAdministrationController(): AdministrationController
    {
        return new AdministrationController($this->buildServiceByName('Administration'));
    }

}