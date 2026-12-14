<?php
require_once 'config/database.php';

// Le menu propose uniquement les marques présentes dans le catalogue.
$stmtMarques = $pdo->prepare('SELECT DISTINCT marque FROM vehicules ORDER BY marque ASC');
$stmtMarques->execute();
$marques = $stmtMarques->fetchAll(PDO::FETCH_COLUMN);
$stmtMarques->closeCursor();

$recherche = '';
if (isset($_GET['recherche']) && is_string($_GET['recherche'])) {
    $recherche = mb_substr(trim($_GET['recherche']), 0, 100);
}

$marque = '';
// Une marque saisie dans l’URL doit aussi figurer dans la liste du menu.
if (isset($_GET['marque']) && is_string($_GET['marque'])) {
    $marqueSaisie = trim($_GET['marque']);
    if (in_array($marqueSaisie, $marques, true)) {
        $marque = $marqueSaisie;
    }
}

$sql = 'SELECT id, nom_vehicule, marque, annee_vehicule, carburant, kilometrage, prix, statut
        FROM vehicules
        WHERE 1=1';
$params = [];

// Le mot-clé et la marque se combinent. Leurs valeurs sont transmises à part à la requête préparée.
if ($recherche !== '') {
    $sql .= ' AND (nom_vehicule LIKE ? OR marque LIKE ? OR description LIKE ?)';
    $motCle = '%' . $recherche . '%';
    $params[] = $motCle;
    $params[] = $motCle;
    $params[] = $motCle;
}

if ($marque !== '') {
    $sql .= ' AND marque = ?';
    $params[] = $marque;
}

$sql .= ' ORDER BY marque ASC, nom_vehicule ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$vehicules = $stmt->fetchAll(PDO::FETCH_ASSOC);
$stmt->closeCursor();

include 'includes/header.php';
?>

<h1>Catalogue des véhicules</h1>

<form method="get" action="index.php" class="form-filtre">
    <input type="text" name="recherche" placeholder="Rechercher un véhicule..."
           value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>">

    <select name="marque">
        <option value="">Toutes les marques</option>

        <?php foreach ($marques as $m) : ?>
            <option value="<?= htmlspecialchars($m, ENT_QUOTES, 'UTF-8') ?>"
                <?= ($marque === $m) ? 'selected' : '' ?>>
                <?= htmlspecialchars($m, ENT_QUOTES, 'UTF-8') ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="btn-filtre">Filtrer</button>
    <a href="index.php" class="btn-reset">Réinitialiser</a>
</form>

<?php if (empty($vehicules)) : ?>
    <p class="alert info">Aucun véhicule trouvé pour ces critères.</p>
<?php else : ?>
    <div class="grid-catalogue">
        <?php foreach ($vehicules as $v) : ?>
            <?php
            // Le badge reprend la couleur du statut affiché sur la fiche du véhicule.
            $classeStatut = 'badge-dispo';
            if ($v['statut'] === 'Réservé') {
                $classeStatut = 'badge-reserve';
            } elseif ($v['statut'] === 'Vendu') {
                $classeStatut = 'badge-vendu';
            }
            ?>

            <div class="card">
                <div class="card-body">
                    <span class="badge <?= $classeStatut ?>"><?= htmlspecialchars($v['statut'], ENT_QUOTES, 'UTF-8') ?></span>
                    <h2><?= htmlspecialchars($v['nom_vehicule'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="annee"><?= htmlspecialchars($v['marque'], ENT_QUOTES, 'UTF-8') ?></p>
                    <ul class="details">
                        <li>
                            <span>Année</span>
                            <strong><?= (int) $v['annee_vehicule'] ?></strong>
                        </li>
                        <li>
                            <span>Carburant</span>
                            <strong><?= htmlspecialchars($v['carburant'], ENT_QUOTES, 'UTF-8') ?></strong>
                        </li>
                        <li>
                            <span>Kilométrage</span>
                            <strong><?= number_format((int) $v['kilometrage'], 0, ',', ' ') ?> km</strong>
                        </li>
                    </ul>
                    <p class="prix"><?= number_format((float) $v['prix'], 2, ',', ' ') ?> €</p>

                    <a href="fiche_vehicule.php?id=<?= (int) $v['id'] ?>" class="btn-fiche">Voir la fiche</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php
include 'includes/footer.php';
?>
