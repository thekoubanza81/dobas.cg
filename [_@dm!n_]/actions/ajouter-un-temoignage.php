<?php
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminNotSuperAdmin();
    isAdminDefault();

    if (isset($_POST)) {
        if (isset($_POST['submit'])) {
            if (empty($_POST['testifier'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le témoin !";
                header("location:ajouter-un-temoignage.php");
                exit();
            } else if (strlen($_POST['testifier']) < 7 || strlen($_POST['testifier']) > 20) {
                $_SESSION['message']['failure'] = "Le nom du témoin doit contenir entre 7 et 20 caractères !";
                header("location:ajouter-un-temoignage.php");
                exit();
            } else if (empty($_POST['testimony'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le témoignage !";
                header("location:ajouter-un-temoignage.php");
                exit();
            } else if (strlen($_POST['testimony']) < 50 || strlen($_POST['testimony']) > 800) {
                $_SESSION['message']['failure'] = "Le nom du témoin doit contenir entre 50 et 800 caractères !";
                header("location:ajouter-un-temoignage.php");
                exit();
            } else {
                $testifier = $_POST['testifier'];
                $testimony = $_POST['testimony'];
                date_default_timezone_set("Africa/Brazzaville");
                $dateTime = date("y-m-d G:ia");
                $admin = $_SESSION['admin'] -> adminId;

                $query = "insert into testimonies values (null, '$testifier', '$testimony', '$dateTime', '$admin')";
                $execute = $db_connect -> query($query);

                
                $_SESSION['message']['succes'] = "Informations enregistrées avec succès !";
                header("location:ajouter-un-temoignage.php");
                exit();
            }
        }
    }

    // if
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Ajouter un temoignage | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <div class="flex">
                <div class="left">
                    <h4>Listes des témoignages</h4>
                    <table>
                        <thead>
                            <th>Action</th>
                            <th class="small-width">Id</th>
                            <th>Témoin</th>
                            <th>Témoignage</th>
                            <th>Ajouté le</th>
                            <th>Par (admin N°)</th>
                        </thead>
                        <tbody>
                            <?php
                                $query = "select * from testimonies order by testimonyId asc";
                                $data = $db_connect -> query($query);
                                foreach ($data as $item) {
                                    ?>
                                    <tr>
                                        <td><a href="?manualId=<?=$item[0]?>" class="pencil">&#9998;</a></td>
                                        <td class="small-width"><?=$item[0]?></td>
                                        <td><?=$item[1]?></td>
                                        <td><?=$item[2]?></td>
                                        <td><?=$item[3]?></td>
                                        <td><?=$item[4]?></td>
                                    </tr>
                                    <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="right">
                    <h4>Ajouter un témoignage</h4>
                    <div class="formular">
                        <form action="" method="post">
                            <?php if (isset($_SESSION['message'])): ?>
                                <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                    <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                                <?php endforeach; ?>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>
                            <p class="lefter">Veuillez ajoutez le contenu du mode d'emploi.</p>
                            <input type="text" name="testifier" id="" placeholder="témoin"><br>
                            <input type="text" name="testimony" id="" placeholder="témoignage"><br>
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