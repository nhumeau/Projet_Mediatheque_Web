<?php

namespace models;

use models\base\SQL;
use utils\EmailUtils;

class EmprunterModel extends SQL
{
    public function __construct()
    {
        parent::__construct('emprunter', 'idemprunter');
    }

    /**
     * Déclare un emprunt dans la base de données.
     * @param $idRessource identifiant de la ressource empruntée (idressource)
     * @param $idExemplaire identifiant de l'exemplaire emprunté (idexemplaire)
     * @param $idemprunteur identifiant de l'emprunteur (lecteur)
     * @return bool true si l'emprunt a été déclaré, false sinon.
     */
    public function declarerEmprunt($idRessource, $idExemplaire, $idemprunteur): bool
    {
        try {
            $sql = 'SELECT titre FROM ressource WHERE idressource = ?';
            $stmt = parent::getPdo()->prepare($sql);
            $stmt->execute([$idRessource]);
            $oeuvre = $stmt->fetch();
            $sql = 'INSERT INTO emprunter (idressource, idexemplaire, idemprunteur, datedebutemprunt, dureeemprunt, dateretour) VALUES (?, ?, ?, CURDATE(), 30, DATE_ADD(DATE_ADD(DATE_ADD(DATE_ADD(CURDATE(), INTERVAL 1 MONTH), INTERVAL 23 HOUR), INTERVAL 59 MINUTE), INTERVAL 59 SECOND))';
            $stmt = parent::getPdo()->prepare($sql);
            $date = date("d-m-Y H:i:s");
            $final = date("d/m/Y", strtotime("+1 month", strtotime($date)));
            EmailUtils::sendEmail($_SESSION['LOGIN']->emailemprunteur, "Confirmation de votre emprunt a la Mediatheque MediaTout", "newLoan", array("nomEmprunteur" => $_SESSION['LOGIN']->prenomemprunteur, "oeuvre" => $oeuvre['titre'], "dateEmprunt" => $date, "dateRetour" => $final));
            return $stmt->execute([$idRessource, $idExemplaire, $idemprunteur]);
        } catch (\PDOException $e) {
            return false;
        }
    }

    /**
     * Récupère les emprunts d'un emprunteur en fonction de son id (idemprunteur)
     * @param $idemprunteur
     * @return bool
     */
    public function getEmprunts($idemprunteur): bool|array
    {
        try {
            $sql = 'SELECT * FROM emprunter LEFT JOIN ressource ON emprunter.idressource = ressource.idressource LEFT JOIN categorie ON categorie.idcategorie = ressource.idcategorie WHERE idemprunteur = ? AND dateretour >= NOW() AND renduemprunt = 0';
            $stmt = parent::getPdo()->prepare($sql);
            $stmt->execute([$idemprunteur]);
            return $stmt->fetchAll(\PDO::FETCH_OBJ);
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function getRetards($idemprunteur): bool|array
    {
        try {
            $sql = 'SELECT * FROM emprunter LEFT JOIN ressource ON emprunter.idressource = ressource.idressource LEFT JOIN categorie ON categorie.idcategorie = ressource.idcategorie WHERE idemprunteur = ? AND dateretour < NOW() AND renduemprunt = 0';
            $stmt = parent::getPdo()->prepare($sql);
            $stmt->execute([$idemprunteur]);
            return $stmt->fetchAll(\PDO::FETCH_OBJ);
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function getEmpruntsHistory($idemprunteur): bool|array
    {
        try {
            $sql = 'SELECT * FROM emprunter LEFT JOIN ressource ON emprunter.idressource = ressource.idressource LEFT JOIN categorie ON categorie.idcategorie = ressource.idcategorie WHERE idemprunteur = ?';
            $stmt = parent::getPdo()->prepare($sql);
            $stmt->execute([$idemprunteur]);
            return $stmt->fetchAll(\PDO::FETCH_OBJ);
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function ifEmprunt($idemprunteur, $idressource): bool
    {
        try {
            $sql = 'SELECT idressource, idemprunteur FROM emprunter WHERE idemprunteur = ? AND idressource = ?';
            $stmt = parent::getPdo()->prepare($sql);
            $stmt->execute([$idemprunteur, $idressource]);

            if (count($stmt->fetchAll(\PDO::FETCH_ASSOC)) > 0) {
                return true;
            } else {
                return false;
            }
        } catch (\PDOException $e) {
            return false;
        }
    }

    /**
     * Retourne les 5 ressources les plus empruntées.
     * @return array|false
     */
    public function getTopEmprunts(): array
    {
        try {
            $sql = 'SELECT COUNT(emprunter.idressource) AS nbEmprunt, titre, emprunter.idressource FROM emprunter LEFT JOIN ressource ON emprunter.idressource = ressource.idressource GROUP BY emprunter.idressource ORDER BY nbEmprunt DESC LIMIT 5';
            $stmt = parent::getPdo()->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_OBJ);
        } catch (\PDOException $e) {
            echo $e->getMessage();
            return [];
        }
    }
}