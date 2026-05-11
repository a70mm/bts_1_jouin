<?php
/**
 * fonctionsBD.inc.php
 * Connexion PDO et fonctions de requêtes sur la BD personnel.
 */

/**
 * Retourne un objet PDO connecté à la base de données.
 * Les paramètres de connexion sont lus depuis config/.env
 *
 * @return PDO
 */
function getPdo() {
    // __DIR__ désigne le dossier de CE fichier (includes/)
    // donc le chemin vers .env est toujours correct, quel que soit
    // le script qui a appelé fonctionsBD.inc.php
    require_once __DIR__ . '/../config/.env';

    try {
        $conbd = new PDO(
            "mysql:host=" . SERVER . ";dbname=" . BASE . ";charset=utf8",
            USER,
            PASSWD,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
        return $conbd;
    } catch (PDOException $e) {
        // EN DÉVELOPPEMENT uniquement — retirer le getMessage() en production
        die('<div class="alert alert-danger m-3">
                <strong>Erreur de connexion à la base de données.</strong><br>
                Vérifiez vos paramètres dans config/.env<br>
                <small class="text-muted">' . htmlspecialchars($e->getMessage()) . '</small>
             </div>');
    }
}

/**
 * Retourne tous les employés, triés par nom si $tri=true.
 *
 * @param bool $tri
 * @return array
 */
function getEmployes($tri = false) {
    try {
        $sql = "SELECT matricule, nomEmpl, prenomEmpl FROM employe";
        if ($tri) $sql .= " ORDER BY nomEmpl";
        return getPdo()->query($sql)->fetchAll();
    } catch (PDOException $e) {
        die('<div class="alert alert-danger m-3"><strong>Erreur SQL</strong><br>'
            . htmlspecialchars($e->getMessage()) . '</div>');
    }
}

/**
 * Retourne les employés d'un service donné.
 *
 * @param int $codeServ
 * @return array
 */
function getEmployesServ($codeServ) {
    try {
        $req = getPdo()->prepare(
            "SELECT matricule, nomEmpl, prenomEmpl FROM employe WHERE servEmpl = :serv"
        );
        $req->execute(['serv' => $codeServ]);
        return $req->fetchAll();
    } catch (PDOException $e) {
        die('<div class="alert alert-danger m-3"><strong>Erreur SQL</strong><br>'
            . htmlspecialchars($e->getMessage()) . '</div>');
    }
}

/**
 * Retourne tous les services.
 *
 * @return array
 */
function getServices() {
    try {
        return getPdo()->query(
            "SELECT codeServ, desiServ FROM service ORDER BY codeServ"
        )->fetchAll();
    } catch (PDOException $e) {
        die('<div class="alert alert-danger m-3"><strong>Erreur SQL</strong><br>'
            . htmlspecialchars($e->getMessage()) . '</div>');
    }
}

/**
 * Retourne la désignation d'un service à partir de son code.
 *
 * @param int $codeServ
 * @return string|null
 */
function getDesiServ($codeServ) {
    try {
        $req = getPdo()->prepare(
            "SELECT desiServ FROM service WHERE codeServ = :serv"
        );
        $req->execute(['serv' => $codeServ]);
        $res = $req->fetch();
        return $res ? $res['desiServ'] : null;
    } catch (PDOException $e) {
        die('<div class="alert alert-danger m-3"><strong>Erreur SQL</strong><br>'
            . htmlspecialchars($e->getMessage()) . '</div>');
    }
}
function getPassConnAdmin($connPseudo) {
    try {
        $req = getPdo()->prepare(
            "SELECT pass FROM admin WHERE pseudo = :pseudo"
        );
        $req->execute(['pseudo' => $connPseudo]);
        $res = $req->fetch();
        return $res ? $res['pass'] : null;
    } catch (PDOException $e) {
        die('<div class="alert alert-danger m-3"><strong>Erreur SQL</strong><br>'
            . htmlspecialchars($e->getMessage()) . '</div>');
    }
}
function getPseudoConnAdmin($connPseudo) {
    try {
        $req = getPdo()->prepare(
            "SELECT pseudo FROM admin WHERE pseudo = :pseudo"
        );
        $req->execute(['pseudo' => $connPseudo]);
        $res = $req->fetch();
        return $res ? $res['pseudo'] : null;
    } catch (PDOException $e) {
        die('<div class="alert alert-danger m-3"><strong>Erreur SQL</strong><br>'
            . htmlspecialchars($e->getMessage()) . '</div>');
    }
}
