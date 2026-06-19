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
        <title>Ecoles | Listes | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <h4 class="main-title">Listes des écoles</h4>
            <table class="lists-table">
                <thead>
                    <th>Id</th>
                    <th>Nom de l'école</th>
                    <th>Pays</th>
                    <th>Ville</th>
                    <th>Adresse</th>
                    <th>Ajoutée le</th>
                    <th>Ajoutée par l'admin N°</th>
                    <th></th>
                </thead>
                <tbody>
                <?php
                    $query = "select * from schools order by schoolId";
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
                ?>
                </tbody>
            </table>
        </section>
    </body>
</html>