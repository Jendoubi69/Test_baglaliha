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
    if ($error!=""){
        ?><p>identifiant invalides</p> <?php
    }
    ?>
    <form action="../controller/login.php" method="post">
        login <input type="text" name="login"><br>
        mot de passe <input type="text" name="mdp" ><br>
        <input type="submit" value="se connecter" name="ok">
    </form>
</body>
</html>
<?php
$titre="Connexion";
$contenu=ob_get_clean();
include "layout.php";