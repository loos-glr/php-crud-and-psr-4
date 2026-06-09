<?php
namespace App\Config;

// Omdat we nu in de App\Config namespace zitten, moeten we aangeven 
// dat we de standaard PHP klassen (PDO en PDOException) uit de globale namespace willen gebruiken.
use PDO;
use PDOException;

/**
 * Database Configuratie Klasse
 */
class Database {
    private $pdo;

    public function __construct() {
        // We plaatsen de SQLite database in de root map
        $dbFile = __DIR__ . '/../../games.sqlite';
        
        try {
            $this->pdo = new PDO("sqlite:" . $dbFile);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            $this->initDatabase();
        } catch (PDOException $e) {
            die("Database connectie mislukt: " . $e->getMessage());
        }
    }

    private function initDatabase() {
        $query = "CREATE TABLE IF NOT EXISTS games (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            titel TEXT NOT NULL,
            genre TEXT NOT NULL,
            release_jaar INTEGER NOT NULL
        )";
        $this->pdo->exec($query);
    }

    public function getConnection() {
        return $this->pdo;
    }
}