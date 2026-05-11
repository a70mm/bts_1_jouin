<?php
require_once 'includes/header.inc.php';
require_once 'includes/fonctionsBD.inc.php';

$services = getServices();
?>
<div id="container" class="row justify-content-center">
    <div id="contenu" class="col-12 col-xl-6">
        <h1 class="titre">Choix d'un service</h1>
        <?php if (empty($services)) : ?>
            <div class="alert alert-info text-center">
                Aucun service enregistré.
                    <a href="admin/formAjoutService.php" class="alert-link">Ajouter un service</a>
            </div>
        <?php else : ?>
            <form class="m-5 text-center" action="employesService.php" method="post">
                <div class="m-2 text-center">
                    <select name="serv" class="form-select mx-auto w-25">
                        <?php foreach ($services as $service) : ?>
                            <option value="<?= htmlspecialchars($service['codeServ']) ?>">
                                <?= htmlspecialchars($service['desiServ']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="m-5 mb-3">
                    <button type="submit" class="btn btn-primary">Afficher les employés</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php include_once 'includes/footer.inc.php'; ?>
</body>
</html>
