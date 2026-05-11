<?php
require_once '../includes/fonctionsBD.inc.php';


// Vérifier que le formulaire a été soumis
if (!isset($_POST['btnAjout'])) {
    header('Location: formAjoutAdmin.php');
    exit;
}
    
// --- Validation basique ---
if (empty($_POST['pseudo']) || empty($_POST['pren']) || empty($_POST['nom']) || empty($_POST['mdp']) || empty($_POST['cmdp'])) {
    header('Location: formAjoutAdmin.php?erreur=' . urlencode('Tous les champs sont obligatoires.'));
    exit;
}
if ($_POST['mdp'] !== $_POST['cmdp']) {
    header('Location: formAjoutAdmin.php?erreur=' . urlencode('Les mots de passe ne correspondent pas.'));
    exit;
}
    
    try {
    $req = getPdo()->prepare(
        'INSERT INTO admin (pseudo, pass, nom, prenom)
         VALUES (:pseudo, :mdp, :nom, :pren)'
    );
    //  strtoupper(trim(...)) pour supprimer les espaces du nom et le mettre en majuscules
    // ucfirst(strtolower(trim(...))) pour supprimer les espaces du prénom et mettre la première lettre en majuscule et le reste en minuscules
    $req->execute([
        'pseudo'  => $_POST['pseudo'],
        'mdp'  => password_hash($_POST['mdp'],PASSWORD_DEFAULT),
        'nom'  => strtoupper(trim($_POST['nom'])),
        'pren' => ucfirst(strtolower(trim($_POST['pren']))),
    ]);
    header('Location: formAjoutAdmin.php?message=' . urlencode("L'Admin a été ajouté."));
    exit;
} catch (PDOException $e) {
    header('Location: formAjoutAdmin.php?erreur=' . urlencode("L'ajout a échoué."));
    exit;
}

?>
