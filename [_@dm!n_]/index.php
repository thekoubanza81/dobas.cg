<?php
    // require('@@db-connect.php');
    $db_connect = new PDO('mysql:host=localhost; dbname=dobas;', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
    ]);
    require('functions.php');

    session_start();
    if (isset($_POST)) {
        if(isset($_POST['login'])) {
            if (empty($_POST['username']) || empty($_POST['password'])) {
                $_SESSION['message']['failure'] = "Nom d'utilisateur ou mot de passe invalide !";
                $i = 1;
                while($i > 0) {
                    echo 'Erreur ! Informations entrées incorrectes ! Début du programme "bug général" !. Ligne = ' . $i++ . '<br>';
                }
            } else {
                $query = "select * from admins where adminUserName = :username and accountStatus != 'Inactif'";
                $data = $db_connect -> prepare($query);
                $data -> execute(['username' => $_POST['username']]);
                // if ($data -> fetch()) {
                    $admin = $data -> fetch();
                    if ($admin && password_verify($_POST['password'], $admin -> adminPassword)) {
                        $_SESSION['admin'] = $admin;
                        header("location:dashboard.php");
                        exit();
                    } else {
                        $_SESSION['message']['failure'] = "Nom d'utilisateur ou mot de passe invalide !";
                        $i = 1;
                        while($i > 0) {
                        echo 'Erreur ! Informations entrées incorrectes ! Début du programme "bug général" !. Ligne = ' . $i++ . '<br>';
                        }
                    }
                // }
            }
        }
    }
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <title>adminLogin | Direction d'Orientation des Bourses et Aides Scolaires</title>
        <link rel="shortcut icon" href="favicon.png" type="image/x-icon">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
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
                outline: none;
                font-family: 'Poppins', sans-serif;
            }

            *::selection {
                color: white;
                background-color: var(--blue);
                /* color: var(--blue);
                background-color: white; */
            }

            body {
                font-family: 'Poppins', sans-serif;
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

            .form-message {
                /* width: 100%; */
                width: 350px;
                height: 40px;
                padding: 0 10px;
                /* margin: 0 2rem 1rem 2rem; */
                margin: 0;
                font-size: 1rem;
                font-weight: bold;
                display: flex;
                align-items: center;
                justify-content: space-between;
                color: white;
            }

            .form-message.success {
                background-color: var(--blue);
            }

            .form-message.failure {
                background-color: tomato;
            }

            .close-form-message {
                display: none;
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
                <h4>adminLogin</h4>
                <?php if (isset($_SESSION['message'])): ?>
                    <?php foreach ($_SESSION['message'] as $type => $value): ?>
                        <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                    <?php endforeach; ?>
                    <?php unset($_SESSION['message']); ?>
                <?php endif; ?>
                <input type="text" name="username" id="" placeholder="nom d'utilisateur"><br>
                <input type="password" name="password" id="" placeholder="mot de passe"><br>
                <input type="submit" name="login" value="Se connecter">
            </form>
        </section>        
    </body>
</html>