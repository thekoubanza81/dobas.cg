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
        <title>Utilisateurs | Listes | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <h4 class="main-title">Listes des utilisateurs</h4>
            <table class="lists-table">
                <thead>
                    <th>Id</th>
                    <th>Nom d'utilisateur</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Date et heure de création</th>
                    <th>Statut du compte</th>
                    <th>Dernière modification du statut</th>
                </thead>
                <tbody>
                <?php
                    if (!isset($_GET['accountStatus'])) {
                        $query = "select * from users order by userId asc, accountStatus asc";
                        $data = $db_connect -> query($query);
                        foreach ($data as $item) {
                            ?>
                            <tr>
                                <td class="small-width"><?=$item[0]?></td>
                                <td><?=$item[1]?></td>
                                <td><a href="tel:0<?=$item[2]?>">0<?=$item[2]?></a></td>
                                <td><a href="mailto:<?=$item[3]?>"><?=$item[3]?></a></td>
                                <td><?="Le " . $item[5] . " à " . $item[6]?></td>
                                <td><?=$item[7]?></td>
                                <td><?=$item[8]?></td>
                            </tr>
                            <?php
                        }
                    } else {
                        $accountStatus = $_GET['accountStatus'];
                        $query = "select * from users where accountStatus = $accountStatus order by userId asc, accountStatus asc";
                        $data = $db_connect -> query($query);
                        foreach ($data as $item) {
                            ?>
                            <tr>
                                <td class="small-width"><?=$item[0]?></td>
                                <td><?=$item[1]?></td>
                                <td><a href="tel:0<?=$item[2]?>">0<?=$item[2]?></a></td>
                                <td><a href="mailto:<?=$item[3]?>"><?=$item[3]?></a></td>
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