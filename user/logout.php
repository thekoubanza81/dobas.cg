<?php
    require('@@db-connect.php');
    require('functions.php');
    session_start();
    isUserConnected();
    if (isset($_POST)) {
        if (isset($_POST['cancel'])) {
            header("location:http://localhost/dobas.cg/user/");
        } else if (isset($_POST['logout'])) {
            unset($_SESSION['user']);
            $_SESSION['message']['success'] = 'Logged out sucessfully !';
            header("location:http://localhost/dobas.cg/login.php");
            exit();
        }
    }
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html') ?>
        <title>Déconnexion | userPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body class="logout">
        <section class="user-main logout">
            <form action="" method="post" class="logout-box">
                <h5>Etes-vous sûr de vouloir vous déconnecter ?</h5>
                <div>
                    <input type="submit" name="cancel" value="Annuler">
                    <input type="submit" name="logout" value="Se déconnecter">
                </div>
            </form>

        </section>
    </body>
</html>