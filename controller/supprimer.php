<?php
session_start();
if (!isset($_SESSION["nom"])){
    header("location : login.php");
    exit;
}else{
    require_once "../model/gestionfilms.php";
    $gsf= new gestionfilms();
    $id=$_GET["id"];
    $film=$gsf->obtenirfilm($id);
    $res=$gsf->supprimerfilm($id);
    $_SESSION["message"]="le film <{$film->titre}> est supprimer";
    include "../controller/liste.php";
}
include "../view/supprimer.php";