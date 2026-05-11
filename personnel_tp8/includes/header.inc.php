<?php
session_start();
// Calcul du chemin relatif vers la racine du site
// afin que header.inc.php fonctionne depuis n'importe quel sous-dossier.
$depth = substr_count(
    str_replace($_SERVER['DOCUMENT_ROOT'], '', $_SERVER['SCRIPT_FILENAME']),
    '/'
)-3; 
$root = str_repeat('../', $depth);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
          integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65"
          crossorigin="anonymous">
    <link rel="stylesheet" href="<?= $root ?>style.css">
    <title>Gestion des employés</title>
</head>
<body>
<header>
    <img src="<?= $root ?>images/bg.gif" id="logo" alt="Logo">
    <div>
        <h1 class="titre">Gestion des employés</h1>
        <nav class="navbar navbar-expand-sm bg-transparent justify-content-center">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $root ?>index.php">Liste des employés</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $root ?>formChoixService.php">Employés par service</a>
                </li>
                <?php if (isset($_SESSION['admin'])) { ?>   
                <li class="nav-item">
                    <a class="nav-link" href="<?= $root ?>admin/formAjoutService.php">Ajout service</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $root ?>admin/formAjoutEmploye.php">Ajout employé</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $root ?>admin/formAjoutAdmin.php">Ajout administrateur</a>
                </li>
                <?php } ?>
                <?php if (!isset($_SESSION['admin'])) { ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $root ?>admin/formConnAdmin.php">Connexion administrateur</a>
                </li>
                <?php }else{ ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $root ?>admin/formDeconnexionAdmin.php">Déconnexion administrateur</a>
                </li>
                <?php } ?>
            </ul>
        </nav>
    </div>
</header>
