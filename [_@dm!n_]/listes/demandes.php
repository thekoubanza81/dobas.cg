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
        <title>Demandes | Listes | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <h4 class="main-title">Listes des demandes</h4>
            <table class="lists-table">
                <thead>
                    <th>Id</th>
                    <th>Utilisateur</th>
                    <th>Sujet</th>
                    <th>Code DOBAS</th>
                    <th>Contenu</th>
                    <th>Date d'envoi</th>
                    <th>Statut</th>
                </thead>
                <tbody>
                <?php
                    if (!isset($_POST['demandStatus'])) {
                        $query = "select * from demands order by demandDateTime asc, demandStatus desc";
                        $data = $db_connect -> query($query);
                        foreach ($data as $item) {
                            ?>
                            <tr>
                                <td><?=$item[0]?></td>
                                <td><?=$item[1]?></td>
                                <td><?=$item[2]?></td>
                                <td><?=$item[3]?></td>
                                <td><?=$item[4]?></td>
                                <td><?=$item[5]?></td>
                                <td><?=$item[6]?></td>
                            </tr>
                            <?php
                        }
                    } else {
                        $demandStatus = $_GET['demandStatus'];
                        $query = "select * from demands where demandStatus = $demandStatus order by demandDateTime asc, demandStatus desc";
                        $data = $db_connect -> query($query);
                        foreach ($data as $item) {
                            ?>
                            <tr>
                                <td><?=$item[0]?></td>
                                <td><?=$item[1]?></td>
                                <td><?=$item[2]?></td>
                                <td><?=$item[3]?></td>
                                <td><?=$item[4]?></td>
                                <td><?=$item[5]?></td>
                                <td><?=$item[6]?></td>
                            </tr>
                            <?php
                        }
                    }                    
                ?>
                </tbody>
            </table>
        </section>
    </body>
</html>