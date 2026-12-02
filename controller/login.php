<?php
session_start();
require_once "../model/gestionutilisateurs.php";
$gsu=new gestionutilisateurs();
$error="";
if (isset($_POST["ok"])){
    $nom=$gsu->verifier($_POST["login"],$_POST["mdp"]);
    if ($nom){
        $_SESSION["nom"]=$nom;
        $_SESSION["visites"]=0;
        header("Location : liste.php");
        exit;
    }else{
        $error="eror";
    }
}
include "../view/login.php";