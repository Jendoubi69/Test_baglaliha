<?php
require_once "../config.php";
class getsionutilisateurs{
    private $pdo;
    function __construct()
    {
        $obj = new config();
        $this->pdo = $obj->getConnexion(); 
    }
    function verifer($login ,$mdp){
        $req="SELECT nom FROM utitlisateur WHERE login={$login} and mdp={$mdp};";
        $res=$this->pdo->query($req);
        $lig=$res->fetch(PDO::FETCH_NUM);
        if ($lig){
            return $lig[0];
        }
        return NULL;
    }

}