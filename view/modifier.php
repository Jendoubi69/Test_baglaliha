<?php
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if (isset($_SESSION["message"])){
        ?><?= $_SESSION["message"] ?> <?php
    }
    ?>
    <form action="../controller/modifier.php" method="post">
        Titre <input type="text" name="titre" ><br>
        Realisateur <input type="text" name="realisateur"><br>
        Genre <input type="text" name="genre"><br>
        Durree <input type="text" name="duree"><br>
        Note <input type="text" name="note"><br>
        <input type="submit" value="Enregistrer" name="ok">
    </form>
</body>
</html>
<?php
$titre="Modifier le film n°".$id;
$contenu=ob_get_clean();
include "layout.php";