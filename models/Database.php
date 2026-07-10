<?php
final class Database {
    private function __construct() {}

    public static function getConnexion(): PDO {
        $sgbd="pgsql";
        $host = "127.0.0.1";
        $dbname = "restaurant_db";
        $username = "postgres";
        $password = "df2006";
        $port = "5432";
        $dsn = "$sgbd:host=$host;dbname=$dbname;port=$port";
        try {
            $pdo = new PDO($dsn, $username, $password);
            return $pdo;
        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }
}