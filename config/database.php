<?php
// MAMP sur Mac, WampServer ou XAMPP sur Windows.
if (PHP_OS_FAMILY === 'Darwin') {
    $host = 'localhost';
    $port = '8889';
    $user = 'root';
    $pass = 'root';
} else {
    $host = 'localhost';
    $port = '3306';
    $user = 'root';
    $pass = '';
}

$dbname = 'concessionnaire';

// PDO signale les erreurs par des exceptions et laisse MySQL préparer les requêtes.
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// La connexion utilise UTF-8 pour conserver les accents des marques et des descriptions.
try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8",
        $user,
        $pass,
        $options
    );
} catch (PDOException $e) {
    // Le détail de la panne reste dans le journal du serveur.
    error_log('Erreur PDO : ' . $e->getMessage());
    http_response_code(500);
    exit('Erreur de connexion à la base de données. Veuillez réessayer plus tard.');
}
