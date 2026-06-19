<?php
    session_start();
    require('@@db-connect.php');
    require('functions.php');
    isAdminConnected();
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html') ?>
        <title>Listes | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('./program-files/code/html/header.html') ?>
        <section class="admin-main listes">
            <h4 class="main-title">Listes</h4>
            <p class="big-paragraph">
                Vous pouvez trouver toutes les listes sur le tableau de bord. Vous n'avez qu'à appuyer sur le bouton <b class="blue">Plus</b> pour consulter une liste en fonction de votre besoin.
            </p>
        </section>
    </body>
</html>