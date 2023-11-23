<?php

namespace controllers;

use controllers\base\WebController;
use models\ExemplaireModel;
use models\RessourceModel;
use models\CategorieModel;
use models\EmprunterModel;
use models\AuteurModel;
use models\EmprunteurModel;
use utils\Template;

class CatalogueController extends WebController
{

    private RessourceModel $ressourceModel;
    private ExemplaireModel $exemplaireModel;
    private CategorieModel $categorieModel;
    private EmprunterModel $emprunterModel;
    private AuteurModel $auteurModel;
    private EmprunteurModel $emprunteurModel;

    function __construct()
    {
        $this->ressourceModel = new RessourceModel();
        $this->exemplaireModel = new ExemplaireModel();
        $this->categorieModel = new CategorieModel();
        $this->emprunterModel = new EmprunterModel();
        $this->auteurModel = new AuteurModel();
        $this->emprunteurModel = new EmprunteurModel();
    }

    /**
     * Affiche la liste des ressources.
     * @param string $type
     * @return string
     */
    function liste(): string
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tableau = array();
            $checkboxes = isset($_POST['checkbox_categories']) ? $_POST['checkbox_categories'] : array();
            foreach ($checkboxes as $value) {
                array_push($tableau, $value);
            }

            var_dump($tableau);
            die;
        }
        $categories = $this->categorieModel->getAllCategories();

        // Récupération de l'ensemble du catalogue
        $catalogue = $this->ressourceModel->getAll();

        // Affichage de la page à l'utilisateur
        return Template::render("views/catalogue/liste.php", array("titre" => "Ensemble du catalogue", "catalogue" => $catalogue, "categories" => $categories));
    }

    /**
     * Affiche le détail d'une ressource.
     * @param int $id
     * @return string
     */
    function detail(int $id): string
    {
        $nbEmprunts = $this->emprunteurModel->getUserNbEmprunts();
        $_SESSION['LOGIN']->nbemprunts = $nbEmprunts->nbemprunts;
        // Récupération de la ressource
        $ressource = $this->ressourceModel->getOne($id);

        if ($ressource == null) {
            $this->redirect("/");
        }

        $auteur = $this->auteurModel->getOne($ressource->idAuteur);
        $ressource->auteur = $auteur->libelleAuteur;

        // Récupération des exemplaires de la ressource
        $exemplaires = $this->exemplaireModel->getByRessource($id);
        $exemplaire = null;

        // Pour l'instant, on ne gère qu'un exemplaire par ressource.
        // Si on en trouve plusieurs, on prend le premier.
        if ($exemplaires && sizeof($exemplaires) > 0) {
            $exemplaire = $exemplaires[0];
        }

        $commentaires = $this->ressourceModel->getRessourceComments($id);

        if (isset($_SESSION['LOGIN'])) {
            $publier = $this->emprunterModel->ifEmprunt($_SESSION['LOGIN']->idemprunteur, $id);
        } else {
            $publier = false;
        }

        return Template::render("views/catalogue/detail.php", array("ressource" => $ressource, "exemplaire" => $exemplaire, "commentaires" => $commentaires, "publier" => $publier));
    }
}
