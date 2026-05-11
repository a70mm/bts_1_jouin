<?php
require_once '../includes/header.inc.php';
require_once '../includes/fonctionsBD.inc.php';
require_once '../includes/fonctions.inc.php';
?>
<section>
<article>
    <h1 class="titre">Déconnexion Administrateur</h1>
    <form action="deconnexionAdmin.php" method="post" id="formConnexionAdmin" class="mt-3">
        <div class="my-5 text-center">
            <button type="submit" class="btn btn-primary" name="btnAjout">Se déconnecter</button>
        </div>
</article>
</section>
<?php include_once '../includes/footer.inc.php'; ?>
</body>
</html>