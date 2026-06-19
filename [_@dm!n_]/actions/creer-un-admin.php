<?php
    session_start();
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminNotSuperAdmin();

    
    $firstname = "";
    $lastname = "";
    $username = "";
    $role = "";
    // $password = "";
    $accountStatus = "";
    $accountStatusChange = "";
    $adminInfos = "";


    if (isset($_POST)) {
        if(isset($_POST['register'])) {
            if (empty($_POST['admin-firstname'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le(s) prénom(s) !";
                header("location:creer-un-admin.php");
                exit();
            } else if (!preg_match("#^[a-zA-Z0-9éèà ]+$#", $_POST['admin-firstname'])) {
                $_SESSION['message']['failure'] = "Prénom(s) invalide";
                header("location:creer-un-admin.php");
                exit();
            } else if (strlen($_POST['admin-firstname']) < 3 && strlen($_POST['admin-firstname']) > 40) {
                $_SESSION['message']['failure'] = "Le(s) prénom(s) doi(ven)t contenir entre 3 et 40 caractères !";
                header("location:creer-un-admin.php");
                exit();
            } else if (empty($_POST['admin-lastname'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le(s) prénom(s) !";
                header("location:creer-un-admin.php");
                exit();
            } else if (!preg_match("#^[a-zA-Z0-9éèà ]+$#", $_POST['admin-lastname'])) {
                $_SESSION['message']['failure'] = "Nom(s) invalide !";
                header("location:creer-un-admin.php");
                exit();
            } else if (strlen($_POST['admin-lastname']) < 3 && strlen($_POST['admin-lastname']) > 40) {
                $_SESSION['message']['failure'] = "Le(s) nom(s) doi(ven)t contenir entre 3 et 40 caractères !";
                header("location:creer-un-admin.php");
                exit();
            } else if (empty($_POST['admin-username'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le nom d'utilisateur !";
                header("location:creer-un-admin.php");
                exit();
            } else if (!preg_match("#^[a-z0-9_]+$#", $_POST['admin-username'])) {
                $_SESSION['message']['failure'] = "Nom d'utilisateur invalide !";
                header("location:creer-un-admin.php");
                exit();
            } else if (strlen($_POST['admin-username']) < 8 && strlen($_POST['admin-username']) > 20) {
                $_SESSION['message']['failure'] = "Le nom d'utilisateur doit contenir entre 8 et 20 caractères !";
                header("location:creer-un-admin.php");
                exit();
            } else if (empty($_POST['admin-role'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le rôle de l'admin !";
                header("location:creer-un-admin.php");
                exit();
            } else if (empty($_POST["password"]) || empty($_POST['confirm-password'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le mot de passe !";
                header("location:creer-un-admin.php");
                exit();
            } else if (strlen($_POST['password']) < 8 || strlen($_POST['password']) > 16 || strlen($_POST['confirm-password']) < 8 || strlen($_POST['confirm-password']) > 16) {
                $_SESSION['message']['failure'] = "Les deux mots de passe doivent contenir entre 8 et 16 caractères !";
                header("location:creer-un-admin.php");
                exit();
            }
            else if ($_POST['password'] != $_POST['confirm-password']) {
                $_SESSION['message']['failure'] = "Les mots de passe ne correspondent pas !";
                header("location:creer-un-admin.php");
                exit();
            }
            else {
                $query = "select * from admins where adminUserName = ?";
                $data = $db_connect -> prepare($query);
                $data -> execute([$_POST['admin-username']]);
                if ($data -> fetch()) {
                    $_SESSION['message']['failure'] = "Le nom d'utilisateur que vous avez saisis existe déjà !";
                    header("location:signup.php");
                    exit();
                } else {
                    $verr = "Yes";
                }
            }

            if ($verr) {
                $accountCreationDate = "";
                $accountCreationTime = "";
                date_default_timezone_set("Africa/Brazzaville");
                $firstname = $_POST['admin-firstname'];
                $lastname = $_POST['admin-lastname'];
                $username = $_POST['admin-username'];
                $role = $_POST['admin-role'];
                $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
                $accountCreationDate = date("y/m/d");
                $accountCreationTime = date("G:i");
                $admin = $_SESSION['admin'] -> adminId;
                $accountStatus = $_POST['admin-account-status'];
                $accountStatusChange = date("y-m-d G:ia");

                $query = "insert into admins values (null, '$firstname', '$lastname', '$username', '$role', '$password', '$accountCreationDate', '$accountCreationTime', '$accountStatus', '$accountStatusChange', '$admin')";
                $execute = $db_connect -> query($query);

                $_SESSION['message']['success'] = "Compte créé avec succès !";
                header("location:creer-un-admin.php?enregistrement-reussi");
                exit();
            } else {
                // $_SESSION['message']['failure'] = "Erreur !";
                // header("location:creer-un-admin.php");
                // exit();
            }
        }
    }

    if (isset($_POST)) {
        if (isset($_GET['adminId']) && isset($_POST['update'])) {
            if (empty($_POST['admin-firstname'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le(s) prénom(s) !";
                header("location:creer-un-admin.php");
                exit();
            } else if (!preg_match("#^[a-zA-Z0-9éèà ]+$#", $_POST['admin-firstname'])) {
                $_SESSION['message']['failure'] = "Prénom(s) invalide";
                header("location:creer-un-admin.php");
                exit();
            } else if (strlen($_POST['admin-firstname']) < 3 && strlen($_POST['admin-firstname']) > 40) {
                $_SESSION['message']['failure'] = "Le(s) prénom(s) doi(ven)t contenir entre 3 et 40 caractères !";
                header("location:creer-un-admin.php");
                exit();
            } else if (empty($_POST['admin-lastname'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le(s) prénom(s) !";
                header("location:creer-un-admin.php");
                exit();
            } else if (!preg_match("#^[a-zA-Z0-9éèà ]+$#", $_POST['admin-lastname'])) {
                $_SESSION['message']['failure'] = "Nom(s) invalide !";
                header("location:creer-un-admin.php");
                exit();
            } else if (strlen($_POST['admin-lastname']) < 3 && strlen($_POST['admin-lastname']) > 40) {
                $_SESSION['message']['failure'] = "Le(s) nom(s) doi(ven)t contenir entre 3 et 40 caractères !";
                header("location:creer-un-admin.php");
                exit();
            } else if (empty($_POST['admin-username'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le nom d'utilisateur !";
                header("location:creer-un-admin.php");
                exit();
            } else if (!preg_match("#^[a-z0-9_]+$#", $_POST['admin-username'])) {
                $_SESSION['message']['failure'] = "Nom d'utilisateur invalide !";
                header("location:creer-un-admin.php");
                exit();
            } else if (strlen($_POST['admin-username']) < 8 && strlen($_POST['admin-username']) > 20) {
                $_SESSION['message']['failure'] = "Le nom d'utilisateur doit contenir entre 8 et 20 caractères !";
                header("location:creer-un-admin.php");
                exit();
            } else if (empty($_POST['admin-role'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le rôle de l'admin !";
                header("location:creer-un-admin.php");
                exit();
            } else if (empty($_POST["password"]) || empty($_POST['confirm-password'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le mot de passe !";
                header("location:creer-un-admin.php");
                exit();
            } else if (strlen($_POST['password']) < 8 || strlen($_POST['password']) > 16 || strlen($_POST['confirm-password']) < 8 || strlen($_POST['confirm-password']) > 16) {
                $_SESSION['message']['failure'] = "Les deux mots de passe doivent contenir entre 8 et 16 caractères !";
                header("location:creer-un-admin.php");
                exit();
            }
            else if ($_POST['password'] != $_POST['confirm-password']) {
                $_SESSION['message']['failure'] = "Les mots de passe ne correspondent pas !";
                header("location:creer-un-admin.php");
                exit();
            }
            else {
                $query = "select * from admins where adminUserName = ?";
                $data = $db_connect -> prepare($query);
                $data -> execute([$_POST['admin-username']]);
                // if ($data -> fetch()) {
                //     $_SESSION['message']['failure'] = "Le nom d'utilisateur que vous avez saisis existe déjà !";
                //     header("location:signup.php");
                //     exit();
                // } else {
                //     $verr = "Yes";
                // }
            }

            $verr = "Yes";
            if ($verr) {
                $accountCreationDate = "";
                $accountCreationTime = "";
                date_default_timezone_set("Africa/Brazzaville");
                $firstname = $_POST['admin-firstname'];
                $lastname = $_POST['admin-lastname'];
                $username = $_POST['admin-username'];
                $role = $_POST['admin-role'];
                $password = password_hash($_POST['confirm-password'], PASSWORD_BCRYPT);
                $accountCreationDate = date("y/m/d");
                $accountCreationTime = date("G:i");
                // $admin = $_SESSION['admin'] -> adminId;
                $admin = $_SESSION['admin'] -> adminId;
                $accountStatus = $_POST['admin-account-status'];
                $accountStatusChange = date("y-m-d G:ia");
                $adminId = $_GET['adminId'];
                // UPDATE `admins` SET `accountStatus` = 'Actif', `accountStatusChange` = '2023-10-02 16:24:00' WHERE `admins`.`adminId` = 3;
                $query = "update admins set adminFirstName = '$firstname', adminLastName = '$lastname', adminUserName = '$username',
                                            adminRole = '$role', adminPassword = '$password', accountStatus = '$accountStatus',
                                            accountStatusChange = '$accountStatusChange' where `admins`.`adminId` = '$adminId'";
                // var_dump($query);
                $execute = $db_connect -> query($query);

                $_SESSION['message']['success'] = "Compte modifié avec succès !";
                header("location:creer-un-admin.php?modification-reussi");
                exit();
            } else {
                // $_SESSION['message']['failure'] = "Erreur !";
                // header("location:creer-un-admin.php");
                // exit();
            }
        }
    }

    if (isset($_POST)) {
        if (isset($_GET['adminId']) && isset($_POST['delete'])) {
            $adminId = $_GET['adminId'];
            $query = "delete from admins where adminId = '$adminId'";
            $execute = $db_connect -> query($query);
            $_SESSION['message']['success'] = "Compte supprimé avec succès !";
            header("location:creer-un-admin.php?suppression-reussi");
            exit();
        }
    }

    if (isset($_GET['adminId'])) {
        $adminId = $_GET['adminId'];
        $query = mysqli_query($db_connect, "select * from admins where adminId = '$adminId'");
        while($data = mysqli_fetch_array($query)) {
            $firstname = $data['adminFirstName'];
            $lastname = $data['adminLastName'];
            $username = $data['adminUserName'];
            $role = $data['adminRole'];
            // $password = $item[6];
            $accountStatus = $data['accountStatus'];
            $accountStatusChange = $data['accountStatusChange'];
        }
    }
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Créer un admin | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main create-admins">
            <div class="flex">
                <div class="left">
                    <h4 class="main-title">Liste des admins</h4>
                    <table>
                        <thead>
                            <th>Action</th>
                            <th class="small-width">Id</th>
                            <th>Prénom(s)</th>
                            <th>Nom(s)</th>
                            <th>Nom d'utilisateur</th>
                            <th>Rôle</th>
                            <th>Date et heure de création</th>
                            <th>Créer par l'admin N°</th>
                            <th>Statut</th>
                            <th>Dernier changement de statut</th>
                        </thead>
                        <tbody>
                            <?php
                                $query = "select adminId, adminFirstname, adminLastName, adminUserName, adminRole, accountCreationDate, accountCreationTime, accountStatus, accountStatusChange from admins order by adminId asc";
                                $data = $db_connect -> query($query);
                                foreach ($data as $item) {
                                    ?>
                                    <tr>
                                        <td><a href="?adminId=<?=$item[0]?>" class="pencil">&#9998;</a></td>
                                        <td class="small-width"><?=$item[0]?></td>
                                        <td><?=$item[1]?></td>
                                        <td><?=$item[2]?></td>
                                        <td><?=$item[3]?></td>
                                        <td><?=$item[4]?></td>
                                        <td>le <?=$item[5]?> à <?=$item[6]?></td>
                                        <td><?=$item[0]?></td>
                                        <td><?=$item[7]?></td>
                                        <td><?=$item[8]?></td>
                                    </tr>
                                    <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="right">
                    <h4 class="main-title">Créer un admin</h4>
                    <div class="formular">
                        <form action="" method="post">
                            <?php if (isset($_SESSION['message'])): ?>
                                <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                    <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                                <?php endforeach; ?>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>
                            <p class="lefter">Veuillez rentrer les informations relatives au nouvel admin en remplissant le formulaire ci-dessous.</p>
                            <div class="form-lign">
                                <input type="text" name="admin-firstname" value="<?=$firstname?>" placeholder="prénom(s)">
                                <input type="text" name="admin-lastname" value="<?=$lastname?>" placeholder="nom(s)">
                            </div>

                            <div class="form-lign">
                                <input type="text" name="admin-username" value="<?=$username?>" placeholder="nom d'utilisateur">
                                <select name="admin-role" id="" value="<?=$role?>">
                                    <option value="" disabled selected hidden>rôle</option>
                                    <option value="Super Admin">Super Admin</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Directeur">Directeur</option>
                                    <option value="default">default</option>
                                    <!-- <option value=""></option> -->
                                </select>
                            </div>

                            <div class="form-lign">
                                <input type="password" name="password" placeholder="mot de passe">
                                <input type="password" name="confirm-password" placeholder="confirmer le mot de passe">
                            </div>
                            <select name="admin-account-status" id="">
                                <option value="" disabled selected hidden>statut du compte</option>
                                <option value="Actif">Actif</option>
                                <option value="Inactif">Inactif</option>
                                <!-- <option value=""></option> -->
                                </select>
                            <input type="submit" name="register" value="Enregistrer">
                            <input type="submit" name="update" value="Modifier">
                            <input type="submit" name="delete" value="Supprimer">
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </body>
</html>