<?php
    session_start();
    require('@db-connect.php');
    require('functions.php');

    if (isset($_GET['userId']) && isset($_GET['resetToken'])) {
        $userId = $_GET['userId'];
        $token = $_GET['resetToken'];
        
        date_default_timezone_set("Africa/Brazzaville");
        $actualDateTime = date("y-m-d G:ia");;
        $query = "select * from users where userId = ? and resetToken = ? && lastReset > date_sub('$actualDateTime', interval 4 minute) && confirmationDateAndTime is not null";
        $data = $db_connect -> prepare($query);
        $data -> execute([$userId, $token]);
        $user = $data -> fetch();

        date_default_timezone_set("Africa/Brazzaville");
        $resetDateAndTime = date("y-m-d G:ia");
        if ($user) {
            if (!empty($_POST) && !empty($_POST['new-password']) || !empty($_POST['confirm-new-password'])) {
                if ($_POST['new-password'] == $_POST['confirm-new-password']) {
                    $newPassword = password_hash($_POST['confirm-new-password'], PASSWORD_BCRYPT);
                    $query = "update users set userPassword = ?, resetToken = null, lastReset = null where userId = ?";
                    $data = $db_connect -> prepare($query);
                    $data -> execute([$newPassword, $user->userId]);
    
                    $_SESSION['message']['success'] = "Mot de passe modifié avec succès !";
                    header("location:login.php");
                    exit();
                } else {
                    $_SESSION['message']['failure'] = "Mots de passe incorrects !";
                }
            } else {
                $_SESSION['message']['failure'] = "Veuillez remplir tous les champs !";
            }
        } else {
            $_SESSION['message']['failure'] = "Ce compte n'existe pas !";
            header("location:login.php");
            exit();
        }
    } else {
        $_SESSION['message']['failure'] = 'Ce lien n\'est pas valide !';
        header("location:login.php");
        exit();
    }    
?>

<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html'); ?>
        <title>adminLogin | Direction d'Orientation des Bourses et Aides Scolaires</title>
        <style>
            :root {
                --blue: #007aac;
                --black-bg: #121212;
                --light-grey : #e0e0e0;
                --medium-grey : #8a8a8a;
                --dark-grey : #424242;
            }

            ::-webkit-scrollbar {
                width: 4px;
            }

            ::-webkit-scrollbar-thumb {
                background-color: var(--blue);
                border-radius: 5px;
            }

            ::-webkit-scrollbar-track {
                background-color: transparent;
                border-radius: 5px;
            }

            * {
                user-select: none;
            }

            *::selection {
                color: white;
                background-color: var(--blue);
                /* color: var(--blue);
                background-color: white; */
            }

            body {
                font-family: sans-serif;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                background-color: whitesmoke;
            }

            .admin-login {
                min-height: 100vh;
                background-color: whitesmoke;
                display: flex;
                align-items: center;
                justify-content: center;
                /* display: flex; */
                /* flex-direction: column; */
                /* align-items: center; */
                /* justify-content: center; */
                /* padding: 60px; */
            }

            .admin-login form {
                background-color: white;
                border-radius: 10px;
                border: 2px solid #ddd;
                box-shadow: var(--box-shadow);
                padding: 2rem;
                text-align: center;
                width: 25rem;
                margin: 10px;
                box-shadow: 5px 5px 5px #ddd;
                /* text-align: center; */
                /* border: 1px solid black; */
                /* box-shadow: 3px 3px 10px var(--medium-grey);
                border-radius: 5px; */
            }

            h4 {
                font-size: 2rem;
                margin: 10px;
                color: var(--blue);
            }

            input[type=text],
            input[type=tel],
            input[type=email],
            input[type=password] {
                border: 0;
                padding: 10px 5px;
                border-bottom: 2px solid var(--medium-grey);
                width: 350px;
                margin: 15px;
            }

            input[type=submit],
            input[type=reset] {
                background-color: var(--blue);
                padding: 10px 25px;
                /* width: 50px; */
                border: none;
                border-radius: 5px;
                color: white;
                font-weight: bold;
                font-size: 1rem;
                margin: 10px 15px 0 15px;
                cursor: pointer;
                width: 90%;
            }

            input[type=submit]:active,
            input[type=reset]:active {
                transform: translate(1px, 1px);
            }

            a {
                text-decoration: none;
                color: var(--blue);
            }

            a:hover {
                text-decoration: underline;
            }

        </style>
    </head>
    <body>
        <section class="admin-login">
            <form action="" method="post">
                <?php if (isset($_SESSION['message'])): ?>
                    <?php foreach ($_SESSION['message'] as $type => $value): ?>
                        <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                    <?php endforeach; ?>
                    <?php unset($_SESSION['message']); ?>
                <?php endif; ?>
                <h4>Réinitialisation</h4>
                <!-- <p>Veuillez renseigner votre adresse mail</p> -->
                <input type="password" name="new-password" id="" placeholder="Veuillez renseigner votre nouveau mot de passe"><br>
                <input type="password" name="confirm-new-password" id="" placeholder="Veuillez confirmer votre mot de passe"><br>
                <input type="submit" name="submit" value="Envoyer">
            </form>
        </section>        
    </body>
</html>