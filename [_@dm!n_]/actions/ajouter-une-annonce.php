<?php
    session_start();
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminNotSuperAdmin();
    isAdminDefault();

    $title = "";
    $content = "";
    $writingDate = "";
    $publicationDate = "";
    $deletingDate = "";
    $admin = $_SESSION['admin'] -> adminId;

    if (isset($_POST)) {
        if (isset($_POST['submit'])) {
            if (empty($_POST['announce-title'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le titre !";
                header("location:ajouter-une-annonce.php");
                exit();
            }
            // else if (!preg_match("#^[A-Za-z0-9éèà ]+$#", $_POST['announce-title'])) {
            //     $_SESSION['message']['failure'] = "Le titre que vous avez saisis est invalide !";
            //     header("location:ajouter-une-annonce.php");
            //     exit();
            // }
            else if (strlen($_POST['announce-title']) < 10 || strlen($_POST['announce-title']) > 60) {
                $_SESSION['message']['failure'] = "Le titre doit contenir entre 10 et 60 caractères !";
                header("location:ajouter-une-annonce.php");
                exit();
            }
            else if (empty($_POST['announce-content'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le contenu de l'announce !";
                header("location:ajouter-une-annonce.php");
                exit();
            }
            else if (strlen($_POST['announce-content']) < 100 || strlen($_POST['announce-content']) > 1000) {
                $_SESSION['message']['failure'] = "Le contenu de l'announce doit contenir au moins 100 caractères !";
                header("location:ajouter-une-annonce.php");
                exit();
            } else if (empty($_POST['announce-status'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le statut de l'annonce !";
                header("location:ajouter-une-annonce.php");
                exit();
            } else {
                    $title = $_POST['announce-title'];
                    $content = $_POST['announce-content'];
                    $writingDate = date("y-m-d G:ia");
                    $status = $_POST['announce-status'];
                    $admin = $_SESSION['admin'] -> adminId;

                    $query = "insert into announces values (null, '$title', '$content', '$writingDate', '$status', '$admin')";
                    $execute = $db_connect -> query($query);

                    $_SESSION['message']['success'] = "Informations enregistrées avec succèss !";
                    header("location:ajouter-une-annonce.php");
                    exit();
            }
        }
    }

    if (isset($_POST)) {
        if (isset($_GET['announceId']) && isset($_POST['update'])) {
            if (empty($_POST['announce-title'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le titre !";
                header("location:ajouter-une-annonce.php");
                exit();
            }
            // else if (!preg_match("#^[A-Za-z0-9éèà ]+$#", $_POST['announce-title'])) {
            //     $_SESSION['message']['failure'] = "Le titre que vous avez saisis est invalide !";
            //     header("location:ajouter-une-annonce.php");
            //     exit();
            // }
            else if (strlen($_POST['announce-title']) < 10 || strlen($_POST['announce-title']) > 60) {
                $_SESSION['message']['failure'] = "Le titre doit contenir entre 10 et 60 caractères !";
                header("location:ajouter-une-annonce.php");
                exit();
            }
            else if (empty($_POST['announce-content'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le contenu de l'announce !";
                header("location:ajouter-une-annonce.php");
                exit();
            }
            else if (strlen($_POST['announce-content']) < 100 || strlen($_POST['announce-content']) > 1000) {
                $_SESSION['message']['failure'] = "Le contenu de l'announce doit contenir au moins 100 caractères !";
                header("location:ajouter-une-annonce.php");
                exit();;
            } else if (empty($_POST['announce-status'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le statut de l'annonce !";
                header("location:ajouter-une-annonce.php");
                exit();
            } else {
                    $title = $_POST['announce-title'];
                    $content = $_POST['announce-content'];
                    $writingDate = date("y-m-d G:ia");
                    $status = $_POST['announce-status'];
                    $admin = $_SESSION['admin'] -> adminId;
                    $announceId = $_GET['announceId'];

                    $query = "update announces set announceTitle = '$title', announceContent = '$content',
                                                   announceStatus = '$status' where announceId = '$announceId'";
                    $execute = $db_connect -> query($query);

                    $_SESSION['message']['success'] = "Informations modifiées avec succèss !";
                    header("location:ajouter-une-annonce.php");
                    exit();
            }
        }
    }

    if (isset($_POST)) {
        if (isset($_GET['announceId']) && isset($_POST['delete'])) {
            $announceId = $_GET['announceId'];
            $query = "delete from announces where announceId = '$announceId'";
            $execute = $db_connect -> query($query);

            $_SESSION['message']['success'] = "Informations supprimées avec succèss !";
            header("location:ajouter-une-annonce.php");
            exit();
        }
    }

    if (isset($_GET['announceId'])) {
        $announceId = $_GET['announceId'];
        $query = mysqli_query($db_connect, "select * from announces where announceId = '$announceId'");
        while ($data = mysqli_fetch_array($query)) {
            $title = $data['announceTitle'];
            $content = $data['announceContent'];
            $writingDate = "";
            $status = $data['announceStatus'];
        }
    }
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Ajouter un announce | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <div class="flex">
                <div class="left">
                    <h4>Listes des annonces</h4>
                    <table>
                        <thead>
                            <th>Action</th>
                            <th class="small-width">Id</th>
                            <th>Photo</th>
                            <th>Titre</th>
                            <th>Contenu</th>
                            <th>Date et heure d'écriture</th>
                            <th>Statut</th>
                            <th>Rédigé par (admin N°)</th>
                        </thead>
                        <tbody>
                            <?php
                                $query = "select * from announces order by announceStatus asc";
                                $data = $db_connect -> query($query);
                                foreach ($data as $item) {
                                    ?>
                                    <tr>
                                        <td><a href="?announceId=<?=$item[0]?>" class="pencil">&#9998;</a></td>
                                        <td class="small-width"><?=$item[0]?></td>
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
                </div>
                <div class="right">
                    <h4 class="main-title">Ajouter un announce</h4>
                    <div class="formular">
                        <form action="" method="post">
                            <?php if (isset($_SESSION['message'])): ?>
                                <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                    <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                                <?php endforeach; ?>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>
                            <p class="lefter">Veuillez rentrer les informations relatives à l'announce en remplissant le formulaire ci-dessous.</p>
                            <!-- <input type="file" name="announce-cover" placeholder="veuillez sélectionner un fichier"><br> -->
                            <input type="text" name="announce-title" value="<?=$title?>" placeholder="titre de l'announce"><br>
                            <textarea name="announce-content" value="<?=$content?>" placeholder="contenu de l'announce"></textarea><br>
                            <select name="announce-status" id="">
                                <option value="" disabled hidden selected>status</option>
                                <option value="Activée">Activée</option>
                                <option value="Désactivée">Désactivée</option>
                            </select><br>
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