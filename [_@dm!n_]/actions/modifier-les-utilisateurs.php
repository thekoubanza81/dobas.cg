<?php
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminNotSuperAdmin();
    isAdminDefault();

    date_default_timezone_set("Africa/Brazzaville");
    $userId = "";
    $accountStatus = "";
    $accountStatusChange = date("y-m-d G:ia");

    if (isset($_POST)) {
        if (isset($_GET['userId']) && isset($_POST['update'])) {
            $userId = $_GET['userId'];
            if (empty($_POST['account-status'])) {
                $_SESSION['message']['failure'] = "Veuillez soit activer soit désactiver le compte !";
                header("location:modifier-les-utilisateurs.php");
                exit();
            } else {
                $accountStatus = $_POST['account-status'];
                // UPDATE `users` SET `accountStatus` = 'Inactif' WHERE `users`.`userId` = 5;
                $query = "update users set accountStatus = '$accountStatus',
                          accountStatusChange = '$accountStatusChange' where userId = '$userId'";
                $execute = $db_connect -> query($query);
                // $execute = mysqli_query($db_connect, $query);

                $_SESSION['message']['success'] = "Informations modifiées avec succès !";
                header("location:modifier-les-utilisateurs.php");
                exit();
            }
            
        }
    }

    if (isset($_GET['userId'])) {
        $userId = $_GET['userId'];
        $query = mysqli_query($db_connect, "select * from users where userId = '$userId'");
        while ($data = mysqli_fetch_array($query)) {
            $userId = $data['userId'];
            $username = $data['userName'];
            $accountStatus = $data['accountStatus'];
        }
    }
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Modifier les utilisateurs | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <div class="flex">
                <div class="left">
                    <h4 class="main-title">Liste des utilisateurs</h4>
                    <table>
                        <thead>
                            <th>Action</th>
                            <th>Id</th>
                            <th>Nom d'utilisateur</th>
                            <th>Numéro de téléphone</th>
                            <th>Adresse mail</th>
                            <th>Date de création</th>
                            <th>Heure de création</th>
                            <th>Status du compte</th>
                            <th>Dernière modification</th>
                        </thead>
                        <tbody>
                            <?php
                                $query = "select * from users order by userId asc";
                                $data = $db_connect -> query($query);
                                foreach ($data as $item) {
                                    ?>
                                    <tr>
                                        <td><a href="?userId=<?=$item[0]?>" class="pencil">&#9998;</a></td>
                                        <td class="small-width"><?=$item[0]?></td>
                                        <td><?=$item[1]?></td>
                                        <td><a href="tel:0<?=$item[2]?>">0<?=$item[2]?></a></td>
                                        <td><a href="mailto:<?=$item[3]?>"><?=$item[3]?></a></td>
                                        <td><?=$item[5]?></td>
                                        <td><?=$item[6]?></td>
                                        <td><?=$item[7]?></td>
                                        <td><?=$item[8]?></td>
                                    </tr>
                                    <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="right">
                    <h4 class="main-title">Modifier les utilisateurs</h4>
                    <div class="formular">
                        <form action="" method="">
                            <?php if (isset($_SESSION['message'])): ?>
                                <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                    <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                                <?php endforeach; ?>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>
                            <p class="lefter">Veuillez rendre le compte actif ou inactif en selectionnant le statut du compte en remplissant le formulaire ci-dessous.</p>
                            <div class="lefter advice">
                                <?php
                                    if (isset($_GET['userId'])) {
                                        ?>
                                        <p>
                                            Identifier = <?=$userId?>;<br>
                                            Username = <?=$username?>
                                        </p>
                                        <?php
                                    }
                                ?>
                            </div>
                            <select name="account-status" id="">
                                <option value="" disabled selected hidden>Status</option>
                                <option value="Actif">Actif</option>
                                <option value="Inactif">Inactif</option>
                            </select>
                            <input type="submit" name="update" value="Modifier">
                            <!-- <input type="submit" value="">
                            <input type="submit" value=""> -->
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </body>
</html>