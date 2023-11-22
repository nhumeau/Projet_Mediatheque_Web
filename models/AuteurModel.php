<?php
namespace models;

use models\base\SQL;

class AuteurModel extends SQL
{
    public function __construct()
    {
        parent::__construct('auteur', 'idAuteur');
    }
}