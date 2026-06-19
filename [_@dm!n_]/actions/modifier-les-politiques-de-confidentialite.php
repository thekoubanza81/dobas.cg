<?php
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminNotSuperAdmin();
    isAdminDefault();
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Mettre à jour les politiques de confidentialité | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <h4 class="main-title">Mettre à jour les politiques de confidentialité</h4>
            
        </section>
    </body>
</html>