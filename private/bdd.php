<?php
// Connexion à la base (MAMP : MySQL sur le port 8889).
// La base est créée et remplie automatiquement au premier lancement,
// puis resynchronisée quand un fichier de private/cours/ change.

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../model/Installation.php';

function bdd(): PDO
{
    static $bdd = null;
    if ($bdd) {
        return $bdd;
    }
    try {
        $bdd = new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        exit('<h1>Base de données injoignable</h1><p>Vérifie que MySQL tourne dans MAMP et les identifiants dans <code>private/config.php</code>.</p>');
    }
    $bdd->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $bdd->exec('USE `' . DB_NAME . '`');

    $installation = new Installation($bdd);
    $installation->synchroniser();

    return $bdd;
}

$bdd = bdd();
