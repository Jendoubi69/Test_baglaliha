
<?php

require_once "../config.php";

class gestionutilisateurs
{
    private $pdo;

    function __construct()
    {
        $obj = new config();
        $this->pdo = $obj->getConnexion();
    }

    function verifier($login, $mdp)
    {
        $req = "SELECT nom FROM utilisateur
                WHERE login='{$login}'
                AND mdp='{$mdp}'";

        $res = $this->pdo->query($req);

        $lig = $res->fetch(PDO::FETCH_NUM);

        if ($lig)
        {
            return $lig[0];
        }

        return NULL;
    }
}
