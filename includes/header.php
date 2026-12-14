<?php
require_once __DIR__ . '/../config/securite.php';

// Le menu affiche les liens de gestion uniquement aux administrateurs connectés.
$estConnecte = isset($_SESSION['id']);
$estAdmin    = $estConnecte && (($_SESSION['role'] ?? '') === 'administrateur');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalogue Véhicules</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <header class="main-header">
        <div class="container header-content">
            <a href="index.php" class="logo">Auto<span>Parc</span></a>

            <button type="button" class="burger" id="burger" aria-label="Ouvrir le menu">
                <i class="bi bi-list"></i>
            </button>

            <nav class="main-nav" id="menu">
                <ul>
                    <li><a href="index.php"><i class="bi bi-grid"></i> Catalogue</a></li>

                    <?php if ($estAdmin) : ?>
                        <li><a href="ajouter_vehicule.php" class="btn-nav"><i class="bi bi-plus-circle"></i> Ajouter un véhicule</a></li>
                        <li><a href="admin.php"><i class="bi bi-gear"></i> Administration</a></li>
                    <?php endif; ?>

                    <?php if ($estConnecte) : ?>
                        <li>
                            <a href="logout.php">
                                <i class="bi bi-box-arrow-right"></i>
                                Déconnexion (<?= htmlspecialchars($_SESSION['identifiant'] ?? '', ENT_QUOTES, 'UTF-8') ?>)
                            </a>
                        </li>
                    <?php else : ?>
                        <li><a href="login.php" class="btn-nav"><i class="bi bi-box-arrow-in-right"></i> Connexion</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <script>
        var burger = document.getElementById('burger');
        var menu = document.getElementById('menu');
        var icone = burger.querySelector('i');

        // Sur mobile, le bouton ouvre ou ferme le menu et adapte son icône.
        burger.addEventListener('click', function () {
            menu.classList.toggle('ouvert');
            if (menu.classList.contains('ouvert')) {
                icone.className = 'bi bi-x-lg';
            } else {
                icone.className = 'bi bi-list';
            }
        });
    </script>

    <main class="container">
