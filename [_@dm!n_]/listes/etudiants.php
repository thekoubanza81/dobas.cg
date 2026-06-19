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
                            <th>Demande N°</th>
                            <th>Prénom(s)</th>
                            <th>Nom(s)</th>
                            <th>Filière</th>
                            <th>Ecole (id)</th>
                            <th>Année de début</th>
                            <th>Semestre 1</th>
                            <th>Moyenne</th>
                            <th>Semestre 2</th>
                            <th>Moyenne</th>
                            <th>Semestre 3</th>
                            <th>Moyenne</th>
                            <th>Semestre 4</th>
                            <th>Moyenne</th>
                            <th>Semestre 5</th>
                            <th>Moyenne</th>
                            <th>Semestre 6</th>
                            <th>Moyenne</th>
                            <th>Semestre 7</th>
                            <th>Moyenne</th>
                            <th>Semestre 8</th>
                            <th>Moyenne</th>
                            <th>Semestre 9</th>
                            <th>Moyenne</th>
                            <th>Semestre 10</th>
                            <th>Moyenne</th>
                            <th>Ajouté le</th>
                            <th>Par (admin N°)</th>
                        </thead>
                <tbody>
                <?php
                    if (!isset($_GET['ssStatus'])) {
                        $query = "select * from scholarship_students order by ssId asc, ssStatus asc";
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
                                <td><?=$item[7]?></td>
                                <td><?=$item[8]?></td>
                                <td><?=$item[9]?></td>
                                <td><?=$item[10]?></td>
                                <td><?=$item[11]?></td>
                                <td><?=$item[12]?></td>
                                <td><?=$item[13]?></td>
                                <td><?=$item[14]?></td>
                                <td><?=$item[15]?></td>
                                <td><?=$item[16]?></td>
                                <td><?=$item[17]?></td>
                                <td><?=$item[18]?></td>
                                <td><?=$item[19]?></td>
                                <td><?=$item[20]?></td>
                                <td><?=$item[21]?></td>
                                <td><?=$item[22]?></td>
                                <td><?=$item[23]?></td>
                                <td><?=$item[24]?></td>
                                <td><?=$item[25]?></td>
                                <td><?=$item[26]?></td>
                                <td><?=$item[27]?></td>
                                <td><?=$item[28]?></td>
                            </tr>
                            <?php
                        }
                    } else {
                        $ssStatus = $_GET['ssStatus'];
                        $query = "select * from scholarship_students where ssStatus = $ssStatus order by ssId asc, ssStatus asc";
                        $data = $db_connect -> query($query);
                        foreach ($data as $item) {
                            ?>
                            <tr>
                                <td><a href="?ssId=<?=$item[0]?>" class="pencil">&#9998;</a></td>
                                <td><?=$item[0]?></td>
                                <td><?=$item[1]?></td>
                                <td><?=$item[2]?></td>
                                <td><?=$item[3]?></td>
                                <td><?=$item[4]?></td>
                                <td><?=$item[5]?></td>
                                <td><?=$item[6]?></td>
                                <td><?=$item[7]?></td>
                                <td><?=$item[8]?></td>
                                <td><?=$item[9]?></td>
                                <td><?=$item[10]?></td>
                                <td><?=$item[11]?></td>
                                <td><?=$item[12]?></td>
                                <td><?=$item[13]?></td>
                                <td><?=$item[14]?></td>
                                <td><?=$item[15]?></td>
                                <td><?=$item[16]?></td>
                                <td><?=$item[17]?></td>
                                <td><?=$item[18]?></td>
                                <td><?=$item[19]?></td>
                                <td><?=$item[20]?></td>
                                <td><?=$item[21]?></td>
                                <td><?=$item[22]?></td>
                                <td><?=$item[23]?></td>
                                <td><?=$item[24]?></td>
                                <td><?=$item[25]?></td>
                                <td><?=$item[26]?></td>
                                <td><?=$item[27]?></td>
                                <td><?=$item[28]?></td>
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