<?php
/*
 * yasmf - Yet Another Simple MVC Framework (For PHP)
 *     Copyright (C) 2023   Franck SILVESTRE
 *
 *     This program is free software: you can redistribute it and/or modify
 *     it under the terms of the GNU Affero General Public License as published
 *     by the Free Software Foundation, either version 3 of the License, or
 *     (at your option) any later version.
 *
 *     This program is distributed in the hope that it will be useful,
 *     but WITHOUT ANY WARRANTY; without even the implied warranty of
 *     MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *     GNU Affero General Public License for more details.
 *
 *     You should have received a copy of the GNU Affero General Public License
 *     along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

namespace application;

use application\yasmf\application\DefaultComponentFactory;
use controllers\AccueilController;
use controllers\AdministrationController;
use services\AccueilService;
use services\Administration\AdministrationService;
use yasmf\NoControllerAvailableForNameException;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use yasmf\NoServiceAvailableForNameException;

#[CoversClass(DefaultComponentFactory::class)]
#[UsesClass(AccueilController::class)]
#[UsesClass(AccueilService::class)]
#[UsesClass(AdministrationController::class)]
#[UsesClass(AdministrationService::class)]
class DefaultComponentFactoryTest extends TestCase {

    private DefaultComponentFactory $componentFactory;

    public function setUp(): void
    {
        parent::setUp();
        // given a component factory
        $this->componentFactory = new DefaultComponentFactory();
    }

    /**
     * @throws NoControllerAvailableForNameException
     */
    public function testBuildControllerByName_Accueil()
    {
        // given a component factory
        $componentFactory = new DefaultComponentFactory();
        // when ask for home controller
        $controller = $componentFactory->buildControllerByName("Accueil");
        // then the controller is HomeController instance
        self::assertInstanceOf(AccueilController::class,$controller);
    }

    /**
     * @throws NoControllerAvailableForNameException
     */
    public function testBuildControllerByName_Administration()
    {
        // given a component factory
        $componentFactory = new DefaultComponentFactory();
        // when ask for home controller
        $controller = $componentFactory->buildControllerByName("Administration");
        // then the controller is HomeController instance
        self::assertInstanceOf(AdministrationController::class,$controller);
    }

    public function testBuildControllerByName_Other()
    {
        // given a component factory
        $componentFactory = new DefaultComponentFactory();
        // expected exception when ask for a non-existant controller
        $this->expectException(NoControllerAvailableForNameException::class);
        $componentFactory->buildControllerByName("NoController");
    }

    public function testBuildServiceByName_Accueil()
    {
        // when ask for user service
        $service = $this->componentFactory->buildServiceByName("Accueil");
        // then the service is UsersService instance
        self::assertInstanceOf(AccueilService::class,$service);
    }

    public function testBuildServiceByName_Administration()
    {
        // when ask for user service
        $service = $this->componentFactory->buildServiceByName("Administration");
        // then the service is UsersService instance
        self::assertInstanceOf(AdministrationService::class,$service);
    }

    public function testBuildServiceByName_Other()
    {
        // expected exception when ask for a non-existant service
        $this->expectException(NoServiceAvailableForNameException::class);
        $this->componentFactory->buildServiceByName("NoService");
    }

}
