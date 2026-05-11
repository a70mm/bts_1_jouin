<?php
// Traitement de l'ajout d'un service (pattern PRG — pas de HTML ici).
require_once '../includes/fonctionsBD.inc.php';

if (!isset($_POST['btnAjout'])) {
    header('Location: formAjoutService.php');
    exit;
}

if (empty($_POST['desiS'])) {
    header('Location: formAjoutService.php?message=' . urlencode('Le champ désignation est obligatoire.'));
    exit;
}

// --- Vérification doublon ---
try {
    $req = getPdo()->prepare('SELECT codeServ FROM service WHERE desiServ LIKE :des');
    $req->execute(['des' => $_POST['desiS']]);
    if ($req->fetch()) {
        header('Location: formAjoutService.php?message=' . urlencode('Ce service existe déjà.'));
        exit;
    }

    // --- Insertion ---
    $ins = getPdo()->prepare('INSERT INTO service (desiServ) VALUES (:des)');
    $ins->execute(['des' => ucfirst(strtolower(trim($_POST['desiS'])))]);
    header('Location: formAjoutService.php?message=' . urlencode("Le service a été ajouté."));
    exit;
} catch (PDOException $e) {
    header('Location: formAjoutService.php?message=' . urlencode("L'ajout a échoué."));
    exit;
}
