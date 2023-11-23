<?php

namespace models;

use Exception;
use models\base\SQL;
use utils\EmailUtils;
use utils\SessionHelpers;
use utils\TokenHelpers;

class EmprunteurModel extends SQL
{
    public function __construct()
    {
        parent::__construct('emprunteur', 'idemprunteur');
    }

    public function connexion(mixed $email, mixed $password)
    {
        /**
         * Rappel
         *
         * La validation du compte est un int qui prend plusieurs valeurs :
         * 0 : Compte non validé
         * 1 : email validé
         * 2 : Compte validé par un admin
         * 3 : Compte banni
         * 4 : Compte supprimé
         */

        // TODO Il ne faut pas autoriser la connexion si le compte n'est pas validé

        $sql = 'SELECT * FROM emprunteur WHERE emailemprunteur = ?';
        $stmt = parent::getPdo()->prepare($sql);
        $stmt->execute([mb_strtolower($email)]);
        $user = $stmt->fetch(\PDO::FETCH_OBJ);

        if ($user == null) {
            return 1;
        }

        if ($user->validationcompte == 0) {
            return 2;
        }

        if ($user->validationcompte == 3) {
            return 3;
        }

        if ($user->validationcompte == 4) {
            return 4;
        }

        if ($user->validationcompte > 4 || intval($user->validationcompte) < 0) {
            return $user->validationcompte;
        }

        if (password_verify($password, $user->motpasseemprunteur)) {
            SessionHelpers::login($user);
            return 0;
        }

        return 1;
    }

    public function creerEmprenteur(mixed $email, mixed $password, mixed $nom, mixed $prenom, mixed $telephone, mixed $datenaiss): bool
    {
        // Création du hash du mot de passe (pour le stockage en base de données)
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $datenaiss = date('Y-m-d', strtotime($datenaiss));
        $config = include("configs.php");

        try {
            // Création de l'utilisateur en base de données.

            // La validation du compte est un int qui prend plusieurs valeurs :
            // 0 : Compte non validé
            // 1 : email validé
            // 2 : Compte validé par un admin
            // 3 : Compte banni
            // 4 : Compte supprimé

            $UUID = TokenHelpers::guidv4(); // Génération d'un UUID v4, qui sera utilisé pour la validation du compte
            $sql = 'INSERT INTO emprunteur (emailemprunteur, motpasseemprunteur, nomemprunteur, prenomemprunteur, telportable, datenaissance, validationcompte, validationtoken) VALUES (?, ?, ?, ?, ?, ?, 0, ?)';
            $stmt = parent::getPdo()->prepare($sql);
            $result = $stmt->execute([mb_strtolower($email), $password_hash, ucfirst(mb_strtolower(htmlspecialchars(strip_tags($nom)))), ucfirst(mb_strtolower(htmlspecialchars(strip_tags($prenom)))), $telephone, $datenaiss, $UUID]);

            if ($result) {
                // Envoi d'un email de validation du compte
                // On utilise la fonction sendEmail de la classe EmailUtils
                // L'email contient un lien vers la page de validation du compte, avec l'UUID généré précédemment
                EmailUtils::sendEmail(mb_strtolower($email), "Bienvenue " . ucfirst(mb_strtolower(htmlspecialchars(strip_tags($nom)))), "newAccount", array("url" => $config["URL_VALIDATION"] . $UUID));
            }

            return true;
        } catch (\Exception $e) {
            die($e->getMessage());
            return false;
        }
    }

    /**
     * Récupère tous les utilisateurs sans leur mot de passe.
     * @return array
     */
    public function getAllWithoutPassword(): array
    {
        $all = parent::getAll();

        // Ici, on utilise la fonction array_map qui permet d'appliquer une fonction sur tous les éléments d'un tableau
        // L'autre solution est d'utiliser une boucle foreach ou via une requête SQL avec un SELECT qui ne récupère pas le mot de passe
        return array_map(function ($user) {
            // On supprime le mot de passe de l'utilisateur
            unset($user->motpasseemprunteur);

            // On retourne l'utilisateur
            return $user;
        }, $all);
    }

