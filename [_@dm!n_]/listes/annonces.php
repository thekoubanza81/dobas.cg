<?php
    session_start();
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();



?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Announces | Listes | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <h4 class="main-title">Listes des annonces</h4>
            <table class="lists-tables">
                <thead>
                    <th>Id</th>
                    <th>Titre</th>
                    <th>Contenu</th>
                    <th>Date d'ajout</th>
                    <th>Statut</th>
                    <th>Ajouté par l'admin N°</th>
                </thead>
                <tbody>
                <?php
                    if (!isset($_GET['announceStatus'])) {
                        $query = "select * from announces order by announceId";
                        $data = $db_connect -> query($query);
                        foreach ($data as $item) {
                            ?>
                            <tr><?=$item[0]?></tr>
                            <tr><?=$item[1]?></tr>
                            <tr><?=$item[2]?></tr>
                            <tr><?=$item[3]?></tr>
                            <tr><?=$item[4]?></tr>
                            <tr><?=$item[5]?></tr>
                            <?php
                        }
                    } else if (isset($_GET['announceStatus'])) {
                        $announceStatus = $_GET['announceStatus'];
                        // if ($announceStatus == 1) {
                        //     $announceStatus = "Activée";
                        // } else {
                        //     $announceStatus = "Désactivée";
                        // }
                        
                        
                        $query = "select * from announces where announceStatus = $announceStatus  order by announceId";
                        $data = $db_connect -> query($query);
                        foreach ($data as $item) {
                            ?>
                            <tr><?=$item[0]?></tr>
                            <tr><?=$item[1]?></tr>
                            <tr><?=$item[2]?></tr>
                            <tr><?=$item[3]?></tr>
                            <tr><?=$item[4]?></tr>
                            <tr><?=$item[5]?></tr>
                            <?php
                        }
                    }
                ?>
                </tbody>
            </table>
        </section>
    </body>
</html>