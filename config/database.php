<?php
/**
 * Fichier de configuration de la base de données
 * 
 * POURQUOI CE FICHIER ?
 * - Centralise les informations de connexion
 * - Si on change de serveur, on modifie qu'ici
 * - Évite de répéter le code de connexion partout
 * 
 * QUAND L'UTILISER ?
 * - Dans TOUTES les pages qui ont besoin de la DB
 * - Exemple : require_once '../config/database.php';
 */

// Constantes de connexion (faciles à modifier)
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'portfolio_db');
define('DB_USER', getenv('DB_USER') ?: 'portfolio_user');
define('DB_PASS', getenv('DB_PASSWORD') ?: 'portfolio_password');
define('DB_CHARSET', 'utf8mb4');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    
    // Si on arrive ici, la connexion a réussi ! 🎉
    
} catch (PDOException $e) {
    die("erreur de connexion a la base de données : " . $e->getMessage());
}

?>