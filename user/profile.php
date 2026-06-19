<?php
    session_start();
    require('@@db-connect.php');
    require('functions.php');
    isUserConnected();
    autoConnect();

    $username = $_SESSION['user'] -> userName;
    $phoneNumber = 0 . $_SESSION['user'] -> userPhoneNumber;
    $email = $_SESSION['user'] -> userEmailAddress;
    
    if (isset($_POST)) {
        if (isset($_POST['update-infos'])) {
            if (empty($_POST['username'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le nom d'utilisateur !";
                header("location:profile.php");
                exit();
            } else if (!preg_match("#^[a-z0-9_]+$#", $_POST['username'])) {
                $_SESSION['message']['failure'] = "Le nom d'utilisateur ne doit comporter que des lettres alphanumériques minuscules, des chiffres et un underscore ( _ ) et sans espace !";
                header("location:profile.php");
                exit();
            } else if (strlen($_POST['username']) < 8 || strlen($_POST['username']) > 20) {
                $_SESSION['message']['failure'] = "Le nom d'utilisateur doit contenir entre 8 et 20 caractères !";
                header("location:profile.php");
                exit();
            } else if (empty($_POST['phone-number'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le numéro de téléphone !";
                header("location:profile.php");
                exit();
            } else if (!preg_match("#^[0-9]+$#", $_POST['phone-number'])) {
                $_SESSION['message']['failure'] = "Le numéro de téléphone ne doit comporter que des chiffres";
                header("location:profile.php");
                exit();
            } else if (strlen($_POST['phone-number']) < 9 || strlen($_POST['phone-number']) > 9) {
                $_SESSION['message']['failure'] = "Le numéro de téléphone que vous avez renseigné est invalide !";
                header("location:profile.php");
                exit();
            } else if (empty($_POST['email'])) {
                $_SESSION['message']['failure'] = "L'adresse mail que vous avez renseigner votre adresse mail !";
                header("location:profile.php");
                exit();
            } else if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                $_SESSION['message']['failure'] = "L'adresse mail que vous avez renseigné est invalide !";
                header("location:profile.php");
                exit();
            } else if (strlen($_POST['email']) < 8 || strlen($_POST['email']) > 40) {
                $_SESSION['message']['failure'] = "L'adresse mail doit contenir entre 8 et 40 caractères !";
                header("location:profile.php");
                exit();
            } else if (empty($_POST['confirmation-password'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le mot de passe !";
                header("location:profile.php");
                exit();
            } else if (strlen($_POST['confirmation-password']) < 8 || strlen($_POST['actual-password']) > 16) {
                $_SESSION['message']['failure'] = "Le mot de passe doit contenir entre 8 et 16 caractères !";
                header("location:profile.php");
                exit();
            } else {
                // if ($_POST['password'] == $_GET['user']->userPassword) {
                if (password_verify($_POST['confirmation-password'], $_SESSION['user'] -> userPassword)) {
                        $username = $_POST['username'];
                        $phoneNumber = $_POST['phone-number'];
                        $email = $_POST['email'];

                        $query = "update users set userName = '$username', userPhoneNumber = '$phoneNumber', userEmailAddress = '$email' where userId = '".$_SESSION['user'] -> userId."'";
                        $db_connect -> exec($query);
                        
                        $_SESSION['message']['success'] = "Informations modifiées avec succès !";
                        header("location:profile.php");
                        exit();
                    } else {
                    $_SESSION['message']['failure'] = "Le mot de passe ne correspond pas !";
                    header("location:profile.php");
                    exit();
                }
            }
        }
    }

    if(isset($_POST)) {
        if(isset($_POST['update-password'])) {
            if (password_verify($_POST['actual-password'], $_SESSION['user'] -> userPassword)) {
            // if ($_POST['actual-password'] == $_SESSION['user'] -> userPassword) {
                if (empty($_POST['new-password']) || empty($_POST['confirm-new-password'])) {
                    $_SESSION['message']['failure'] = "Veuillez renseigner le mot de passe !";
                    header("location:profile.php");
                    exit();
                } else if (strlen($_POST['new-password']) < 8 || strlen($_POST['new-password']) > 16 || strlen($_POST['confirm-new-password']) < 8 || strlen($_POST['confirm-new-password']) > 16) {
                    $_SESSION['message']['failure'] = "Le mot de passe doit contenir entre 8 et 16 caractères !";
                    header("location:profile.php");
                    exit();
                } else if ($_POST['new-password'] != $_POST['confirm-new-password']) {
                    $_SESSION['message']['failure'] = "Les mots de passe ne correspondent pas !";
                    header("location:profile.php");
                    exit();
                } else {
                    $newPassword = password_hash($_POST['confirm-new-password'], PASSWORD_BCRYPT);

                    $query = "update users set userPassword = '$newPassword' where userId = '".$_SESSION['user'] -> userId."'";
                    $db_connect -> exec($query);
                    
                    $_SESSION['message']['success'] = "Mot de passe modifié avec succès !";
                    header("location:profile.php");
                    exit();
                }
            } else {
                $_SESSION['message']['failure'] = "L'ancien mot de passe ne correspont pas !";
                header("location:profile.php");
                exit();
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html'); ?>
        <title>Profil | userPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
    <?php require('./program-files/code/html/header.html'); ?>
        <section class="user-main index">
            <h4>Modifier vos informations</h4>
            <div class="flex">
                <div class="left">
                    <h6><center>Informations personnelles</center></h6>
                    <div class="formular">
                        <form action="" method="post">
                            <?php if (isset($_SESSION['message'])): ?>
                                <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                    <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                                <?php endforeach; ?>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>
                            <input type="text" name="username" id="" value="<?=$username?>" placeholder="nom d'utilisateur"><br>
                            <input type="tel" name="phone-number" id="" value="<?=$phoneNumber?>" placeholder="numéro de téléphone"><br>
                            <input type="email" name="email" id="" value="<?=$email?>" placeholder="adresse mail"><br>
                            <input type="password" name="confirmation-password" id="" placeholder="nouveau mot de passe"><br>
                            <input type="submit" name="update-infos" value="Enregistrer">
                        </form>
                    </div>
                </div>
                <div class="right">
                    <h6><center>Mot de passe</center></h6>
                    <div class="formular">
                        <form action="" method="post">
                            <?php if (isset($_SESSION['message'])): ?>
                                <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                    <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                                <?php endforeach; ?>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>
                            <input type="password" name="actual-password" id="" placeholder="ancien mot de passe"><br>
                            <input type="password" name="new-password" id="" placeholder="nouveau mot de passe"><br>
                            <input type="password" name="confirm-new-password" id="" placeholder="confirmez le nouveau mot de passe"><br>
                            <input type="submit" name="update-password" value="Enregistrer">
                            <p>Mot de passe oublié ? <a href="">Réinitialiser le mot de passe.</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </body>
</html>