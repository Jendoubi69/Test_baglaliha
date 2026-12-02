<?php
session_start();
if (!isset($_SESSION["nom"])){
    header("location : login.php");
    exit;
}
else{
    require_once "../model/gestionfilms.php";
    $gsf= new gestionfilms();
    if (isset($_GET["rech"])){
        $moy=$gsf->notemoyenne($_GET["motcle"]);
        $films=$gsf->listerfilms($_GET["motcle"]);
        include "../view/liste.php";
    }
}