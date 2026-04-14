<?php
    function getPDO(){
        $host = "localhost";
        $db = "gestion_associations";
        $user = "root";
        $pass = "root";
        $charset = "utf8";
        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

        $option = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ];

        try {
            return new PDO($dsn, $user, $pass, $option);
        } catch (PDOException $e) {
            $infos['status'] = 'KO';
            $infos['message'] = "Le serveur de base de données est indisponible. Réessayez plus tard.";
            sendJson($infos, 500);
            exit;
        }
    }

?>