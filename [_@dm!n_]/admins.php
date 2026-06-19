<?php
    session_start();
    require('@@db-connect.php');
    require('functions.php');
    isAdminConnected();
    header("location:actions/creer-un-admin.php");

?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html') ?>
        <title>Admins | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
        <meta http-equiv="refresh" content="0; url=http://localhost/@4d'.15o'.2b'.1a'.19s'_1a'.4d'.14m'.9i'.15n'.dobas.cg/actions/creer-un-admin.php">
    </head>
    <body>
        <?php require('./program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <h4 class="main-title">Listes des admins</h4>
            
        </section>
    </body>
</html>