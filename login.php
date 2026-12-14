<?php
require_once 'config/securite.php';
require_once 'config/database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // On retire les espaces autour de l’identifiant, mais on garde le mot de passe tel qu’il a été saisi.
    $identifiant = is_string($_POST['identifiant'] ?? null) ? trim($_POST['identifiant']) : '';
    $mdp_form    = is_string($_POST['mdp_form'] ?? null) ? $_POST['mdp_form'] : '';

    if ($identifiant === '' || $mdp_form === '') {
        $message = "Veuillez remplir tous les champs.";
    } else {
        $sql = "SELECT id, identifiant, motdepasse, role FROM utilisateurs WHERE identifiant = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$identifiant]);
        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);
        $stmt->closeCursor();

        // password_verify vérifie le mot de passe saisi à partir du hachage bcrypt enregistré.
        if ($utilisateur && password_verify($mdp_form, $utilisateur['motdepasse'])) {
            // Changer d’identifiant à la connexion protège contre la fixation de session.
            session_regenerate_id(true);

            $_SESSION['id'] = $utilisateur['id'];
            $_SESSION['identifiant'] = $utilisateur['identifiant'];
            $_SESSION['role'] = $utilisateur['role'];

            if ($utilisateur['role'] === 'administrateur') {
                header('Location: admin.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $message = "Identifiant ou mot de passe incorrect.";
        }
    }
}

include 'includes/header.php';
?>

<section class="form-section">
    <h1>Connexion</h1>

    <?php if (!empty($message)) : ?>
        <div class="alert error"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label for="identifiant">Identifiant</label>
            <input type="text" id="identifiant" name="identifiant" required>
        </div>

        <div class="form-group">
            <label for="mdp_form">Mot de passe</label>
            <input type="password" id="mdp_form" name="mdp_form" required>
        </div>

        <button type="submit" class="btn-submit">Se connecter</button>
    </form>
</section>

<?php
include 'includes/footer.php';
?>
