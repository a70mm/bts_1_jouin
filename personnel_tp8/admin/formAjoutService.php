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

    $services = getServices();
    if (empty($services)) :
    ?>
        <div class="alert alert-info text-center">Aucun service enregistré.</div>
    <?php else : ?>
        <h1 class="titre">Liste des services</h1>
        <table class="table table-bordered border-primary my-4">
            <thead class="table-light">
                <tr><th class="px-3">Code</th><th class="px-3">Désignation</th></tr>
            </thead>
            <tbody>
                <?php foreach ($services as $s) : ?>
                    <tr>
                        <td class="px-3"><?= htmlspecialchars($s['codeServ']) ?></td>
                        <td class="px-3"><?= htmlspecialchars($s['desiServ']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</article>
<article>
    <h1 class="titre">Ajout d'un service</h1>
    <form action="ajoutService.php" method="post">
        <div class="m-2 text-center">
            <label class="form-label">Désignation :</label>
        </div>
        <div class="m-2 text-center">
            <input class="form-control" type="text" name="desiS"
                   pattern="[A-Za-zÀ-ÖØ-öø-ÿ ]+"
                   title="Lettres uniquement (accents acceptés)"
                   required>
        </div>
        <div class="m-5 mb-3 text-center">
            <button type="submit" class="btn btn-primary" name="btnAjout">Ajouter le service</button>
        </div>
    </form>
</article>
</section>
<?php include_once '../includes/footer.inc.php'; ?>
</body>
</html>
