<?php
require_once 'config/securite.php';
// La modification est réservée aux administrateurs, y compris en accès direct.
exigerAdmin();

$id = $_GET['id'] ?? null;
if (!is_string($id) || !ctype_digit($id) || (int) $id <= 0) {
    header('Location: index.php');
    exit;
}

require_once 'config/database.php';

// La fiche existante fournit les valeurs à afficher à l’ouverture du formulaire.
$stmt = $pdo->prepare('
    SELECT nom_vehicule, marque, annee_vehicule, carburant, kilometrage, prix, statut
    FROM vehicules WHERE id = :id
');
$stmt->execute(['id' => $id]);
$valeurs = $stmt->fetch(PDO::FETCH_ASSOC);
$stmt->closeCursor();

if (!$valeurs) {
    header('Location: admin.php');
    exit;
}

$erreurs = [];
$anneeMax = (int) date('Y') + 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Le jeton doit correspondre à la session avant de traiter la modification.
    if (!verifierCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Requête invalide (jeton de sécurité manquant ou expiré).');
    }

    $validation = validerVehicule($_POST);
    $erreurs = $validation['erreurs'];

    if (empty($erreurs)) {
        // La mise à jour reprend les champs validés du formulaire et conserve la description en base.
        $donnees = array_intersect_key($validation['donnees'], $valeurs);
        $donnees['id'] = $id;
        $stmt = $pdo->prepare('
            UPDATE vehicules
            SET nom_vehicule = :nom_vehicule, marque = :marque, annee_vehicule = :annee_vehicule,
                carburant = :carburant, kilometrage = :kilometrage, prix = :prix, statut = :statut
            WHERE id = :id
        ');
        $stmt->execute($donnees);
        header('Location: admin.php?success=modif');
        exit;
    }

    // En cas d’erreur, on réaffiche la saisie pour permettre sa correction.
    foreach (array_keys($valeurs) as $champ) {
        $valeurs[$champ] = champTexte($_POST, $champ);
    }
}

$csrfToken = genererCsrf();
require_once 'includes/header.php';
?>

<section class="form-section">
    <h1>Modifier un véhicule</h1>

    <?php if (!empty($erreurs)) : ?>
        <div class="alert error">
            <ul>
                <?php foreach ($erreurs as $err) : ?>
                    <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="" method="POST" class="form-vehicule">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

        <div class="form-group">
            <label for="nom_vehicule">Nom / Modèle du véhicule</label>
            <input
                type="text"
                id="nom_vehicule"
                name="nom_vehicule"
                value="<?= htmlspecialchars($valeurs['nom_vehicule'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="marque">Marque</label>
                <input
                    type="text"
                    id="marque"
                    name="marque"
                    value="<?= htmlspecialchars($valeurs['marque'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="annee_vehicule">Année</label>
                <input
                    type="number"
                    id="annee_vehicule"
                    name="annee_vehicule"
                    min="1901"
                    max="<?= $anneeMax ?>"
                    value="<?= htmlspecialchars($valeurs['annee_vehicule'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="carburant">Carburant</label>
                <select id="carburant" name="carburant" required>
                    <option value="Essence" <?= $valeurs['carburant'] === 'Essence' ? 'selected' : '' ?>>Essence</option>
                    <option value="Diesel" <?= $valeurs['carburant'] === 'Diesel' ? 'selected' : '' ?>>Diesel</option>
                    <option value="Hybride" <?= $valeurs['carburant'] === 'Hybride' ? 'selected' : '' ?>>Hybride</option>
                    <option value="Electrique" <?= $valeurs['carburant'] === 'Electrique' ? 'selected' : '' ?>>Électrique</option>
                </select>
            </div>

            <div class="form-group">
                <label for="kilometrage">Kilométrage (km)</label>
                <input type="number" id="kilometrage" name="kilometrage" min="0" step="1" value="<?= htmlspecialchars($valeurs['kilometrage'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="prix">Prix (€)</label>
                <input type="number" id="prix" name="prix" min="0" step="0.01" value="<?= htmlspecialchars($valeurs['prix'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="form-group">
                <label for="statut">Statut</label>
                <select id="statut" name="statut" required>
                    <option value="Disponible" <?= $valeurs['statut'] === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                    <option value="Réservé" <?= $valeurs['statut'] === 'Réservé' ? 'selected' : '' ?>>Réservé</option>
                    <option value="Vendu" <?= $valeurs['statut'] === 'Vendu' ? 'selected' : '' ?>>Vendu</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn-submit">Enregistrer les modifications</button>
    </form>
</section>

<?php require_once 'includes/footer.php'; ?>
