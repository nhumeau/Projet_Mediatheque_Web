<?php

namespace controllers;

use controllers\base\WebController;
use models\EmprunterModel;
use models\EmprunteurModel;
use models\CommentaireModel;
use utils\SessionHelpers;
use utils\Template;

class UserController extends WebController
{
    // On déclare les modèles utilisés par le contrôleur.
    private EmprunteurModel $emprunteur; // Modèle permettant d'interagir avec la table emprunteur
    private EmprunterModel $emprunter; // Modèle permettant l'emprunt
    private CommentaireModel $commentaire;

    function __construct()
    {
        $this->emprunteur = new EmprunteurModel();
        $this->emprunter = new EmprunterModel();
        $this->commentaire = new CommentaireModel();
    }

    /**
     * Déconnecte l'utilisateur.
     * @return string
     */
    function logout(): string
    {
        SessionHelpers::logout();
        return $this->redirect("/");
    }

    /**
     * Affiche la page de connexion.
     * Si l'utilisateur est déjà connecté, il est redirigé vers sa page de profil.
     * Si la connexion échoue, un message d'erreur est affiché.
     * @return string
     */
    function login(): string
    {
        $data = array();

        // Si l'utilisateur est déjà connecté, on le redirige vers sa page de profil
        if (SessionHelpers::isConnected()) {
            return $this->redirect("/me");
        }


        // Gestion de la connexion
        if (isset($_POST["email"]) && isset($_POST["password"])) {
            $result = $this->emprunteur->connexion($_POST["email"], $_POST["password"]);

            // Si la connexion est réussie, on redirige l'utilisateur vers sa page de profil
            switch ($result) {
                case 0:
                    $this->redirect("/me");
                    break;
                case 1:
                    $data["error"] = "Email ou mot de passe incorrect";
                    break;
                case 2:
                    $data["error"] = "Veuillez valider votre compte";
                    break;
                case 3:
                    $data["error"] = "Votre compte a été banni";
                    break;
                case 4:
                    $data["error"] = "Votre compte a été supprimé";
                    break;
                default:
                    $data["error"] = "Une Erreur est survenue";
                    break;
            }
        }

        // Affichage de la page de connexion
        return Template::render("views/user/login.php", $data);
    }

    /**
     * Affiche la page d'inscription.
     * Si l'utilisateur est déjà connecté, il est redirigé vers sa page de profil.
     * Si l'inscription échoue, un message d'erreur est affiché.
     * @return string
     */
    function signup(): string
    {
        $data = array();

        // Si l'utilisateur est déjà connecté, on le redirige vers sa page de profil
        if (SessionHelpers::isConnected()) {
            return $this->redirect("/me");
        }


        // Gestion de l'inscription
        if (isset($_POST["email"]) && isset($_POST["password"]) && isset($_POST["nom"]) && isset($_POST["prenom"]) && isset($_POST["telephone"]) && isset($_POST["datenaiss"])) {

            if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
                $data["error"] = "Email Invalide.";
            }

            if (!preg_match('/^06[0-9]{8}$/', $_POST["telephone"])) {
                $data["error"] = "Le Numéro de Téléphone doit un numéro français valide.";
            }

            if (!isset($data["error"])) {
                $result = $this->emprunteur->creerEmprenteur($_POST["email"], $_POST["password"], $_POST["nom"], $_POST["prenom"], $_POST["telephone"], $_POST["datenaiss"]);

                // Si l'inscription est réussie, on affiche un message de succès
                if ($result) {
                    return Template::render("views/user/signup-success.php");
                } else {
                    // Sinon, on affiche un message d'erreur
                    $data["error"] = "La création du compte a échoué";
                }
            }
        }

