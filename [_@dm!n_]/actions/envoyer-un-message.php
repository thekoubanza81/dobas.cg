<?php
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminSuperAdmin();

    if (isset($_POST)) {
        if (isset($_POST['submit'])) {
        }
    }
    
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Enoyer un message | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <div class="flex">
                <div class="left">
                    <h4>Liste des messages</h4>
                    <table>
                        <thead>
                            <th>Action</th>
                            <th>Id</th>
                            <th>Expédieur (admin N°)</th>
                            <th>Destinataire (user N°)</th>
                            <th>Sujet</th>
                            <th>Contenu</th>
                            <th>Envoyé le</th>
                        </thead>
                        <tbody>
                            <?php
                                $query = "select * from messages order by messageId asc";
                                $data = $db_connect -> query($query);
                                foreach ($data as $item) {
                                    ?>
                                    <tr>
                                        <td><a href="?messageId=<?=$item[0]?>" class="pencil">&#9998;</a></td>
                                        <td><?=$item[0]?></td>
                                        <td><?=$item[1]?></td>
                                        <td><?=$item[2]?></td>
                                        <td><?=$item[3]?></td>
                                        <td><?=$item[4]?></td>
                                        <td><?=$item[5]?></td>
                                    </tr>
                                    <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="right">
                    <h4 class="main-title">Ecrire un message</h4>
                    <div class="formular">
                        <form action="" method="post">
                            <!-- <input type="file" name="school-photo" id=""><br> -->
                            <select name="user" id="">
                                <option value="" disabled hidden selected>utilisateur</option>
                                <?php
                                    $query = "select * from users where accountStatus != 'Inactif' order by userId asc";
                                    $data = $db_connect -> query($query);
                                    foreach ($data as $item) {
                                        ?>
                                        <option value="<?=$item[0]?>"><?=$item[0] . " -- " . $item[1]?></option>
                                        <?php
                                    }
                                ?>
                            </select><br>
                            <input type="text" name="message-subject" id="" placeholder="sujet">
                            <input type="text" name="message-content" id="" placeholder="contenu du message">
                            <input type="submit" name="submit" value="Enregistrer">
                            <input type="submit" name="update" value="Modifier">
                            <input type="submit" name="delete" value="Supprimer">
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </body>
</html>