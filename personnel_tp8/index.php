<?php
require_once 'includes/header.inc.php';
require_once 'includes/fonctionsBD.inc.php';
require_once 'includes/fonctions.inc.php';

$employes = empty($_GET['tri']) ? getEmployes() : getEmployes(true);
?>
<section>
    <article>
        <h1 class="titre">Tableau des employés</h1>
        <?php if (empty($employes)) : ?>
            <div class="alert alert-info text-center">
                Aucun employé enregistré.
                <a href="admin/formAjoutEmploye.php" class="alert-link">Ajouter un employé</a>
            </div>
        <?php else : ?>
            <?php afficherEmployes($employes); ?>
            <?php
            $count = count($employes);
            $label = $count > 1 ? 'employés' : 'employé';
            echo "<p class='employee-count'>Total : <strong>$count</strong> $label</p>";
            ?>
        <?php endif; ?>
    </article>
</section>
<?php include_once 'includes/footer.inc.php'; ?>
</body>
</html>
