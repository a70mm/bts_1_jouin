<?php
/**
 * fonctions.inc.php
 * Fonctions d'affichage HTML (indépendantes de la BD).
 */

/**
 * Affiche un tableau HTML Bootstrap des employés.
 * Le lien sur "Nom" trie par ordre alphabétique (paramètre GET tri=true).
 *
 * @param array $employes  Tableau associatif retourné par getEmployes() ou getEmployesServ()
 */
function afficherEmployes(array $employes) {
    ?>
    <div class="table-responsive my-3">
        <table class="table table-bordered border-primary">
            <thead class="table-light">
                <tr>
                    <th class="px-3">Matricule</th>
                    <th class="px-3">
                        <a id="tri" href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>?tri=true">Nom</a>
                    </th>
                    <th class="px-3">Prénom</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($employes as $emp) : ?>
                <tr>
                    <td><?= htmlspecialchars($emp['matricule']) ?></td>
                    <td><?= htmlspecialchars($emp['nomEmpl']) ?></td>
                    <td><?= htmlspecialchars($emp['prenomEmpl']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
  }
    /**
     * Filtre et affiche un message d'erreur.
     *
     * @param string $erreur  Erreur à afficher
     */
    function afficherErreur(string $erreur) {
        ?>
        <div class="alert alert-danger my-3" role="alert">
            <?= htmlspecialchars($erreur) ?>
        </div>
        <?php
    }
     /**
     * Filtre et affiche un message.
     *
     * @param string $message  Message à afficher
     */
    function afficherMessage(string $message) {
        ?>
        <div class="alert alert-success my-3" role="alert">
            <?= htmlspecialchars($message) ?>
        </div>
        <?php
    }
