<?php
require_once 'config/securite.php';

// La déconnexion efface la session côté serveur. Le cookie peut rester dans le navigateur.
$_SESSION = [];
session_unset();
session_destroy();

header('Location: login.php');
exit;
