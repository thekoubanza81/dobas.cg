<?php
    session_start();
    require('@@db-connect.php');
    require('functions.php');
    isUserConnected();
    autoConnect();
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html'); ?>
        <title>Messages | userPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
    <?php require('./program-files/code/html/header.html'); ?>
        <section class="user-main index">
            <h4>Vos messages s'affichent ici</h4>
            <div class="formular messages">
                <?php
                    $query = "select * from messages where userId = '".$_SESSION['user'] -> userId."' order by messageDateTime desc";
                    $data = $db_connect -> query($query);
                    foreach ($data as $item) {
                        ?>
                        <div class="message">
                        <h6><?=$item[3]?></h6>
                            <p><?=$item[4]?></p><br>
                        <a class="more"><?=$item[5]?></a>
                        </div>
                        <?php
                    }
                ?>
        </section>
    </body>
</html>