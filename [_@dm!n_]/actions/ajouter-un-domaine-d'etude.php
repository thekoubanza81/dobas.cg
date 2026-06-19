<?php
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminSuperAdmin();
    isAdminDefault();
    
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Ajouter un domaine d'étude | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <h4 class="main-title">Ajouter un domaine d'étude</h4>
            
        </section>
    </body>
</html>