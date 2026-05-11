<?php
require_once '../includes/header.inc.php';
require_once '../includes/fonctionsBD.inc.php';
require_once '../includes/fonctions.inc.php';
?>
<section>
<article>
        <?php
    if (!isset($_SESSION['admin'])) {
        header('Location: formConnAdmin.php?erreur=' . urlencode('Vous devez être connecté pour accéder à cette page.'));
        exit;
    }
    // Affichage du message de retour (succès ou erreur transmis via GET après redirect)
    if (isset($_GET['message'])) {
        afficherMessage($_GET['message']);
    } else if (isset($_GET['erreur'])) {
        afficherErreur($_GET['erreur']);
    }
    ?>
    <h1 class="titre">Ajout Administrateur</h1>
    <form action="ajoutAdmin.php" method="post" id="formAjoutAdmin" class="mt-3">

        <div class="mb-3">
            <label class="form-label">Pseudo :</label>
            <input class="form-control" type="text" name="pseudo" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Nom :</label>
            <input class="form-control" type="text" name="nom" pattern="[^\d]+"
                   title="pas de chiffre accepté" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Prénom :</label>
            <input class="form-control" type="text" name="pren" pattern="[^\d]+"
                   title="pas de chiffre accepté" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mot de passe :</label>
            <input class="form-control" type="password" name="mdp" pattern=".{8,}" title="Au moins 8 caractères" required>
        </div>


        <div class="mb-3">
            <label class="form-label">Confirmer le mot de passe :</label>
            <input class="form-control" type="password" name="cmdp" pattern=".{8,}" title="Au moins 8 caractères" required>
        </div>

        <div class="my-5 text-center">
            <button type="submit" class="btn btn-primary" name="btnAjout">Ajouter l'administrateur</button>
        </div>

    </form>
</article>
</section>
<?php include_once '../includes/footer.inc.php'; ?>
</body>
</html>
