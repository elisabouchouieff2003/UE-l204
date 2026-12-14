<?php
// HttpOnly bloque la lecture du cookie par JavaScript. SameSite limite son envoi entre sites.
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Un visiteur doit se connecter avant de pouvoir accéder aux pages privées.
function exigerConnexion(): void {
    if (!isset($_SESSION['id'])) {
        header('Location: login.php');
        exit;
    }
}

// Le rôle est vérifié même si la page est ouverte directement depuis son URL.
function exigerAdmin(): void {
    exigerConnexion();
    if (($_SESSION['role'] ?? '') !== 'administrateur') {
        header('Location: index.php');
        exit;
    }
}

// Les formulaires de la session partagent le même jeton aléatoire.
function genererCsrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// hash_equals compare les jetons sans révéler où se trouve une différence.
function verifierCsrf($token): bool {
    return isset($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

// Un champ envoyé sous forme de tableau est traité comme un champ vide.
function champTexte($data, $champ) {
    if (isset($data[$champ]) && is_string($data[$champ])) {
        return trim($data[$champ]);
    }
    return '';
}

// Les formulaires d’ajout et de modification suivent les mêmes règles côté serveur.
function validerVehicule(array $data): array {
    $erreurs = [];

    $nom         = champTexte($data, 'nom_vehicule');
    $marque      = champTexte($data, 'marque');
    $carburant   = champTexte($data, 'carburant');
    $statut      = champTexte($data, 'statut');
    $description = champTexte($data, 'description');

    $annee       = filter_var(champTexte($data, 'annee_vehicule'), FILTER_VALIDATE_INT);
    $kilometrage = filter_var(champTexte($data, 'kilometrage'), FILTER_VALIDATE_INT);
    $prix        = filter_var(champTexte($data, 'prix'), FILTER_VALIDATE_FLOAT);

    // Ces libellés reprennent les ENUM de MySQL, dont Electrique sans accent.
    $carburantsValides = ['Essence', 'Diesel', 'Hybride', 'Electrique'];
    $statutsValides    = ['Disponible', 'Vendu', 'Réservé'];
    $anneeMax          = (int) date('Y') + 1;

    if ($nom === '' || mb_strlen($nom) > 255) {
        $erreurs[] = "Le nom du véhicule est obligatoire (255 caractères max).";
    }
    if ($marque === '' || mb_strlen($marque) > 255) {
        $erreurs[] = "La marque est obligatoire (255 caractères max).";
    }
    // 1901 est la première année non nulle du type YEAR(4). Le formulaire accepte jusqu’à l’année prochaine.
    if ($annee === false || $annee < 1901 || $annee > $anneeMax) {
        $erreurs[] = "L'année doit être comprise entre 1901 et $anneeMax.";
    }
    if (!in_array($carburant, $carburantsValides, true)) {
        $erreurs[] = "Type de carburant invalide.";
    }
    if ($kilometrage === false || $kilometrage < 0 || $kilometrage > 2147483647) {
        $erreurs[] = "Le kilométrage doit être un entier positif valide.";
    }
    // DECIMAL(10,2) réserve huit chiffres avant la virgule et deux après.
    if ($prix === false || $prix < 0 || $prix > 99999999.99) {
        $erreurs[] = "Le prix doit être un nombre positif valide.";
    }
    if (!in_array($statut, $statutsValides, true)) {
        $erreurs[] = "Statut invalide.";
    }

    return [
        'erreurs' => $erreurs,
        'donnees' => [
            'nom_vehicule'   => $nom,
            'marque'         => $marque,
            'annee_vehicule' => $annee,
            'carburant'      => $carburant,
            'kilometrage'    => $kilometrage,
            'prix'           => $prix,
            'statut'         => $statut,
            'description'    => $description,
        ]
    ];
}
