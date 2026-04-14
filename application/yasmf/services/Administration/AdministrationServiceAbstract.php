<?php

namespace services\Administration;

require_once __DIR__ . '/../../../modele/php/configBd.php';
use PDO;

abstract class AdministrationServiceAbstract
{
    /** Instance de connexion à la base de donnée*/
    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = connexion();
    }



}