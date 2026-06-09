<?php
namespace App\Models;

/**
 * Game Model
 */
class Game {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM games ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM games WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create($titel, $genre, $release_jaar) {
        $stmt = $this->conn->prepare("INSERT INTO games (titel, genre, release_jaar) VALUES (:titel, :genre, :jaar)");
        return $stmt->execute([
            'titel' => $titel, 
            'genre' => $genre, 
            'jaar' => $release_jaar
        ]);
    }

    public function update($id, $titel, $genre, $release_jaar) {
        $stmt = $this->conn->prepare("UPDATE games SET titel = :titel, genre = :genre, release_jaar = :jaar WHERE id = :id");
        return $stmt->execute([
            'titel' => $titel, 
            'genre' => $genre, 
            'jaar' => $release_jaar, 
            'id' => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM games WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}