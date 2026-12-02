<?php
session_start();
?>
<nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
  <div class="container-fluid" bis_skin_checked="1">
    <a class="navbar-brand" href="#">E_commerce</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor01" aria-controls="navbarColor01" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarColor01" bis_skin_checked="1">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="#">CineClub</a>
        </li>
        <?php if (isset($_SESSION["nom"])){
        ?>
        <li class="nav-item">
          <a class="nav-link" href="../controller/liste.php">Films</a>
        </li>
        <li class="nav-item">Bonjour <?= $_SESSION["nom"] ?></li>
        <li class="nav-item">Visites <?= $_SESSION["visites"] ?></li>
        <li class="nav-item">
          <a class="nav-link" href="../controller/logout.php">Deconnexion</a>
        </li>
        <?php
        } ?>
      </ul>
    </div>
  </div>
</nav>