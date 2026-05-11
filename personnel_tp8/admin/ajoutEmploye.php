<?php
// Traitement de l'ajout d'un employé.
// Ce script ne fait que traiter le POST puis redirige (pattern PRG).
// Il n'affiche rien lui-même.

require_once '../includes/fonctionsBD.inc.php';

// --- Le formulaire a-t-il bien été soumis ? ---
if (!isset($_POST['btnAjout'])) {
    header('Location: formAjoutEmploye.php');
    exit;
}

// --- Validation basique ---
if (empty($_POST['nom']) || empty($_POST['pren']) || empty($_POST['serv'])) {
    header('Location: formAjoutEmploye.php?erreur=' . urlencode('Tous les champs sont obligatoires.'));
    exit;
}

// --- Insertion ---
try {
    $cadre = isset($_POST['cadre']) ? 'o' : 'n';
    $req = getPdo()->prepare(
        'INSERT INTO employe (nomEmpl, prenomEmpl, codeCadre, servEmpl)
         VALUES (:nom, :pre, :cad, :serv)'
    );
    //  strtoupper(trim(...)) pour supprimer les espaces du nom et le mettre en majuscules
    // ucfirst(strtolower(trim(...))) pour supprimer les espaces du prénom et mettre la première lettre en majuscule et le reste en minuscules
    $req->execute([
        'nom'  => strtoupper(trim($_POST['nom'])),
        'pre'  => ucfirst(strtolower(trim($_POST['pren']))),
        'cad'  => $cadre,
        'serv' => $_POST['serv'],
    ]);
    header('Location: formAjoutEmploye.php?message=' . urlencode("L'employé a été ajouté."));
    exit;
} catch (PDOException $e) {
    header('Location: formAjoutEmploye.php?erreur=' . urlencode("L'ajout a échoué."));
    exit;
}
?>