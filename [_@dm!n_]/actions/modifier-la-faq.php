<?php
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminNotSuperAdmin();
    isAdminDefault();

    $question = "";
    $answer = "";

    if (isset($_POST)) {
        if (isset($_POST['submit'])) {
            if (empty($_POST['question'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner la question !";
                header("location:modifier-la-faq.php");
                exit();
            } else if (strlen($_POST['question']) < 8 || strlen($_POST['question']) > 200) {
                $_SESSION['message']['failure'] = "La question doit comporter entre 8 et 60 caractères !";
                header("location:modifier-la-faq.php");
                exit();
            } else if (empty($_POST['answer'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner la réponse !";
                header("location:modifier-la-faq.php");
                exit();
            } else if (strlen($_POST['answer']) < 8 || strlen($_POST['answer']) > 800) {
                $_SESSION['message']['failure'] = "La réponse doit comporter entre 8 et 800 caractères !";
                header("location:modifier-la-faq.php");
                exit();
            } else {
                $question = $_POST['question'];
                $answer = $_POST['answer'];
                $dateTime = date("y-m-d G:ia");
                $admin = $_SESSION['admin'] -> adminId;

                $query = "insert into faq values (null, '$question', '$answer', '$dateTime', '$admin')";
                $execute = $db_connect -> query($query);
                
                $_SESSION['message']['success'] = "Informations enregistrées avec succèss !";
                header("location:modifier-la-faq.php");
                exit();
            }
        }
    }

    if (isset($_POST)) {
        if (isset($_GET['faqId']) && isset($_POST['update'])) {
            if (empty($_POST['question'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner la question !";
                header("location:modifier-la-faq.php");
                exit();
            } else if (strlen($_POST['question']) < 8 || strlen($_POST['question']) > 200) {
                $_SESSION['message']['failure'] = "La question doit comporter entre 8 et 60 caractères !";
                header("location:modifier-la-faq.php");
                exit();
            } else if (empty($_POST['answer'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner la réponse !";
                header("location:modifier-la-faq.php");
                exit();
            } else if (strlen($_POST['answer']) < 8 || strlen($_POST['answer']) > 800) {
                $_SESSION['message']['failure'] = "La réponse doit comporter entre 8 et 800 caractères !";
                header("location:modifier-la-faq.php");
                exit();
            } else {
                $question = $_POST['question'];
                $answer = $_POST['answer'];
                $dateTime = date("y-m-d G:ia");
                $admin = $_SESSION['admin'] -> adminId;
                $faqId = $_GET['faqId'];

                $query = "update faq set faqQuestion = '$question', faqAnswer = '$answer' where faqId = '$faqId'";
                $execute =$db_connect -> query($query);
                
                $_SESSION['message']['success'] = "Informations modifées avec succèss !";
                header("location:modifier-la-faq.php");
                exit();
            }            
        }
    }

    if (isset($_POST)) {
        if (isset($_GET['faqId']) && isset($_POST['delete'])) {
            $faqId = $_GET['faqId'];
            $query = "delete from faq where faqId = '$faqId'";
            $execute = $db_connect -> query($query);

            $_SESSION['message']['success'] = "Informations supprimées avec succèss !";
            header("location:modifier-la-faq.php");
            exit();
        }
    }

    if (isset($_GET['faqId'])) {
        $faqId = $_GET['faqId'];
        $query = mysqli_query($db_connect, "select * from faq where faqId = '$faqId'");
        while ($data = mysqli_fetch_array($query)) {
            $question = $data['faqQuestion'];
            $answer = $data['faqAnswer'];
        }
    }
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Modifier la FAQ | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <div class="flex">
                <div class="left">
                    <h4>Listes des questions-réponses</h4>
                    <table>
                        <thead>
                            <th>Action</th>
                            <th class="small-width">Id</th>
                            <th>Question</th>
                            <th>Réponse</th>
                            <th>Ajouté le</th>
                            <th>Par (admin N°)</th>
                        </thead>
                        <tbody>
                            <?php
                                $query = "select * from faq order by faqDateTime asc";
                                $data = $db_connect -> query($query);
                                foreach ($data as $item) {
                                    ?>
                                    <tr>
                                        <td><a href="?faqId=<?=$item[0]?>" class="pencil">&#9998;</a></td>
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
                    <h4>Ajouter un question-réponse</h4>
                    <div class="formular">
                        <form action="" method="post">
                            <?php if (isset($_SESSION['message'])): ?>
                                <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                    <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                                <?php endforeach; ?>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>
                            <p class="lefter">Veuillez ajoutez une question et une réponse.</p>
                            <input type="text" name="question" id="" value="<?=$question?>" placeholder="Ex : Q : Comment créer un compte DOBAS ?"><br>
                            <!-- <input type="text" name="" id="" placeholder="R : Pour créer un compte dobas, rendez-vous sur la page 'Inscription' et remplissez les champs."><br> -->
                            <!-- <textarea name="answer" id="" cols="30" rows="10" value="<?=$answer?>" placeholder="Ex : R : Pour créer un compte DOBAS, rendez-vous sur la page 'Inscription' et remplissez les champs obligatoires."></textarea> -->
                            <input type="text" name="answer" value="<?=$answer?>" class="big-input" id="">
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