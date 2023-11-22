<?php
namespace models;

use models\base\SQL;

class CommentaireModel extends SQL
{
    public function __construct()
    {
        parent::__construct('commentaire', 'idcom');
    }

    public function declarerCommentaire($idRessource, $idEmprunteur, $descCommenatire)
    {
        try {
            $sql = 'INSERT INTO commentaire (idemprunteur, idressource, datecom, descriptioncom) VALUES (?, ?, NOW(), ?)';
            $stmt = parent::getPdo()->prepare($sql);
            $stmt->execute([$idEmprunteur, $idRessource, $descCommenatire]);
        } catch (\PDOException $e) {
            return false;
        }
    }
}