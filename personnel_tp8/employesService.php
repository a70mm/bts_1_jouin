<?php
require_once 'includes/header.inc.php';
require_once 'includes/fonctionsBD.inc.php';
require_once 'includes/fonctions.inc.php';

if (empty($_POST['serv'])) {
    header('Location: formChoixService.php');
    exit;
}

$employes  = getEmployesServ($_POST['serv']);
$desiServ  = getDesiServ($_POST['serv']);
?>
<section>
    <article>
        <h2 class="titre">Employés du service <?= htmlspecialchars($desiServ) ?></h2>
        <?php if (empty($employes)) : ?>
            <div class="alert alert-info text-center">
                Aucun employé pour ce service.
                    <a href="admin/formAjoutEmploye.php?serv=<?= $_POST['serv'] ?>" class="alert-link">Ajouter un employé</a>
            </div>
        <?php else : ?>
            <?php afficherEmployes($employes); ?>
        <?php endif; ?>
    </article>
</section>
<?php include_once 'includes/footer.inc.php'; ?>
</body>
</html>
