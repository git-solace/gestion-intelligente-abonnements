<?php
// Connexion à la base MySQL. Réglages par défaut de XAMPP : utilisateur root, sans mot de passe.
date_default_timezone_set('Africa/Casablanca');
session_start();

$dsn = getenv('SMARTSUB_DSN') ?: 'mysql:host=localhost;dbname=smartsub;charset=utf8mb4';
try {
    $bdd = new PDO($dsn, 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    exit('Connexion à la base impossible. Vérifiez que MySQL est démarré dans XAMPP et que schema.sql est importé.');
}
require __DIR__ . '/fonctions.php';
