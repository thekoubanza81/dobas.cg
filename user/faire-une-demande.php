<?php
    session_start();
    require('@@db-connect.php');
    require('functions.php');
    isUserConnected();
    autoConnect();
    
    if (isset($_POST)) {
        if (isset($_POST['send'])) {
            if (empty($_POST['demand-subject'])) {
                $_SESSION['message']['failure'] = "Veuillez préciser le sujet de votre demande !";
                header("location:faire-une-demande.php");
                exit();
            } else if (empty($_POST['dobas-code'])) {
                $_SESSION['message']['failure'] = "Veuillez préciser votre code de boursier dobas !";
                header("location:faire-une-demande.php");
                exit();
            } else if (strlen($_POST['dobas-code']) != 13) {
                $_SESSION['message']['failure'] = "Code invalide ! Veuillez l'écrire comme suit : DOBAS-23-0000 !";
                header("location:faire-une-demande.php");
                exit();
            } else if (empty($_POST['demand-content'])) {
                $_SESSION['message']['failure'] = "Veuillez justifier votre demande !";
                header("location:faire-une-demande.php");
                exit();
            } else if (strlen($_POST['demand-content']) < 30 || strlen($_POST['demand-content']) > 500) {
                $_SESSION['message']['failure'] = "Le contenu de la justification de la demande doit contenir entre 30 et 500 caractères !";
                header("location:faire-une-demande.php");
                exit();
            } else {
                $dobasCode = $_POST['dobas-code'];
                $query = "select * from scholarship_students where dobasCode = '$dobasCode'";
                $data = $db_connect -> query($query);
                $num = 0;
                foreach ($data as $item) {
                    $num++;
                }
                if ($num > 0) {
                    $subject = $_POST['demand-subject'];
                    $justification = $_POST['demand-content'];
                    $userId = $_SESSION['user'] -> userId;
                    date_default_timezone_set("Africa/Brazzaville");
                    $dateTime = date("y-m-d G:ia");
                    $status = "En cours de traitement";
                    $userId = $_SESSION['user'] -> userId;

                    $query = "insert into demands values (null, '$subject', '$dobasCode', '$justification', '$userId', '$dateTime', '$status', null)";
                    $db_connect -> exec($query);
                    $query = "insert into messages values (null, '4', '$userId', 'Demande soumise avec succès !', 'Votre '$subject' a été soumise. Vous allez recevoir les informations sur le statut de votre demande dans les prochains jours.', '$dateTime')";
                    $db_connect -> exec($query);

                    $_SESSION['message']['success'] = "Demande envoyée avec succès !";
                    header("location:faire-une-demande.php");
                    exit();
                } else {
                    $_SESSION['message']['failure'] = "Le code que vous avez entré n'existe pas !";
                    header("location:faire-une-demande.php");
                    exit();
                }
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html'); ?>
        <title>Faire une demande | userPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
    <?php require('./program-files/code/html/header.html'); ?>
        <section class="user-main demand">
            <h4>Faire une demande</h4>
            <div class="formular">
                <form action="" method="post">
                    <?php if (isset($_SESSION['message'])): ?>
                        <?php foreach ($_SESSION['message'] as $type => $value): ?>
                            <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                        <?php endforeach; ?>
                        <?php unset($_SESSION['message']); ?>
                    <?php endif; ?>
                    <input type="text" name="demand-subject" id="" placeholder="sujet de la demande">
                    <?php date_default_timezone_set("Africa/Brazzaville") ?>
                    <input type="text" name="dobas-code" id="" value="DOBAS-<?=date("Y")?>-0000" minlength="13" maxlength="13" placeholder="votre code de boursier dobas (DOBAS-??-????)"><br>
                    <textarea name="demand-content" id="" cols="30" rows="10" placeholder="veuillez justifier votre demande"></textarea>
                    <div class="lefter advice">
                        <p>Avant d'envoyer votre demande, sachez que vous devez être un étudiant boursier pour faire une quelconque demande. C'est pourquoi il vous est demandé d'insérer votre matricule DOBAS. Le matricule est donné à tous les étudiants boursiers.</p>
                    </div>
                    <!-- <input type="submit" name="send" value="Envoyer"> -->
                    <button type="submit" name="send">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-send-plus" viewBox="0 0 16 16">
                            <path d="M15.964.686a.5.5 0 0 0-.65-.65L.767 5.855a.75.75 0 0 0-.124 1.329l4.995 3.178 1.531 2.406a.5.5 0 0 0 .844-.536L6.637 10.07l7.494-7.494-1.895 4.738a.5.5 0 1 0 .928.372zm-2.54 1.183L5.93 9.363 1.591 6.602z"/>
                            <path d="M16 12.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0m-3.5-2a.5.5 0 0 0-.5.5v1h-1a.5.5 0 0 0 0 1h1v1a.5.5 0 0 0 1 0v-1h1a.5.5 0 0 0 0-1h-1v-1a.5.5 0 0 0-.5-.5"/>
                        </svg> Envoyer
                    </button>
                </form>
            </div>
        </section>
    </body>
</html>