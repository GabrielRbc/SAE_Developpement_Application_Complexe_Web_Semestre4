<?php

    /**
     * Crée et retourne une connexion PDO à la base de données de l'application.
     *
     * @return PDO Connexion PDO configurée
     * @throws PDOException si la connexion échoue
     */
function connexion(): PDO {
    try {
        $host = getenv('DB_HOST') ?: 'localhost';
        $db = getenv('DB_NAME') ?: 'gestion_associations';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: 'root';
        $charset = "utf8";

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

        return new PDO($dsn, $user, $pass);
    } catch (Exception $e) {
        throw new PDOException('Erreur de connexion à la base de données');
    }
}