<?php
session_start();
require_once '../includes/fonctionsBD.inc.php';


// Vérifier que le formulaire a été soumis
if (!isset($_POST['btnConnexion'])) {
    header('Location: formConnAdmin.php');
    exit;
}

if (empty($_POST['connPseudo']) || empty($_POST['connMdp'])) {
    header('Location: formConnAdmin.php?erreur=' . urlencode('Tous les champs sont obligatoires.'));
    exit;
}
if (empty(getPassConnAdmin($_POST['connPseudo']))) {
    header('Location: formConnAdmin.php?erreur=' . urlencode('Pseudo ou mot de passe vide.'));
    exit;
}
if (password_verify($_POST['connMdp'], getPassConnAdmin($_POST['connPseudo'])) == false){
    header('Location: formConnAdmin.php?erreur=' . urlencode('Pseudo ou mot de passe incorrect.'));
    exit;
} else {
    $_SESSION['admin'] = getPseudoConnAdmin($_POST['connPseudo']);
    header('Location: ../index.php?message=' . urlencode('Bienvenue ' . getPseudoConnAdmin($_POST['connPseudo']) . ' vous êtes connecté !'));
}
?>

