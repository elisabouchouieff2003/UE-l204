<?php
require_once 'config/securite.php';
// Le tableau de bord est réservé aux administrateurs, même en accès direct.
exigerAdmin();

require_once 'config/database.php';

// Les formulaires de suppression envoient ce jeton en POST avec l’identifiant du véhicule.
$csrfToken = genererCsrf();

// Les derniers véhicules ajoutés apparaissent en tête du tableau.
$stmt = $pdo->prepare('
    SELECT id, nom_vehicule, marque, annee_vehicule, carburant, kilometrage, prix, statut
    FROM vehicules
    ORDER BY id DESC
');
$stmt->execute();
$vehicules = $stmt->fetchAll(PDO::FETCH_ASSOC);
$stmt->closeCursor();

// Seules les confirmations prévues ici peuvent être affichées après une action.
$messagesSucces = [
    'ajout'       => 'Le véhicule a bien été ajouté.',
    'modif'       => 'Le véhicule a bien été modifié.',
    'suppression' => 'Le véhicule a bien été supprimé.',
];
$msgSucces = $messagesSucces[$_GET['success'] ?? ''] ?? '';

include 'includes/header.php';
?>

<section class="admin-container">
    <div class="admin-header">
        <h1>Administration du parc automobile (<?= count($vehicules) ?> véhicules)</h1>
    </div>

    <?php if ($msgSucces !== '') : ?>
        <p class="alert success"><?= htmlspecialchars($msgSucces, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if (empty($vehicules)) : ?>
        <p>Aucun véhicule enregistré dans la base de données.</p>
    <?php else : ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Véhicule</th>
                        <th>Marque</th>
                        <th>Année</th>
                        <th>Carburant</th>
                        <th>Kilométrage</th>
                        <th>Prix</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vehicules as $vehicule) : ?>
                        <tr>
                            <td><?= (int) $vehicule['id'] ?></td>
                            <td><?= htmlspecialchars($vehicule['nom_vehicule'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($vehicule['marque'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $vehicule['annee_vehicule'] ?></td>
                            <td><?= htmlspecialchars($vehicule['carburant'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= number_format((int) $vehicule['kilometrage'], 0, ',', ' ') ?> km</td>
                            <td><?= number_format((float) $vehicule['prix'], 2, ',', ' ') ?> €</td>
                            <td><?= htmlspecialchars($vehicule['statut'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="actions-cell">
                                <a href="modifier_vehicule.php?id=<?= (int) $vehicule['id'] ?>" class="btn btn-edit">Modifier</a>

                                <form method="post" action="supprimer_vehicule.php" style="display:inline;"
                                      onsubmit="return confirm('Voulez-vous vraiment supprimer ce véhicule ?');">
                                    <input type="hidden" name="id" value="<?= (int) $vehicule['id'] ?>">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="btn btn-delete">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php
include 'includes/footer.php';
?>
