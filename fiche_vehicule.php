<?php
require_once 'config/database.php';

// Avant de chercher la fiche, on vérifie que l’URL contient un entier positif écrit en chiffres.
if (!isset($_GET['id']) || !is_string($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int) $_GET['id'];
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('
    SELECT id, nom_vehicule, marque, annee_vehicule, carburant, kilometrage, prix, statut, description
    FROM vehicules
    WHERE id = :id
');
$stmt->execute([':id' => $id]);
$vehicule = $stmt->fetch(PDO::FETCH_ASSOC);
$stmt->closeCursor();

// Un ancien lien peut pointer vers un véhicule retiré du catalogue.
if (!$vehicule) {
    header('Location: index.php');
    exit;
}

// La fiche utilise les mêmes couleurs de statut que le catalogue.
$classeStatut = 'badge-dispo';
if ($vehicule['statut'] === 'Réservé') {
    $classeStatut = 'badge-reserve';
} elseif ($vehicule['statut'] === 'Vendu') {
    $classeStatut = 'badge-vendu';
}

$description = trim((string) ($vehicule['description'] ?? ''));
if ($description === '') {
    $description = 'Aucune description disponible.';
}

require_once 'includes/header.php';
?>

<section class="fiche-vehicule">
    <h1><?= htmlspecialchars($vehicule['nom_vehicule'], ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="annee">
        <?= htmlspecialchars($vehicule['marque'], ENT_QUOTES, 'UTF-8') ?> - <?= (int) $vehicule['annee_vehicule'] ?>
    </p>
    <span class="badge <?= $classeStatut ?>">
        <?= htmlspecialchars($vehicule['statut'], ENT_QUOTES, 'UTF-8') ?>
    </span>

    <div class="fiche-details">
        <div class="fiche-info">
            <i class="bi bi-fuel-pump"></i>
            <span>Carburant</span>
            <strong><?= htmlspecialchars($vehicule['carburant'], ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
        <div class="fiche-info">
            <i class="bi bi-speedometer2"></i>
            <span>Kilométrage</span>
            <strong><?= number_format((int) $vehicule['kilometrage'], 0, ',', ' ') ?> km</strong>
        </div>
    </div>

    <div class="fiche-details">
        <div class="fiche-info">
            <i class="bi bi-calendar"></i>
            <span>Année</span>
            <strong><?= (int) $vehicule['annee_vehicule'] ?></strong>
        </div>
        <div class="fiche-info">
            <i class="bi bi-currency-euro"></i>
            <span>Prix</span>
            <strong class="prix"><?= number_format((float) $vehicule['prix'], 2, ',', ' ') ?> €</strong>
        </div>
    </div>

    <div class="fiche-description">
        <h2>Description du véhicule</h2>
        <p><?= nl2br(htmlspecialchars($description, ENT_QUOTES, 'UTF-8')) ?></p>
    </div>

    <a href="index.php" class="btn-fiche">Retour au catalogue</a>
</section>

<?php require_once 'includes/footer.php'; ?>
