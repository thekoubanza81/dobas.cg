<?php
    require ('@db-connect.php');
    require ('functions.php');
    
    session_start();
    // autoConnect();
    if (!empty($_POST) && !empty($_POST['username']) && !empty($_POST['password'])) {
        $query = "select * from users where (userName = :username or userEmailAddress = :username) and accountStatus != 'Inactif'";
        $data = $db_connect -> prepare($query);
        $data -> execute(['username' => $_POST['username']]);
        $user = $data -> fetch();
        if ($user && password_verify($_POST['password'], $user->userPassword)) {
        // if ($user && $_POST['password'] == $user->userPassword) {
            $_SESSION['user'] = $user;
            if (isset($_POST['remember-me'])) {
                $rememberToken = generateToken(50);

                $query = "update users set rememberToken = '$rememberToken' where userId = '$user->userId'";
                $data = $db_connect -> exec($query);

                date_default_timezone_set("Africa/Brazzaville");
                setcookie("remember-me", $user->userId . "::" . $rememberToken . sha1($user->userId . "DOBAS"), time() + 60 * 60 * 24 * 2);
            }
            header("location:http://localhost/dobas.cg/user/");
            exit();
        } else {
            $_SESSION['message']['failure'] = "Nom d'utilisateur ou mot de passe invalide !";
        }
    }
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html'); ?>
        <title>Connexion | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
    <?php require('./program-files/code/html/header.html'); ?>
        <section class="main signup-main">
            <h4>Connexion</h4>
            <div class="form-page-content">
                <div class="image">
                    <img src="./program-files/images/other/login-image.png" alt="" class="img">
                </div>
            
                <div class="form">
                    <form action="" method="post">
                        <?php if (isset($_SESSION['message'])): ?>
                            <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                            <?php endforeach; ?>
                            <?php unset($_SESSION['message']); ?>
                        <?php endif; ?>
                        <!-- <p class="form-message failure"><span>Votre compte a été enregistré avec succès !</span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p> -->
                        <p class="lefter">Veuillez vous connecter en remplissant vos informations dans le formulaire ci-dessous.</p>
                        <input type="text" name="username" id="" placeholder="nom d'utilisateur ou adresse mail *" minlength="8" maxlength="40" required><br>
                        <input type="password" name="password" id="password" placeholder="mot de passe *" minlength="8" maxlength="16" required>
                        <div class="lefter advice">
                            <label for="password">
                                <input type="checkbox" name="remember-me" value="yes" id=""> Se souvenir de moi<br><br>
                            </label>
                        </div>
                        <div class="lefter advice">
                            <p>* &nbsp;&nbsp;: Champs obligatoires.</p>
                        </div>
                        <input type="submit" name="submit" value="Se connecter">
                    </form>
                    <p>
                        <a href="forgot-password.php">Mot de passe oublié ?</a> <!-- <br><br> -->
                        Je n'ai pas de compte, <a href="signup.php">s'enregistrer</a>.
                    </p>
                </div>
            </div>
        </section>
    <?php require('./program-files/code/html/footer.html'); ?>
    </body>
</html>