        // Affichage de la page d'inscription
        return Template::render("views/user/signup.php", $data);
    }

    function signupValidate($uuid)
    {
        $result = $this->emprunteur->validateAccount($uuid);

        if ($result) {
            // Affichage de la page de finalisation de l'inscription
            return Template::render("views/user/signup-validate-success.php");
        } else {
            // Gestion d'erreur à améliorer
            return parent::redirect("/");
        }
    }

    /**
     * Affiche la page de profil de l'utilisateur connecté.
     * Si l'utilisateur n'est pas connecté, il est redirigé vers la page de connexion.
     * @return string
     */
    function me(): string
    {
        // Récupération de l'utilisateur connecté en SESSION.
        // La variable contient les informations de l'utilisateur présent en base de données.
        $user = SessionHelpers::getConnected();

        $nbEmprunts = $this->emprunteur->getUserNbEmprunts();
        $_SESSION['LOGIN']->nbemprunts = $nbEmprunts->nbemprunts;

        // Récupération des emprunts de l'utilisateur
        $emprunts = $this->emprunter->getEmprunts($user->idemprunteur);
        $retards = $this->emprunter->getRetards($user->idemprunteur);

        return Template::render("views/user/me.php", array("user" => $user, "emprunts" => $emprunts, "retards" => $retards));
    }

    /**
     * Affiche la page de profil de l'utilisateur connecté.
     * Si l'utilisateur n'est pas connecté, il est redirigé vers la page de connexion.
     * @return string
     */
    function edit(): string
    {
        // Récupération de l'utilisateur connecté en SESSION.
        // La variable contient les informations de l'utilisateur présent en base de données.
        $user = SessionHelpers::getConnected();
        $data = array("user" => $user);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST["nom"]) && $_POST["nom"] != "") {
                $this->emprunteur->updateNom($_POST["nom"]);
                $_SESSION['LOGIN']->nomemprunteur = $_POST["nom"];
            }

            if (isset($_POST["prenom"]) && $_POST["prenom"] != "") {
                $this->emprunteur->updatePrenom($_POST["prenom"]);
                $_SESSION['LOGIN']->prenomemprunteur = $_POST["prenom"];
            }

            if (isset($_POST["email"]) && $_POST["email"] != "") {
                if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
                    $data["error"] = "Email Invalide.";
                } else {
                    $this->emprunteur->updateEmail($_POST["email"]);
                    $_SESSION['LOGIN']->emailemprunteur = $_POST["email"];
                }
            }

            if (isset($_POST["tel"]) && $_POST["tel"] != "") {
                if (!preg_match('/^06[0-9]{8}$/', $_POST["telephone"])) {
                    $data["error"] = "Le Numéro de Téléphone doit un numéro français valide.";
                } else {
                    $this->emprunteur->updateTelephone($_POST["tel"]);
                    $_SESSION['LOGIN']->telportable = $_POST["tel"];
                }
            }

            if (isset($_POST["password"]) && $_POST["password"] != "") {

                $result = $this->emprunteur->verify($_SESSION['LOGIN']->emailemprunteur, $_POST["password"]);

                if ($result == true) {
                    $this->emprunteur->updatePassword($_POST["password2"]);
                    $this->redirect("/me");
                } else {
                    $data["error"] = "Mot de passe incorrect";
                }
            }
        }

        return Template::render("views/user/edit.php", $data);
    }

    /**
     * Affiche la page de profil d'un utilisateur.
     * Si l'utilisateur n'est pas connecté, il est redirigé vers la page de connexion.
     * Pour accéder à la page il faut également l'id de la ressource et l'id de l'exemplaire.
     * @return string
     */
    function emprunter(): string
    {
        /**if (!isset($_SESSION['LOGIN'])) {
            $this->redirect("/login");
        }**/

        // Id à emprunter
        $idRessource = $_POST["idRessource"];
        $idExemplaire = $_POST["idExemplaire"];

        // Récupération de l'utilisateur connecté en SESSION.
        $user = SessionHelpers::getConnected();

        if (!$user || !$idRessource || !$idExemplaire) {
            // Gestion d'erreur à améliorer
            die("Certains paramètres ne sont pas renseignés");
        }

        // On déclare l'emprunt, et on redirige l'utilisateur vers sa page de profil
        $result = $this->emprunter->declarerEmprunt($idRessource, $idExemplaire, $user->idemprunteur);

        if ($result) {
            $this->emprunteur->incrementNbEmprunts();
            $this->redirect("/me");
        } else {
            // Gestion d'erreur à améliorer
            die("Erreur lors de l'emprunt");
        }
    }

    function poster(): string
    {
        // Id à emprunter
        $idRessource = $_POST["idRessource"];
        $idEmprunteur = $_POST["idEmprunteur"];
        $descCommentaire = nl2br(htmlspecialchars(strip_tags($_POST["comment"])));

        // Récupération de l'utilisateur connecté en SESSION.
        $user = SessionHelpers::getConnected();

        if (!$user || !$idRessource || !$descCommentaire) {
            // Gestion d'erreur à améliorer
            die("Erreur: utilisateur non connecté ou ids non renseignés");
        }

        // On déclare l'emprunt, et on redirige l'utilisateur vers sa page de profil
        $this->commentaire->declarerCommentaire($idRessource, $idEmprunteur, $descCommentaire);
        $this->redirect("/catalogue/detail/" . $idRessource);
    }
}
