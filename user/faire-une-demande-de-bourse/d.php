<?php

    session_start();
    require('../@@db-connect.php');
    require('../functions.php');
    isUserConnected();
    autoConnect();

    if($_GET['token'] == "IfSmxknUI7PqZzKLtRZ9H_8h-Gm_s30gJq-tbQ-0") {
        if(isset($_POST)) {
            if(isset($_POST['submit'])) {
                if(empty($_FILES)) {
                    if (empty($_FILES['photo'])) {
                        $_SESSION['message']['failure'] = "Veuillez choisir une photo (format identité) !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (empty($_POST['firstname'])) {
                        $_SESSION['message']['failure'] = "Veuillez renseigner le(s) prénom(s) !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (strlen($_POST['firstname']) < 2 || strlen($_POST['firstname']) > 30) {
                        $_SESSION['message']['failure'] = "Le(s) prénom(s) doi(ven)t comporter 30 caractères au maximum !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (empty($_POST['lastname'])) {
                        $_SESSION['message']['failure'] = "Veuillez renseigner le(s) nom(s) !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (strlen($_POST['lastname']) < 2 || strlen($_POST['lastname']) > 30) {
                        $_SESSION['message']['failure'] = "Le(s) nom(s) doi(ven)t comporter 30 caractères au maximum !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (empty($_POST['birthdate'])) {
                        $_SESSION['message']['failure'] = "Veuillez renseigner votre date de naissance !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (empty($_POST['birthplace'])) {
                        $_SESSION['message']['failure'] = "Veuillez renseigner votre lieu de naissance !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (strlen($_POST['birthplace']) < 3 || strlen($_POST['birthplace']) > 30) {
                        $_SESSION['message']['failure'] = "Le lieu de naissance doit comporter 30 caractères au maximum !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (empty($_POST['sex'])) {
                        $_SESSION['message']['failure'] = "Veuillez renseigner votre sexe !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else {
                        $i = 0;
                        $userId = $_SESSION['user'] -> userId;
                        $query = "select * from applications where applicantId = $userId";
                        $data = $db_connect -> query($query);
                        foreach ($data as $item) {
                            $i++;
                        }
                        if ($i > 0) {
                            $_SESSION['message']['failure'] = "Vous avez déja fait enregistrer vos information Veuillez appuyez sur le bouton \"Modifier\" pour faire des modifications !";
                            header('location:'.$_SERVER['HTTP_REFERER']);
                            exit();
                        } else {
                            $imageExtensionArray = array('png', 'jpg', 'jpeg');
                            $photoExtension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
                            $photoSize = $_FILES["photo"]["size"];

                            if (in_array($photoExtension, $imageExtensionArray)) {
                                if ($photoSize < 1000000) {
                                    // Récupérer le prénom, le nom, l'identifiant de l'utilisateur et l'année de soumission du dossier afin de renommer le dossier comme suit
                                    $prenom = strtolower($_POST['firstname']);
                                    $nom = strtolower($_POST['lastname']);
                                    $concatenated = $nom . "_" . $prenom;
                                    $firstFolderName = str_replace(' ', '_', $concatenated);
                                    $finalFolderName = strtolower(str_replace("'", "\'", $firstFolderName));
                                    date_default_timezone_set("Africa/Brazzaville");
                                    $thisYear = date('Y');
                                    $userId = "user-" . $_SESSION['user'] -> userId . "_";

                                    // Résultat attendu : C:/chemin/vers/le/dossier/YYYY_[userId]_[token]/ ...[contenu]...
                                    //                                           ou 2023_user-1_uu8DZpnR2n
                                    
                                    $alphaNum = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
                                    $folderToken = substr(str_shuffle(str_repeat($alphaNum, 10)), 0, 10);
                                    var_dump($folderToken);
                                    mkdir("http://localhost/dobas.cg/dossiers/$thisYear");
                                    mkdir("http://localhost/dobas.cg/dossiers/$thisYear/$userId$folderToken");
                                    $targetDirectory = "http://localhost/dobas.cg/dossiers/$thisYear/$userId$folderToken/";
                                    $targetPhoto = $targetDirectory . basename($_FILES['photo']["name"]);

                                    if(move_uploaded_file($_FILES["photo"]["tmp_name"], $targetPhoto)) {
                                        date_default_timezone_set("Africa/Brazzaville");
                                        $folderPath = $targetDirectory;
                                        $dateTime = date("Y-m-d G:ia");
                                        $userId = $_SESSION['user'] -> userId;
                                        $firstname = $_POST["firstname"];
                                        $lastname = $_POST["lastname"];
                                        $birthdate = $_POST["birthdate"];
                                        $birthplace = $_POST["birthplace"];
                                        $sex = $_POST["sex"];
                                        $status = "En attente";
                                        $folderPath = "http://localhost/dobas.cg/dossiers/$thisYear/user-$userId" . "_$folderToken/";
        
                                        $query = "insert into applications values (null, '$userId', '$actualPhotoName', '$firstname', '$lastname', '$birthdate', '$birthplace', '$sex', 'null', 'null', 'null', 'null', 'null', 'null', 'null', 'null', null, null, '$status', null, null, '".$folderPath."', '$dateTime')";
                                        $execute = $db_connect -> query($query);
        
                                        $_SESSION['message']['success'] = "Informations enregistrées avec succès !";
                                        header('location:'.$_SERVER['HTTP_REFERER']);
                                        exit();
                                    } else {
                                        $_SESSION['message']['failure'] = "Il y a eu une erreur lors de l'envoi des informations !";
                                        header('location:'.$_SERVER['HTTP_REFERER']);
                                        exit();
                                    }
                                } else {
                                    $_SESSION['message']['failure'] = "L'image doit avoir une taille inférieure à 1Mo !";
                                    header('location:'.$_SERVER['HTTP_REFERER']);
                                    exit();
                                }
                            } else {
                                $_SESSION['message']['failure'] = "L'image doit avoir une extension .png, .jpeg ou .jpg !";
                                header('location:'.$_SERVER['HTTP_REFERER']);
                                exit();
                            }
                        }
                    }
                }
            }
            if(isset($_POST['update'])) {
                if(empty($_FILES)) {
                    if (empty($_FILES['photo'])) {
                        $_SESSION['message']['failure'] = "Veuillez choisir une photo (format identité) !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (empty($_POST['firstname'])) {
                        $_SESSION['message']['failure'] = "Veuillez renseigner le(s) prénom(s) !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (strlen($_POST['firstname']) < 2 || strlen($_POST['firstname']) > 30) {
                        $_SESSION['message']['failure'] = "Le(s) prénom(s) doi(ven)t comporter 30 caractères au maximum !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (empty($_POST['lastname'])) {
                        $_SESSION['message']['failure'] = "Veuillez renseigner le(s) nom(s) !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (strlen($_POST['lastname']) < 2 || strlen($_POST['lastname']) > 30) {
                        $_SESSION['message']['failure'] = "Le(s) nom(s) doi(ven)t comporter 30 caractères au maximum !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (empty($_POST['birthdate'])) {
                        $_SESSION['message']['failure'] = "Veuillez renseigner votre date de naissance !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (empty($_POST['birthplace'])) {
                        $_SESSION['message']['failure'] = "Veuillez renseigner votre lieu de naissance !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (strlen($_POST['birthplace']) < 3 || strlen($_POST['birthplace']) > 30) {
                        $_SESSION['message']['failure'] = "Le lieu de naissance doit comporter 30 caractères au maximum !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else if (empty($_POST['sex'])) {
                        $_SESSION['message']['failure'] = "Veuillez renseigner votre sexe !";
                        header('location:'.$_SERVER['HTTP_REFERER']);
                        exit();
                    } else {
                        $i = 0;
                        $userId = $_SESSION['user'] -> userId;
                        $query = "select * from applications where applicantId = $userId";
                        $data = $db_connect -> query($query);
                        foreach ($data as $item) {
                            $i++;
                        }
                        if ($i <= 0) {
                            $_SESSION['message']['failure'] = "Vous n'avez aucune information enregistrée ! Veuillez appuyer sur le bouton \"Enregistrer\" pour enregistrer vos informations !";
                            header('location:'.$_SERVER['HTTP_REFERER']);
                            exit();
                        } else {
                            $imageExtensionArray = array('png', 'jpg', 'jpeg');
                            $photoExtension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
                            $photoSize = $_FILES["photo"]["size"];

                            if (in_array($photoExtension, $imageExtensionArray)) {
                                if ($photoSize < 1000000) {
                                    // Récupérer le prénom, le nom, l'identifiant de l'utilisateur et l'année de soumission du dossier afin de renommer le dossier comme suit
                                    $prenom = strtolower($_POST['firstname']);
                                    $nom = strtolower($_POST['lastname']);
                                    $concatenated = $nom . "_" . $prenom;
                                    $firstFolderName = str_replace(' ', '_', $concatenated);
                                    $finalFolderName = strtolower(str_replace("'", "\'", $firstFolderName));
                                    date_default_timezone_set("Africa/Brazzaville");
                                    $thisYear = date('Y');
                                    $userId = "user-" . $_SESSION['user'] -> userId . "_";

                                    // Résultat attendu : C:/chemin/vers/le/dossier/YYYY_[userId]_[nom(s)]_[prénom(s)]/ ...[contenu]...
                                    //                                           ou 2023_user-1_matondo_loïs_franck
                                    mkdir("http://localhost/dobas.cg/dossiers/$thisYear");
                                    mkdir("http://localhost/dobas.cg/dossiers/$thisYear/$userId$finalFolderName");
                                    $targetDirectory = "http://localhost/dobas.cg/dossiers/$thisYear/$userId$finalFolderName/";
                                    $targetPhoto = $targetDirectory . basename($_FILES['photo']["name"]);

                                    if(move_uploaded_file($_FILES["photo"]["tmp_name"], $targetPhoto)) {
                                        date_default_timezone_set("Africa/Brazzaville");
                                        $folderPath = $targetDirectory;
                                        $dateTime = date("Y-m-d G:ia");
                                        $userId = $_SESSION['user'] -> userId;
                                        $firstname = $_POST["firstname"];
                                        $lastname = $_POST["lastname"];
                                        $birthdate = $_POST["birthdate"];
                                        $birthplace = $_POST["birthplace"];
                                        $sex = $_POST["sex"];
                                        $status = "En attente";
                                        $folderPath = "http://localhost/dobas.cg/dossiers/$thisYear/$userId$finalFolderName/";
        
                                        $query = "update applications set applicantPhoto = '$actualPhotoName', applicantFirstName = '$firstname', applicantLastName = '$lastname', applicantBirthDate = '$birthdate', applicantBirthPlace = '$birthplace', applicantSex = '$sex', folderPath = '$folderPath' where applicationId > 1 and applicantId = '$userId'";
                                        $execute = $db_connect -> query($query);
        
                                        $_SESSION['message']['success'] = "Informations modifiées avec succès !";
                                        header('location:'.$_SERVER['HTTP_REFERER']);
                                        exit();
                                    } else {
                                        $_SESSION['message']['failure'] = "Il y a eu une erreur lors de la modification des informations !";
                                        header('location:'.$_SERVER['HTTP_REFERER']);
                                        exit();
                                    }
                                } else {
                                    $_SESSION['message']['failure'] = "L'image doit avoir une taille inférieure à 1Mo !";
                                    header('location:'.$_SERVER['HTTP_REFERER']);
                                    exit();
                                }
                            } else {
                                $_SESSION['message']['failure'] = "L'image doit avoir une extension .png, .jpeg ou .jpg !";
                                header('location:'.$_SERVER['HTTP_REFERER']);
                                exit();
                            }
                        }
                    }
                }
            }
        }
    } else if($_GET['token'] == "_7Zdii8mw9O2RyxkImTBigtAjl2fm0wlX1bHoAJg") {
        if (empty($_FILES['handwritten-demand'])) {
            $_SESSION['message']['failure'] = "Veuillez insérer votre lettre de demande !";
            header("location:faire-une-demande-de-bourse.php");
            exit();
        } else {
            
        }
    } else if($_GET['token'] == "U3jKiKolBF9_IZB3bmRRUDgrCljSRdZ3zjD_Ksid") {
        ?>
        <title>Attestation et relevé de notes</title>
        <?php
    } else if($_GET['token'] == "CfejZPXS1eMJ0qDs91QXwHus3RL9sOo_mv4F9EpG") {
        ?>
        <title>Certificat de nationalité et casier judiciaire</title>
        <?php
    } else if($_GET['token'] == "3A2_apN7_v6fEsbma54k8PRWs5fBmwjMwUulgncK") {
        ?>
        <title>Informations médicales</title>
        <?php
    } else {
        ?>
        <title>Erreur !</title>
        <?php
        header('location:http://localhost/dobas.cg/user/faire-une-demande-de-bourse.php');
    }

    
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <?php
            if($_GET['token'] == "IfSmxknUI7PqZzKLtRZ9H_8h-Gm_s30gJq-tbQ-0") {
                ?>
                <title>Informations personelles</title>
                <?php
            } else if($_GET['token'] == "_7Zdii8mw9O2RyxkImTBigtAjl2fm0wlX1bHoAJg") {
                ?>
                <title>Demande manuscrite</title>
                <?php
            } else if($_GET['token'] == "U3jKiKolBF9_IZB3bmRRUDgrCljSRdZ3zjD_Ksid") {
                ?>
                <title>Attestation et relevé de notes</title>
                <?php
            } else if($_GET['token'] == "CfejZPXS1eMJ0qDs91QXwHus3RL9sOo_mv4F9EpG") {
                ?>
                <title>Certificat de nationalité et casier judiciaire</title>
                <?php
            } else if($_GET['token'] == "3A2_apN7_v6fEsbma54k8PRWs5fBmwjMwUulgncK") {
                ?>
                <title>Informations médicales</title>
                <?php
            } else {
                ?>
                <title>Erreur !</title>
                <?php
                header('location:http://localhost/dobas.cg/user/faire-une-demande-de-bourse.php');
            }
        ?>
        <?php
         require('../program-files/code/html/head.html');
        ?>
    </head>
    <body>
        <div class="user-main d">
        <?php
            if($_GET['token'] == "IfSmxknUI7PqZzKLtRZ9H_8h-Gm_s30gJq-tbQ-0") {
                ?>
                <form action="" method="post" enctype="multipart/form-data" class="popup form-personal-infos">
                    <p class="close-popup">
                        <a href="http://localhost/dobas.cg/user/faire-une-demande-de-bourse.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                            </svg> Retour
                        </a>
                    </p>
                    <p><b>Informations personnelles</b></p>
                    <?php if (isset($_SESSION['message'])): ?>
                        <?php foreach ($_SESSION['message'] as $type => $value): ?>
                            <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                        <?php endforeach; ?>
                        <?php unset($_SESSION['message']); ?>
                    <?php endif; ?>
                    <label for="">Photo format identité</label>
                    <input type="file" name="photo" id="" accept="image/png, image/jpeg" title="photo format identité">
                    <input type="text" name="firstname" id="" placeholder="prénom(s)">
                    <input type="text" name="lastname" id="" placeholder="nom(s)">
                    <input type="date" name="birthdate" id="" placeholder="">
                    <input type="text" name="birthplace" id="" placeholder="lieu de naissance">
                    <select name="sex" id="">
                        <option value="" disabled selected hidden>sexe</option>
                        <option value="Masculin">Masculin</option>
                        <option value="Feminin">Feminin</option>
                    </select>
                    <div class="buttons">
                        <button type="submit" name="submit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-floppy" viewBox="0 0 16 16">
                                <path d="M11 2H9v3h2z"/>
                                <path d="M1.5 0h11.586a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 14.5v-13A1.5 1.5 0 0 1 1.5 0M1 1.5v13a.5.5 0 0 0 .5.5H2v-4.5A1.5 1.5 0 0 1 3.5 9h9a1.5 1.5 0 0 1 1.5 1.5V15h.5a.5.5 0 0 0 .5-.5V2.914a.5.5 0 0 0-.146-.353l-1.415-1.415A.5.5 0 0 0 13.086 1H13v4.5A1.5 1.5 0 0 1 11.5 7h-7A1.5 1.5 0 0 1 3 5.5V1H1.5a.5.5 0 0 0-.5.5m3 4a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5V1H4zM3 15h10v-4.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5z"/>
                            </svg> 
                        </button>
                        <button type="submit" name="update" value="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                            </svg> 
                        </button>
                        <button type="reset" name="update">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-repeat" viewBox="0 0 16 16">
                                <path d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41m-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9"/>
                                <path fill-rule="evenodd" d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5 5 0 0 0 8 3M3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9z"/>
                            </svg> 
                        </button>
                        <button type="submit" name="delete">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                                <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"/>
                            </svg> 
                        </button>
                    </div>
                </form>
                <?php
            } else if($_GET['token'] == "_7Zdii8mw9O2RyxkImTBigtAjl2fm0wlX1bHoAJg") {
                ?>
                <form action="" method="post" enctype="multipart/form-data" class="popup hwd">
                    <p class="close-popup">
                        <a href="http://localhost/dobas.cg/user/faire-une-demande-de-bourse.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                            </svg> Retour
                        </a>
                    </p>
                    <p><b>Demande manuscrite</b></p>
                    <input type="file" name="handwritten-demand" id="">
                    <div class="buttons">
                        <button type="submit" name="submit-personal-infos">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-floppy" viewBox="0 0 16 16">
                                <path d="M11 2H9v3h2z"/>
                                <path d="M1.5 0h11.586a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 14.5v-13A1.5 1.5 0 0 1 1.5 0M1 1.5v13a.5.5 0 0 0 .5.5H2v-4.5A1.5 1.5 0 0 1 3.5 9h9a1.5 1.5 0 0 1 1.5 1.5V15h.5a.5.5 0 0 0 .5-.5V2.914a.5.5 0 0 0-.146-.353l-1.415-1.415A.5.5 0 0 0 13.086 1H13v4.5A1.5 1.5 0 0 1 11.5 7h-7A1.5 1.5 0 0 1 3 5.5V1H1.5a.5.5 0 0 0-.5.5m3 4a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5V1H4zM3 15h10v-4.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5z"/>
                            </svg> 
                        </button>
                        <button type="submit" name="update">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                            </svg> 
                        </button>
                        <button type="reset" name="update">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-repeat" viewBox="0 0 16 16">
                                <path d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41m-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9"/>
                                <path fill-rule="evenodd" d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5 5 0 0 0 8 3M3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9z"/>
                            </svg> 
                        </button>
                        <button type="submit" name="delete">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                                <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"/>
                            </svg> 
                        </button>
                    </div>
                </form>  
                <?php
            } else if($_GET['token'] == "U3jKiKolBF9_IZB3bmRRUDgrCljSRdZ3zjD_Ksid") {
                ?>
                <form action="" method="post" enctype="multipart/form-data" class="popup hsd">
                    <p class="close-popup">
                        <a href="http://localhost/dobas.cg/user/faire-une-demande-de-bourse.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                            </svg> Retour
                        </a>
                    </p>
                    <p><b>Attestation et relevé de notes</b></p>
                    <label for="">Attestation de réussité au baccalauréat</label>
                    <input type="file" name="hsd-notes" id="">
                    <label for="">Relevé de notes du baccalauréat</label>
                    <input type="file" name="hsd-attestation" id="">
                    <div class="buttons">
                        <button type="submit" name="submit-personal-infos">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-floppy" viewBox="0 0 16 16">
                                <path d="M11 2H9v3h2z"/>
                                <path d="M1.5 0h11.586a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 14.5v-13A1.5 1.5 0 0 1 1.5 0M1 1.5v13a.5.5 0 0 0 .5.5H2v-4.5A1.5 1.5 0 0 1 3.5 9h9a1.5 1.5 0 0 1 1.5 1.5V15h.5a.5.5 0 0 0 .5-.5V2.914a.5.5 0 0 0-.146-.353l-1.415-1.415A.5.5 0 0 0 13.086 1H13v4.5A1.5 1.5 0 0 1 11.5 7h-7A1.5 1.5 0 0 1 3 5.5V1H1.5a.5.5 0 0 0-.5.5m3 4a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5V1H4zM3 15h10v-4.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5z"/>
                            </svg> 
                        </button>
                        <button type="submit" name="update">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                            </svg> 
                        </button>
                        <button type="reset" name="update">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-repeat" viewBox="0 0 16 16">
                                <path d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41m-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9"/>
                                <path fill-rule="evenodd" d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5 5 0 0 0 8 3M3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9z"/>
                            </svg> 
                        </button>
                        <button type="submit" name="delete">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                                <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"/>
                            </svg> 
                        </button>
                    </div>
                </form>
                <?php
            } else if($_GET['token'] == "CfejZPXS1eMJ0qDs91QXwHus3RL9sOo_mv4F9EpG") {
                ?>
                <form action="" method="post" enctype="multipart/form-data" class="popup nc-cr">
                    <p class="close-popup">
                        <a href="http://localhost/dobas.cg/user/faire-une-demande-de-bourse.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                            </svg> Retour
                        </a>
                    </p>
                    <p><b>Certif. de nationalité et casier judiciaire</b></p>
                    <label for="">Certificat de nationalité</label>
                    <input type="file" name="nationality-certificate" id="">
                    <label for="">Casier judiciaire</label>
                    <input type="file" name="criminal-record" id="">
                    <div class="buttons">
                        <button type="submit" name="submit-personal-infos">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-floppy" viewBox="0 0 16 16">
                                <path d="M11 2H9v3h2z"/>
                                <path d="M1.5 0h11.586a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 14.5v-13A1.5 1.5 0 0 1 1.5 0M1 1.5v13a.5.5 0 0 0 .5.5H2v-4.5A1.5 1.5 0 0 1 3.5 9h9a1.5 1.5 0 0 1 1.5 1.5V15h.5a.5.5 0 0 0 .5-.5V2.914a.5.5 0 0 0-.146-.353l-1.415-1.415A.5.5 0 0 0 13.086 1H13v4.5A1.5 1.5 0 0 1 11.5 7h-7A1.5 1.5 0 0 1 3 5.5V1H1.5a.5.5 0 0 0-.5.5m3 4a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5V1H4zM3 15h10v-4.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5z"/>
                            </svg> 
                        </button>
                        <button type="submit" name="update">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                            </svg> 
                        </button>
                        <button type="reset" name="update">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-repeat" viewBox="0 0 16 16">
                                <path d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41m-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9"/>
                                <path fill-rule="evenodd" d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5 5 0 0 0 8 3M3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9z"/>
                            </svg> 
                        </button>
                        <button type="submit" name="delete">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                                <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"/>
                            </svg> 
                        </button>
                    </div>
                </form>
                <?php
            } else if($_GET['token'] == "3A2_apN7_v6fEsbma54k8PRWs5fBmwjMwUulgncK") {
                ?>
                <form action="" method="post" enctype="multipart/form-data" class="popup med-infos">
                    <p class="close-popup">
                        <a href="http://localhost/dobas.cg/user/faire-une-demande-de-bourse.php">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z"/>
                            </svg> Retour
                        </a>
                    </p>
                    <p><b>Informations médicales</b></p>
                    <label for="">Certificat médical</label>
                    <input type="file" name="medical-certificate" id=""><br>
                    <label for="">Test du VIH</label>
                    <input type="file" name="hiv-test" id="">
                    <label for="">Carnet de vaccination</label>
                    <input type="file" name="vaccination-booklet" id="">
                    <div class="buttons">
                        <button type="submit" name="submit-personal-infos">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-floppy" viewBox="0 0 16 16">
                                <path d="M11 2H9v3h2z"/>
                                <path d="M1.5 0h11.586a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 14.5v-13A1.5 1.5 0 0 1 1.5 0M1 1.5v13a.5.5 0 0 0 .5.5H2v-4.5A1.5 1.5 0 0 1 3.5 9h9a1.5 1.5 0 0 1 1.5 1.5V15h.5a.5.5 0 0 0 .5-.5V2.914a.5.5 0 0 0-.146-.353l-1.415-1.415A.5.5 0 0 0 13.086 1H13v4.5A1.5 1.5 0 0 1 11.5 7h-7A1.5 1.5 0 0 1 3 5.5V1H1.5a.5.5 0 0 0-.5.5m3 4a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5V1H4zM3 15h10v-4.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5z"/>
                            </svg> 
                        </button>
                        <button type="submit" name="update">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                            </svg> 
                        </button>
                        <button type="reset" name="update">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-repeat" viewBox="0 0 16 16">
                                <path d="M11.534 7h3.932a.25.25 0 0 1 .192.41l-1.966 2.36a.25.25 0 0 1-.384 0l-1.966-2.36a.25.25 0 0 1 .192-.41m-11 2h3.932a.25.25 0 0 0 .192-.41L2.692 6.23a.25.25 0 0 0-.384 0L.342 8.59A.25.25 0 0 0 .534 9"/>
                                <path fill-rule="evenodd" d="M8 3c-1.552 0-2.94.707-3.857 1.818a.5.5 0 1 1-.771-.636A6.002 6.002 0 0 1 13.917 7H12.9A5 5 0 0 0 8 3M3.1 9a5.002 5.002 0 0 0 8.757 2.182.5.5 0 1 1 .771.636A6.002 6.002 0 0 1 2.083 9z"/>
                            </svg> 
                        </button>
                        <button type="submit" name="delete">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3-fill" viewBox="0 0 16 16">
                                <path d="M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5"/>
                            </svg> 
                        </button>
                    </div>
                </form>
                <?php
            }
        ?>
        </div>
    </body>
</html>