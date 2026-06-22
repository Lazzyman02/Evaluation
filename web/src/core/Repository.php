<?php
namespace App\Core;

use PDO;
use PDOException;

abstract class Repository {
    protected static $database = null;

    protected function getDB() {
        if (self::$database === null) {
            try {
                self::$database = new PDO("mysql:host=localhost;dbname=wallet_db;charset=utf8", "root", "", [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);
            } catch (PDOException $e) {
                die("Erreur de connexion : " . $e->getMessage());
            }
        }
        return self::$database;
    }
}