    public function verify(mixed $email, mixed $password): bool
    {
        $sql = 'SELECT * FROM emprunteur WHERE emailemprunteur = ?';
        $stmt = parent::getPdo()->prepare($sql);
        $stmt->execute([mb_strtolower($email)]);
        $user = $stmt->fetch(\PDO::FETCH_OBJ);

        if ($user == null) {
            return false;
        }

        if (password_verify($password, $user->motpasseemprunteur)) {
            return true;
        }

        return false;
    }

    public function getUserData()
    {
        $sql = 'SELECT idemprunteur, nomemprunteur, prenomemprunteur, datenaissance, emailemprunteur, telportable FROM emprunteur WHERE idemprunteur = ?';
        $stmt = SQL::getPdo()->prepare($sql);
        $stmt->execute([$_SESSION['LOGIN']->idemprunteur]);
        return $stmt->fetch(\PDO::FETCH_OBJ);
    }

    public function getUserNbEmprunts()
    {
        $sql = 'SELECT nbemprunts FROM emprunteur WHERE idemprunteur = ?';
        $stmt = SQL::getPdo()->prepare($sql);
        $stmt->execute([$_SESSION['LOGIN']->idemprunteur]);
        return $stmt->fetch(\PDO::FETCH_OBJ);
    }

    public function validateAccount($uuid): bool
    {
        try {
            $sql = 'SELECT * FROM emprunteur WHERE validationtoken = ?';
            $stmt = parent::getPdo()->prepare($sql);
            $stmt->execute([$uuid]);
            $user = $stmt->fetch();

            if ($user) {
                $sql = 'UPDATE emprunteur SET validationcompte=1, validationtoken=null WHERE validationtoken=?';
                $stmt = parent::getPdo()->prepare($sql);
                return $stmt->execute([$uuid]);
            }
            return false;

        } catch (\PDOException $e) {
            return false;
        }
        /*
         * Méthode à implémenter
         *
         * Il faut :
         * - Vérifier que l'UUID est valide (vérifier que l'utilisateur existe), colonne validationtoken
         * - Mettre à jour la colonne validationcompte à 1
         * - Supprimer l'UUID de la colonne validationtoken
         */

        /**
         * Rappel
         *
         * La validation du compte est un int qui prend plusieurs valeurs :
         * 0 : Compte non validé
         * 1 : email validé
         * 2 : Compte validé par un admin
         * 3 : Compte banni
         * 4 : Compte supprimé
         */

        return true;
    }

    public function updateNom($nom)
    {
        $sql = 'UPDATE emprunteur SET nomemprunteur = ? WHERE idemprunteur = ?';
        $stmt = parent::getPdo()->prepare($sql);
        $stmt->execute([ucfirst(mb_strtolower(htmlspecialchars(strip_tags($nom)))), $_SESSION['LOGIN']->idemprunteur]);
    }

    public function updatePrenom($prenom)
    {
        $sql = 'UPDATE emprunteur SET prenomemprunteur = ? WHERE idemprunteur = ?';
        $stmt = parent::getPdo()->prepare($sql);
        $stmt->execute([ucfirst(mb_strtolower(htmlspecialchars(strip_tags($prenom)))), $_SESSION['LOGIN']->idemprunteur]);
    }

    public function updateEmail($email)
    {
        $sql = 'UPDATE emprunteur SET emailemprunteur = ? WHERE idemprunteur = ?';
        $stmt = parent::getPdo()->prepare($sql);
        $stmt->execute([mb_strtolower($email), $_SESSION['LOGIN']->idemprunteur]);
    }

    public function updateTelephone($tel)
    {
        $sql = 'UPDATE emprunteur SET telportable = ? WHERE idemprunteur = ?';
        $stmt = parent::getPdo()->prepare($sql);
        $stmt->execute([$tel, $_SESSION['LOGIN']->idemprunteur]);
    }

    public function updatePassword($password)
    {
        $sql = 'UPDATE emprunteur SET motpasseemprunteur = ? WHERE idemprunteur = ?';
        $stmt = parent::getPdo()->prepare($sql);
        $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $_SESSION['LOGIN']->idemprunteur]);
    }

    public function incrementNbEmprunts()
    {
        $sql = 'UPDATE emprunteur SET nbemprunts = nbemprunts + 1 WHERE idemprunteur = ?';
        $stmt = parent::getPdo()->prepare($sql);
        $stmt->execute([$_SESSION['LOGIN']->idemprunteur]);
    }
}