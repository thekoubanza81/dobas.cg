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
        <title>Admins | Listes | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <h4 class="main-title">Listes des admins</h4>
            <table class="lists-table">
                <thead>
                    <th>Id</th>
                    <th>Prénom(s)</th>
                    <th>Nom(s)</th>
                    <th>Nom d'utilisateur</th>
                    <th>Rôle</th>
                    <th>Date et heure de création</th>
                    <th>Statut du compte</th>
                    <th>Dernière modification du statut</th>
                    <th>Créé(e) par l'admin N°</th>
                </thead>
                <tbody>
                <?php
                    if (!isset($_GET['accountStatus'])) {
                        $query = "select * from admins order by adminId asc, accountStatus asc";
                        $data = $db_connect -> query($query);
                        foreach ($data as $item) {
                            ?>
                            <tr>
                                <td><?=$item[0]?></td>
                                <td><?=$item[1]?></td>
                                <td><?=$item[2]?></td>
                                <td><?=$item[3]?></td>
                                <td><?=$item[4]?></td>
                                <td><?="Le " . $item[6] . " à " . $item[7]?></td>
                                <td><?=$item[8]?></td>
                                <td><?=$item[9]?></td>
                                <td><?=$item[10]?></td>
                            </tr>
                            <?php
                        }
                    } else {
                        $accountStatus = $_GET['accountStatus'];
                        $query = "select * from admins where accountStatus = $accountStatus order by adminId asc, accountStatus asc";
                        $data = $db_connect -> query($query);
                        foreach ($data as $item) {
                            ?>
                            <tr>
                                <td><?=$item[0]?></td>
                                <td><?=$item[1]?></td>
                                <td><?=$item[2]?></td>
                                <td><?=$item[3]?></td>
                                <td><?="Le " . $item[5] . " à " . $item[6]?></td>
                                <td><?=$item[7]?></td>
                                <td><?=$item[8]?></td>
                            </tr>
                            <?php
                        }
                    }
                    


                    $query = "selec"
                ?>
                </tbody>
            </table>
        </section>
    </body>
</html>