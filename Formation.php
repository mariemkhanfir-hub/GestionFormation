<?php
// models/Formation.php

require_once 'Database.php';

class Formation {

    // Retourner toutes les formations
    public static function getAll(): array {

        $pdo = Database::connect();

        $stmt = $pdo->query(
            'SELECT * FROM formations ORDER BY id DESC'
        );

        return $stmt->fetchAll();
    }

    // Retourner une formation par ID
    public static function getById($id): array|false {

        $pdo = Database::connect();

        $stmt = $pdo->prepare(
            'SELECT * FROM formations WHERE id = ?'
        );

        $stmt->execute([$id]);

        return $stmt->fetch();
    }
}
?>