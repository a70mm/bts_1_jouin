<?php
require_once '../includes/header.inc.php';
require_once '../includes/fonctionsBD.inc.php';
require_once '../includes/fonctions.inc.php';
?>
<section>
<article>
        <?php
    // Affichage du message de retour (succès ou erreur transmis via GET après redirect)
    if (isset($_GET['message'])) {
        afficherMessage($_GET['message']);
    } else if (isset($_GET['erreur'])) {
        afficherErreur($_GET['erreur']);
    }
    ?>
    <h1 class="titre">Connexion Administrateur</h1>
    <form action="connexionAdmin.php" method="post" id="formConnexionAdmin" class="mt-3">

        <div class="mb-3">
            <label class="form-label">Pseudo :</label>
            <input class="form-control" type="text" name="connPseudo" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mot de passe :</label>
            <input class="form-control" type="password" name="connMdp" pattern=".{8,}" title="Au moins 8 caractères" required>
        </div>

        <div class="my-5 text-center">
            <button type="submit" class="btn btn-primary" name="btnConnexion">Se connecter</button>
        </div>

    </form>
</article>
</section>
<?php include_once '../includes/footer.inc.php'; ?>
</body>
</html>
    