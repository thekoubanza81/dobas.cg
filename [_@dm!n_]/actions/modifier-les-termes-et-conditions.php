<?php
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminNotSuperAdmin();
    isAdminDefault();

    if (isset($_POST)) {
        if (isset($_POST['submit'])) {
            if (empty($_POST['term-title'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le titre !";
                header("location:modifier-les-termes-et-conditions.php");
                exit();
            } else if (strlen($_POST['term-title']) < 4 || strlen($_POST['term-title']) > 80) {
                $_SESSION['message']['failure'] = "Le titre doit contenir entre 4 et 80 caractères !";
                header("location:modifier-les-termes-et-conditions.php");
                exit();
            } else if (empty($_POST['term-content'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le contenu !";
                header("location:modifier-les-termes-et-conditions.php");
                exit();
            } else if (strlen($_POST['term-content']) < 60 || strlen($_POST['term-content']) > 4000) {
                $_SESSION['message']['failure'] = "Le contenu doit contenir entre 60 et 80 caractères !";
                header("location:modifier-les-termes-et-conditions.php");
                exit();
            } else {
                $title = $_POST['term-title'];
                $content = $_POST['term-content'];
                date_default_timezone_set("Africa/Brazzaville");
                $dateTime = date("y-m-d G:ia");
                $admin = $_SESSION['admin'] -> adminId;

                $query = "insert into terms values(null, '$title', '$content', '$dateTime', '$admin')";
                $execute = $db_connect -> query($query);

                $_SESSION['message']['success'] = "Informations enregitrées avec succès !";
                header("location:modifier-les-termes-et-conditions.php");
                exit();
            }
        }
    }

    if (isset($_POST)) {
        if (isset($_GET['termId']) && isset($_POST['update'])) {
            if (empty($_POST['term-title'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le titre !";
                header("location:modifier-les-termes-et-conditions.php");
                exit();
            } else if (strlen($_POST['term-title']) < 4 || strlen($_POST['term-title']) > 80) {
                $_SESSION['message']['failure'] = "Le titre doit contenir entre 4 et 80 caractères !";
                header("location:modifier-les-termes-et-conditions.php");
                exit();
            } else if (empty($_POST['term-content'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le contenu !";
                header("location:modifier-les-termes-et-conditions.php");
                exit();
            } else if (strlen($_POST['term-content']) < 60 || strlen($_POST['term-content']) > 4000) {
                $_SESSION['message']['failure'] = "Le contenu doit contenir entre 60 et 80 caractères !";
                header("location:modifier-les-termes-et-conditions.php");
                exit();
            } else {
                $title = $_POST['term-title'];
                $content = $_POST['term-content'];
                $termId = $_GET['termId'];

                $query = "update terms set termTitle = '$title', termContent = '$content' where termId = '$termId'";
                $execute = $db_connect -> query($query);

                $_SESSION['message']['success'] = "Informations modifiées avec succès !";
                header("location:modifier-les-termes-et-conditions.php");
                exit();
            }
        }
    }

    if (isset($_POST)) {
        if (isset($_GET['termId']) && isset($_POST['delete'])) {
            $termId = $_GET['termId'];
            $query = "delete from terms where termId = '$termId'";
            $execute = $db_connect -> query($query);

            $_SESSION['message']['success'] = "Informations supprimées avec succès !";
            header("location:modifier-les-termes-et-conditions.php");
            exit();
        }
    }

    if (isset($_GET['termId'])) {
        $termId = $_GET['termId'];
        $query = mysqli_query($db_connect, "select * from terms where termId = '$termId'");
        while ($data = mysqli_fetch_array($query)) {
            $title = $data['termTitle'];
            $content = $data['termContent'];
        }
    }
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Termes et conditions | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <h4 class="main-title">Termes et conditions</h4>
            <div class="flex">
                <div class="left">
                    <h4>Termes enregistrés</h4>
                    <table>
                        <thead>
                            <th>Action</th>
                            <th>Id</th>
                            <th>Titre</th>
                            <th>Contenu</th>
                            <th>Ecrit le</th>
                            <th>Ecrit par l'admin N°</th>
                            <!-- <th></th>
                            <th></th> -->
                        </thead>
                        <tbody>
                            <?php
                                $query = "select * from terms order by termId asc";
                                $data = $db_connect -> query($query);
                                foreach ($data as $item) {
                                    ?>
                                    <tr>
                                        <td><a href="?termId=<?=$item[0]?>" class="pencil">&#9998;</a></td>
                                        <td><?=$item[0]?></td>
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
                    <h4>Ajouter un terme</h4>
                    <div class="formular">
                        <form action="" method="post">
                            <?php if (isset($_SESSION['message'])): ?>
                                <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                    <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                                <?php endforeach; ?>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>
                            <p class="lefter">Veuillez renseigner ci-dessous les informations de la Direction d'Orientation des Bourses et Aides Scolaires.</p>
                            <input type="text" name="term-title" value="<?=$title?>" id="" placeholder="titre du paragraphe">
                            <input type="text" name="term-content" value="<?=$content?>" id="" placeholder="contenu du paragraphe">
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