<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

const PREFIX_TO_RELATIVE_PATH = "SAE_S4_WEB/application";

require __DIR__ . '/../../vendor/autoload.php';

require __DIR__ . '/ComponentFactory.php';
require __DIR__ . '/application/DefaultComponentFactory.php';
require __DIR__ . '/DataSource.php';
require __DIR__ . '/HttpHelper.php';
require __DIR__ . '/NoControllerAvailableForNameException.php';
require __DIR__ . '/NoServiceAvailableForNameException.php';
require __DIR__ . '/Router.php';
require __DIR__ . '/View.php';

use application\yasmf\application\DefaultComponentFactory;
use yasmf\DataSource;
use yasmf\Router;

$dataSource = new DataSource(
    'localhost',
    '3306',
    'gestion_associations',
    'root',
    'root',
    'utf8'
);

$router = new Router(new DefaultComponentFactory());
$router->route(PREFIX_TO_RELATIVE_PATH, $dataSource);