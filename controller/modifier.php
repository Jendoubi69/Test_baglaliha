<?php
session_start();
if (!isset($_SESSION["nom"])){
    header("location : login.php");
    exit;
}
else{
    require_once "../model/gestionfilms.php";
    $gsf= new gestionfilms();
    $id=$_GET["id"];
    if (isset($_POST["ok"])){
        if($_POST["note"]>10 || $_POST["note"]<0){
            $_SESSION["message"]="le note doit etre entre 0 10";
            header("location : modifier.php");
            exit;
        }
        $f= new film($id,$_POST["titre"],$_POST["realisateur"],$_POST["genre"],$_POST["duree"],$_POST["note"]);
        $res = $gsf->modifierfilm($f,$id);
        $_SESSION["message"]="Film modifie avec succes";
        header("location : liste.php");
        exit;
    }
}
include "../view/modifier.php";
