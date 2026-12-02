<?php
session_start();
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
    titre contient <form action="../controller/liste.php" method="get"><input type="text" name="motcle"> <input type="submit" value="Recherche" name="rech"></form><br>
    note moyen des films affiches <?= $moy ?>/10 <br>
    <table>
        <tr><th>Titre</th>
        <th>Realisateur</th>
        <th>genre</th>
        <th>Duree</th>
        <th>Note</th>
        <th colspan="2">Action</th></tr>
        <?php
        foreach ($films as $film){
            ?> 
            <tr>
                <td><?= $film["titre"] ?></td>
                <td><?= $film["realisateur"] ?></td>
                <td><?= $film["genre"] ?></td>
                <td><?= $film["duree"] ?></td>
                <td><?= $film["note"] ?></td>
                <td><a href="../controller/modifier.php?id={$film['id']}">modifier</a>
                <a href="../controller/supprimer.php?id={$film['id']}">supprimer</a></td>
            </tr>
            <?php
        }
        ?>
    </table>

</body>
</html>
<?php
$titre="Catalogue des films";
$contenu=ob_get_clean();
include "layout.php";