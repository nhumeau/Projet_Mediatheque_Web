<?php
namespace models;

use models\base\SQL;

class RessourceModel extends SQL
{
    public function __construct()
    {
        parent::__construct('ressource', 'idressource');
    }

    public function getCategory($categorie): bool
    {
        $sql = 'SELECT * FROM categorie WHERE categorie.idcategorie';
        $stmt = parent::getPdo()->prepare($sql);
        return $stmt->execute();;
    }

    public function getAll(): array
    {
        $sql = 'SELECT * FROM ressource LEFT JOIN categorie ON categorie.idcategorie = ressource.idcategorie';
        $stmt = parent::getPdo()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getRessourceByCategory($categorie): array
    {   
        $sql = 'SELECT * FROM ressource LEFT JOIN categorie ON categorie.idcategorie = ressource.idcategorie WHERE ressource.idcategorie = ?';
        $stmt = parent::getPdo()->prepare($sql);
        $stmt->execute([$categorie]);
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getRandomRessource($limit = 3)
    {
        $sql = 'SELECT * FROM ressource LEFT JOIN categorie ON categorie.idcategorie = ressource.idcategorie  ORDER BY RAND() LIMIT ?';
        $stmt = parent::getPdo()->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getNewRessource($limit = 3)
    {
        $sql = 'SELECT * FROM ressource LEFT JOIN categorie ON categorie.idcategorie = ressource.idcategorie ORDER BY ressource.anneesortie DESC LIMIT ?';
        $stmt = parent::getPdo()->prepare($sql);
        $stmt->execute([$limit]);
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }

    public function getRessourceComments($id)
    {
        $sql = 'SELECT datecom, descriptioncom, prenomemprunteur, nomemprunteur FROM commentaire INNER JOIN emprunteur ON commentaire.idemprunteur = emprunteur.idemprunteur WHERE idressource = ? ORDER BY datecom DESC';
        $stmt = parent::getPdo()->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }
}