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
    <h1 class="titre">Liste des employés</h1>
    <?php
    $employes = empty($_GET['tri']) ? getEmployes() : getEmployes(true);
    if (empty($employes)) :
        ?>
        <div class="alert alert-info text-center">
            Aucun employé enregistré.
        </div>
    <?php
    else :
        afficherEmployes($employes);
        $count = count($employes);
        $label = $count > 1 ? 'employés' : 'employé';
        echo "<p class='employee-count'>Total : <strong>$count</strong> $label</p>";
    endif;
    ?>
</article>
<article>
    <h1 class="titre">Ajout d'un employé</h1>
    <form action="ajoutEmploye.php" method="post" id="formAjoutEmploye" class="mt-3">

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

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="cadre" id="cadre" checked>
            <label class="form-check-label" for="cadre">Cadre</label>
        </div>

        <div class="mb-3">
            <label class="form-label">Service :</label>
            <?php
            $services = getServices();
            if (empty($services)) : ?>
                <div class="alert alert-info text-center" role="alert">
				Aucun service enregistré.  <a href="formAjoutService.php" class="alert-link">Ajouter un service</a>
			  </div>
            <?php else : ?>
                <select name="serv" class="form-select" id="serv">
                    <?php foreach ($services as $s) : ?>
                        <option value="<?= htmlspecialchars($s['codeServ']) ?>" 
                            <?= isset($_GET['serv']) && $_GET['serv'] == $s['codeServ'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['desiServ']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>
        </div>

        <div class="my-5 text-center">
            <button type="submit" class="btn btn-primary" name="btnAjout">Ajouter l'employé</button>
        </div>
    </form>
</article>
</section>
<?php include_once '../includes/footer.inc.php'; ?>
</body>
</html>
