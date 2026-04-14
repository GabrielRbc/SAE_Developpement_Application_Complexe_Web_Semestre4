<?php
session_start();

include(__DIR__ . "/../FONCTIONS/connexionBD.php");
include(__DIR__ . "/../FONCTIONS/fonctionsJSON.php");
include(__DIR__ . "/../FONCTIONS/fonctionsPHP.php");

$pdo = getPDO();

// récupération de la route
$route = "";
if(!empty($_GET['demande'])){
    $url = explode("/", filter_var($_GET['demande'], FILTER_SANITIZE_URL));
    $route = $url[0];
}

// récupération des headers
$headers = array_change_key_case(getallheaders(), CASE_LOWER);

$apiKey = $headers['apikey'] ?? null;
$id_demande  = $headers['id_demande'] ?? null;

// récupération du body JSON
$body = json_decode(file_get_contents("php://input"), true);

switch ($_SERVER["REQUEST_METHOD"]) {

    case "GET":
        switch($route) {

            case "fiche":
                getFiche($pdo, $apiKey);
                break;

            case "information":
                getInformation($pdo, $apiKey);
                break;

            case "typeDemandes" :
                getTypeDemandes($pdo, $apiKey);
                break;

            case "mesDemandes":
                getMesDemandes($pdo, $apiKey);
                break;

            case "maDemande":
                getMaDemande($pdo, $apiKey, $id_demande);
                break;

            default:
                sendJson([
                    "status"=>"KO",
                    "message"=>"Route GET inconnue"
                ],404);
        }
        break;

    case "POST":
        switch($route){

            case "login":
                login($pdo, $body);
                break;

            case "setDemande":
                setDemande($pdo, $body);
                break;

            default:
                sendJson([
                    "status"=>"KO",
                    "message"=>"Route POST inconnue : " . $route
                ],404);
        }
        break;
        
    default:
        sendJson([
            "status"=>"KO",
            "message"=>"Méthode HTTP non supportée"
        ],405);
}