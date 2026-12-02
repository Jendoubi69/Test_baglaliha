<?php
require_once "../model/gestionutilisateur.php";
$gsu=new getsionutilisateurs();
session_start();
$error="";
if (isset($_POST["ok"])){
    $nom=$gsu->verifer($_POST["login"],$_POST["mdp"]);
    if ($nom){
        $_SESSION["nom"]=$nom;
        $_SESSION["visites"]=0;
        header("location : liste.php");
        exit;
    }else{
        $error="eror";
    }
}
include "../view/login.php";