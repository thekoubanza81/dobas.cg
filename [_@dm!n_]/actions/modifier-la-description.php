<?php
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminNotSuperAdmin();
    isAdminDefault();

    $descriptionText = "";

    if (isset($_POST)) {
        if (isset($_POST['submit'])) {
            if (empty($_POST['about-content'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le contenu !";
                header("location:modifier-la-description.php");
                exit();
            } else if (strlen($_POST['about-content']) < 290 || strlen($_POST['about-content']) > 8000) {
                $_SESSION['message']['failure'] = "Le contenu doit comporter entre 290 et 8000 caractères !";
                header("location:modifier-la-description.php");
                exit();
            } else {
                $content = $_POST['about-content'];
                $dateTime = date("y-m-d G:ia");
                $admin = $_SESSION['admin'] -> adminId;

                $query = "insert into about values (null, '$content', '$dateTime', '$admin')";
                $execute = $db_connect -> query($query);

                $_SESSION['message']['success'] = "Informations enregistrées avec succèss !";
                header("location:modifier-la-description.php");
                exit();
            }
        }
    }

    if (isset($_POST)) {
        if (isset($_GET['aboutId']) && isset($_POST['update'])) {
            if (empty($_POST['about-content'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le contenu !";
                header("location:modifier-la-description.php");
                exit();
            } else if (strlen($_POST['about-content']) < 1500 || strlen($_POST['about-content']) > 8000) {
                $_SESSION['message']['failure'] = "Le contenu doit comporter entre 500 et 4000 caractères !";
                header("location:modifier-la-description.php");
                exit();
            } else {
                $content = $_POST['about-content'];
                $dateTime = date("y-m-d G:ia");
                $admin = $_SESSION['admin'] -> adminId;
                $aboutId = $_GET['aboutId'];

                $query = "update about set aboutContent = '$content' where aboutId = '$aboutId'";
                $execute = $db_connect -> query($query);

                $_SESSION['message']['success'] = "Informations modifiées avec succèss !";
                header("location:modifier-la-description.php");
                exit();
            }
        }
    }

    if (isset($_POST)) {
        if (isset($_GET['aboutId']) && isset($_POST['delete'])) {
            $query = "delete from about where aboutId = '$aboutId'";
            $execute = $db_connect -> query($query);

            $_SESSION['message']['success'] = "Informations supprimées avec succèss !";
            header("location:modifier-la-description.php");
            exit();
        }
    }

    if (isset($_GET['aboutId'])) {
        $aboutId = $_GET['aboutId'];
        $query = mysqli_query($db_connect, "select * from about where aboutId = '$aboutId'");
        while($data = mysqli_fetch_array($query)) {
            $descriptionText = $data['aboutContent'];
        }
    }
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Ajouter une description | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <div class="flex">
                <div class="left">
                    <h4>Description enregistrée</h4>
                    <table>
                        <thead>
                            <th>Action</th>
                            <th class="small-width">Id</th>
                            <th>Contenu</th>
                            <th>Date et heure d'enregistrement</th>
                            <th>Ecrit par (admin N°)</th>
                        </thead>
                        <tbody>
                            <?php
                                $query = "select * from about";
                                $data = $db_connect -> query($query);
                                foreach ($data as $item) {
                                    ?>
                                    <tr>
                                        <td><a href="?aboutId=<?=$item[0]?>" class="pencil">&#9998;</a></td>
                                        <td class="small-width"><?=$item[0]?></td>
                                        <td><?=$item[1]?></td>
                                        <td><?=$item[2]?></td>
                                        <td><?=$item[3]?></td>
                                    </tr>
                                    <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="right">
                    <h4>Ajouter une description</h4>
                    <div class="formular">
                        <form action="" method="post">
                            <?php if (isset($_SESSION['message'])): ?>
                                <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                    <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                                <?php endforeach; ?>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>
                            <p class="lefter">Veuillez renseigner ci-dessous les informations de la Direction d'Orientation des Bourses et Aides Scolaires.</p>
                            <textarea name="about-content" id=""  cols="30" value="<?=$descriptionText?>" rows="10" placeholder="veuillez ajouter la description"></textarea>
                            <input type="text" name="about-content" value="<?=$descriptionText?>" id="" placeholder="veuillez ajouter la description">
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