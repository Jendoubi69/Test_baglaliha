<?php
require_once "../config.php";
include "film.php";
class gestionfilms{
    private $pdo;
    function __construct()
    {
        $obj = new config();
        $this->pdo = $obj->getConnexion(); 
    }
    
    public function listerfilms($motcle){
        if ($motcle!=""){
            $req="SELECT * FROM film WHERE titre LIKE '%{$motcle}%' ORDER BY titre;";
        }else{
            $req="SELECT * FROM film ORDER BY titre;";
        }
        $res=$this->pdo->query($req);
        $tabfilm=$res->fetchALL(PDO::FETCH_OBJ);
        return $tabfilm;
    }
    public function obtenirfilm($id){
        $req = "SELECT * FROM film WHERE id=".$id.";";
        $res=$this->pdo->query($req);
        if ($res){
            return $res->fetch(PDO::FETCH_NUM);
        }else{
            return NULL;
        }
    }
    public function modifierfilm(film $film , $id){
        $req="UPDATE `film` SET `titre`='{$film->titre}',`realisateur`='{$film->realisateur}',`genre`='{$film->genre}',`duree`='{$film->duree}',`note`='{$film->note}' WHERE id={$id}";
        return $this->pdo->exec($req); 
    }

    public function supprimerfilm($id){
        $req="DELETE FROM `film` WHERE id={$id}";
        return $this->pdo->exec($req);
    }
    public function notemoyenne($motcle){
        $req="SELECT AVG(note) FROM film WHERE titre LIKE '%{$motcle}%' ;";
        $res=$this->pdo->query($req);
        $tabfilm=$res->fetch(PDO::FETCH_NUM);
        if ($tabfilm){
            return round($tabfilm[0],2);
        }else{
            return 0;
        }
    }

}