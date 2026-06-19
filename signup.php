<?php
    session_start();

    require ('@db-connect.php');
    require ('functions.php');

    if (!empty($_POST)) {
        $errors = [];

        // Vérification du nom d'utilisateur
        if (empty($_POST['username'])) {
            // Le nom d'utilisateur ne doit pas être vide
            // $errors['username']
            $_SESSION['message']['failure'] = "Veuillez renseigner le nom d'utilisateur !";
            header("location:signup.php?erreur");
            exit();
        } else if (!preg_match("#^[a-z0-9_]+$#", $_POST['username'])) {
            // Les caractères autorisés dans le nom d'utilisateur
            $_SESSION['message']['failure'] = "Le nom d'utilisateur ne doit comporter que des lettres alphanumériques minuscules, des chiffres et un underscore ( _ ) et sans espace !";
            header("location:signup.php?erreur");
            exit();
        } else if (strlen($_POST['username']) < 8 || strlen($_POST['username']) > 40) {
            // Le nombre de caractères dans le nom d'utilisateur
            $_SESSION['message']['failure'] = "Le nom d'utilisateur doit contenir entre 8 et 20 caractères !";
            header("location:signup.php?erreur");
            exit();
        }
        
        // Vérification du numéro de téléphone
        else if (empty($_POST['phone-number'])) {
            // Le numéro de téléphone ne doit pas être vide
            // $errors['phone-number']
            $_SESSION['message']['failure'] = "Veuillez renseigner le numéro de téléphone !";
            header("location:signup.php?erreur");
            exit();
        } else if (!preg_match("#^[0-9]+$#", $_POST['phone-number'])) {
            // Les caractères autorisés dans le numéro de téléphone
            $_SESSION['message']['failure'] = "Le numéro de téléphone ne doit comporter que des chiffres";
            header("location:signup.php?erreur");
            exit();
        } else if (strlen($_POST['phone-number']) < 9 || strlen($_POST['phone-number']) > 9) {
            // Le nombre de caractères autorisés dans le numéro de téléphone
            $_SESSION['message']['failure'] = "Le numéro de téléphone que vous avez renseigné est invalide !";
            header("location:signup.php?erreur");
            exit();
        } 

        // Vérification de l'adresse mail
        else if (empty($_POST['email'])) {
            // L'adresse mail ne doit pas être vide
            // $errors['email']
            $_SESSION['message']['failure'] = "L'adresse mail que vous avez renseigner votre adresse mail !";
            header("location:signup.php?erreur");
            exit();
        } else if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            // Filtrage de l'adresse mail
            $_SESSION['message']['failure'] = "L'adresse mail que vous avez renseigné est invalide !";
            header("location:signup.php?erreur");
            exit();
        } else if (strlen($_POST['email']) < 8 || strlen($_POST['email']) > 40) {
            // Le nombre de caractères autorisés dans l'adresse mail
            $_SESSION['message']['failure'] = "L'adresse mail doit contenir entre 8 et 40 caractères !";
            header("location:signup.php?erreur");
            exit();
        }

        // Vérification du mot de passe
        else if (empty($_POST['password']) || empty($_POST['confirm-password'])) {
            // Le mot de passe ne doit pas être vide
            // $errors['password']
            $_SESSION['message']['failure'] = "Veuillez renseigner le mot de passe !";
            header("location:signup.php?erreur");
            exit();
        } else if (strlen($_POST['password']) < 8 || strlen($_POST['password']) > 16 || strlen($_POST['confirm-password']) < 8 || strlen($_POST['confirm-password']) > 16) {
            // Le nombre de caractères autorisés dans le mot de passe
            $_SESSION['message']['failure'] = "Le mot de passe doit contenir entre 8 et 16 caractères !";
            header("location:signup.php?erreur");
            exit();
        } else if ($_POST['password'] != $_POST['confirm-password']) {
            // Les mots de passe doivent être identiques
            $_SESSION['message']['failure'] = "Les deux mots de passe doivent être identiques !";
            header("location:signup.php?erreur");
            exit();
        }
        
        // Accepter les termes et conditions
        else if (!isset($_POST['accept-terms']) && $_POST['accept-terms'] !== 'yes') {
            // $errors['accept-terms']
            $_SESSION['message']['failure'] = "Vous devez lire et accepter les termes et conditions !";
            header("location:signup.php?erreur");
            exit();
        }

        // Accepter les politiques de confidentialités
        else if (empty($_POST['accept-politics']) && $_POST['accept-politics'] !== 'yes') {
            // $errors['accept-politics']
            $_SESSION['message']['failure'] = "Vous devez lire et accepter les politiques de confidentialités !";
            header("location:signup.php?erreur");
            exit();
        }
        
        // Si toutes les conditions sont respectées
        else {
            // Vérification de la disponibilité du nom d'utilisateur
            $query = "select * from users where userName = ?";
            $data = $db_connect -> prepare($query);
            $data -> execute([$_POST['username']]);
            if ($data -> fetch()) {
                $_SESSION['message']['failure'] = "Le nom d'utilisateur que vous avez saisis existe déjà !";
                header("location:signup.php?erreur");
                exit();
            }

            // Vérification de la disponibilité de l'adresse mail
            $query = "select * from users where userEmailAddress = ?";
            $data = $db_connect -> prepare($query);
            $data -> execute([$_POST['email']]);
            if ($data -> fetch()) {
                // $errors['email']
                $_SESSION['message']['failure'] = "L'adresse mail que vous avez saisis existe déjà !";
                header("location:signup.php?erreur");
                exit();
            }
        }

        $accountCreationDate = "";
        $accountCreationTime = "";

        if (empty($errors)) {
            
            $username = $_POST['username'];
            $phone_number = $_POST['phone-number'];
            $email = $_POST['email'];
            $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $confirmationToken = generateToken(50);
            date_default_timezone_set("Africa/Brazzaville");
            $accountCreationDate = date("y/m/d");
            $accountCreationTime = date("G:i");
            $accountStatus = 'Actif';
            $accountStatusChange = date("y-m-d G:ia");

            $query = "insert into users values (null, '$username', '$phone_number', '$email', '$password', '', '', '', '', '', '$accountCreationDate', '$accountCreationTime', '$accountStatus', '$accountStatusChange')";
            $db_connect -> exec($query);
            $userId = $db_connect -> lastInsertId();

            $mail = $_POST["email"];
            $mailSubject = "confirmation de compte";
            $mailMessage = "Veuillez vérifier votre compte DOBAS en cliquant sur le lien ci-dessous :\n\nhttp://localhost/dobas.cg/confirm.php?id=$userId&token=$confirmationToken";
            mail($mail, $mailSubject, $mailMessage);

            $_SESSION['message']['success'] = "Votre compte a été créé avec succès !";
            header("location:login.php?enregistrement-reussi");
            exit();
        } else {
            $_SESSION['message']['failure'] = "Informations invalides !";
            exit();
        }
    }
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html'); ?>
        <title>Inscription | Direction d'Orientation des Bourses et Aides Scolaires</title>
        <script defer src="./program-files/code/js/validate-signup.js"></script>
    </head>
    <body>
    <?php require('./program-files/code/html/header.html'); ?>
        <section class="main signup-main">
            <h4>Inscription</h4>
            <div class="form-page-content">
                <div class="image">
                    <img src="./program-files/images/other/signup-image.png" alt="" class="img">
                </div>

                <div class="form">
                    <form action="" method="post">
                        <?php if (isset($_SESSION['message'])): ?>
                            <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                            <?php endforeach; ?>
                            <?php unset($_SESSION['message']); ?>
                        <?php endif; ?>
                        <p class="lefter">Veuillez renseigner vos informations en remplissant le formulaire ci-dessous.</p>
                        <input type="text" name="username" id="username" placeholder="nom d'utilisateur *"><br>
                        <input type="tel" name="phone-number" id="phone-number" placeholder="telephone *" minlength="9" maxlength="9"></input><br>
                        <input type="email" name="email" id="email" placeholder="adresse mail *"><br>
                        <input type="password" name="password" id="password" placeholder="mot de passe **">
                        <!-- <div class="lefter advice">
                            <p>
                                Pour un mot de passe plus sécurisé, nous vous suggérons d'inclure : <br>
                                - entre 8 et 16 caractères (obligatoire); <br>
                                - des lettres majuscules; <br>
                                - des lettres minuscules; <br>
                                - des chiffres; <br>
                                - des caractères spéciaux (@, #, $, €, _, &, ...).
                            </p>
                        </div> -->
                        <input type="password" name="confirm-password" id="confirm-password" placeholder="confirmez le mot de passe **"><br>
                        <div class="lefter advice">
                            <p>En soumettant ce formulaire, j'atteste que j'ai lu et accepté :</p>
                            <input type="checkbox" name="accept-terms" value="yes" id=""> les <a href="termes-et-conditions.php">termes et conditions</a>.<br><br>
                            <input type="checkbox" name="accept-politics" value="yes" id=""> les <a href="politiques-de-confidentialite .php">politiques de confidentialité</a>.<br>
                        </div>
                        <div class="lefter advice">
                            <p>* &nbsp;&nbsp;: Champs obligatoires.</p>
                            <!-- <p>** : Les deux mots de passe doivent être identiques.</p> -->
                        </div>
                        <input type="submit" name="submit" value="S'inscrire"> <!-- <input type="reset" value="Réinitialiser"> -->
                    </form>
                    <p>J'ai déjà un compte, <a href="login.php">se connecter</a>.</p>
                </div>
            </div>
          
        </section>
    <?php require('./program-files/code/html/footer.html'); ?>
    </body>
</html>