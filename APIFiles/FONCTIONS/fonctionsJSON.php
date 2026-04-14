<?php
    function sendJson($infos, $codeRetour){
        header("Access-Control-Allow-Origin: *");
        header("Content-Type: application/json; charset=UTF-8");
        header("Access-Control-Allow-Methods: POST, GET, DELETE, PUT");

        http_response_code($codeRetour);
        echo json_encode($infos, JSON_UNESCAPED_UNICODE);
    }
?>