<?php
require_once 'config/securite.php';
// Seul un administrateur peut ajouter un véhicule au parc.
exigerAdmin();

require_once 'config/database.php';

$csrfToken = genererCsrf();
$erreurs   = [];
$anneeMax  = (int) date('Y') + 1;

$valeurs = [
    'nom_vehicule'   => '',
    'marque'         => '',
    'annee_vehicule' => '',
    'carburant'      => '',
    'kilometrage'    => '',
    'prix'           => '',
    'statut'         => 'Disponible',
    'description'    => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Le jeton doit correspondre à la session avant de traiter la saisie.
    if (!verifierCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Requête invalide (jeton de sécurité manquant ou expiré).');
    }

    // On garde les champs saisis pour que la personne puisse corriger uniquement ses erreurs.
    foreach ($valeurs as $champ => $defaut) {
        $valeurs[$champ] = isset($_POST[$champ]) ? champTexte($_POST, $champ) : $defaut;
    }

    $validation = validerVehicule($_POST);
    $erreurs    = $validation['erreurs'];
    $donnees    = $validation['donnees'];

    // La requête préparée reçoit les valeurs validées côté serveur.
    if (empty($erreurs)) {
        $sql = "INSERT INTO vehicules (nom_vehicule, marque, annee_vehicule, carburant, kilometrage, prix, statut, description)
                VALUES (:nom_vehicule, :marque, :annee_vehicule, :carburant, :kilometrage, :prix, :statut, :description)";
        $stmt = $pdo->prepare($sql);

        $succes = $stmt->execute([
            ':nom_vehicule'   => $donnees['nom_vehicule'],
            ':marque'         => $donnees['marque'],
            ':annee_vehicule' => $donnees['annee_vehicule'],
            ':carburant'      => $donnees['carburant'],
            ':kilometrage'    => $donnees['kilometrage'],
            ':prix'           => $donnees['prix'],
            ':statut'         => $donnees['statut'],
            ':description'    => $donnees['description'],
        ]);
        $stmt->closeCursor();

        if ($succes) {
            header('Location: admin.php?success=ajout');
            exit;
        } else {
            $erreurs[] = "Erreur lors de l'enregistrement en base de données.";
        }
    }
}

require_once 'includes/header.php';
?>

<section class="form-section">
    <h1>Ajouter un nouveau véhicule</h1>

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
            <label for="nom_vehicule">Nom / Modèle du véhicule *</label>
            <input type="text" id="nom_vehicule" name="nom_vehicule"
                   value="<?= htmlspecialchars($valeurs['nom_vehicule'], ENT_QUOTES, 'UTF-8') ?>"
                   placeholder="Ex: Peugeot 208 GT" required>
        </div>

        <div class="form-group">
            <label for="marque">Marque *</label>
            <input type="text" id="marque" name="marque"
                   value="<?= htmlspecialchars($valeurs['marque'], ENT_QUOTES, 'UTF-8') ?>"
                   placeholder="Ex: Peugeot" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="annee_vehicule">Année *</label>
                <input type="number" id="annee_vehicule" name="annee_vehicule"
                       min="1901" max="<?= $anneeMax ?>"
                       value="<?= htmlspecialchars($valeurs['annee_vehicule'], ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="2023" required>
            </div>

            <div class="form-group">
                <label for="kilometrage">Kilométrage (km) *</label>
                <input type="number" id="kilometrage" name="kilometrage"
                       min="0" step="1"
                       value="<?= htmlspecialchars($valeurs['kilometrage'], ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="25000" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="prix">Prix (€) *</label>
                <input type="number" id="prix" name="prix"
                       step="0.01" min="0"
                       value="<?= htmlspecialchars($valeurs['prix'], ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="18500.00" required>
            </div>

            <div class="form-group">
                <label for="carburant">Carburant *</label>
                <select id="carburant" name="carburant" required>
                    <option value="">-- Sélectionner --</option>
                    <option value="Essence" <?= $valeurs['carburant'] === 'Essence' ? 'selected' : '' ?>>Essence</option>
                    <option value="Diesel" <?= $valeurs['carburant'] === 'Diesel' ? 'selected' : '' ?>>Diesel</option>
                    <option value="Hybride" <?= $valeurs['carburant'] === 'Hybride' ? 'selected' : '' ?>>Hybride</option>
                    <option value="Electrique" <?= $valeurs['carburant'] === 'Electrique' ? 'selected' : '' ?>>Électrique</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="statut">Statut *</label>
            <select id="statut" name="statut" required>
                <option value="Disponible" <?= $valeurs['statut'] === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                <option value="Réservé" <?= $valeurs['statut'] === 'Réservé' ? 'selected' : '' ?>>Réservé</option>
                <option value="Vendu" <?= $valeurs['statut'] === 'Vendu' ? 'selected' : '' ?>>Vendu</option>
            </select>
        </div>

        <div class="form-group">
            <label for="description">Description (optionnel)</label>
            <textarea id="description" name="description" rows="4"
                      placeholder="Options, état général, entretien..."><?= htmlspecialchars($valeurs['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <button type="submit" class="btn-submit">Enregistrer le véhicule</button>
    </form>
</section>

<?php require_once 'includes/footer.php'; ?>
