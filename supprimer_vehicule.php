<?php
require_once 'config/securite.php';
exigerAdmin();

require_once 'config/database.php';

// La suppression exige un POST pour qu’un simple lien ne puisse pas retirer un véhicule.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Méthode non autorisée.');
}

// Le jeton relie la demande de suppression à la session de l’administrateur.
if (!verifierCsrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Requête invalide (jeton de sécurité manquant ou expiré).');
}

// Avant le DELETE, on accepte uniquement un identifiant entier strictement positif.
if (!isset($_POST['id']) || !is_string($_POST['id']) || !ctype_digit($_POST['id'])) {
    http_response_code(400);
    exit('Identifiant de véhicule invalide.');
}

$id = (int) $_POST['id'];
if ($id <= 0) {
    http_response_code(400);
    exit('Identifiant de véhicule invalide.');
}

$stmt = $pdo->prepare('DELETE FROM vehicules WHERE id = :id');
$stmt->execute([':id' => $id]);
$stmt->closeCursor();

header('Location: admin.php?success=suppression');
exit;
