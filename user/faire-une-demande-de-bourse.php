<?php
    session_start();
    require('@@db-connect.php');
    require('functions.php');
    isUserConnected();
    autoConnect();

    $personnalInfos = "";
    $photo = "";
    $hwd = "";
    $hsdNotes = "";
    $hsdAttestation = "";
    $criminalRecord = "";
    $nationalityCertificate = "";
    $medicalCertificate = "";
    $hivTest = "";
    $vaccinationBooklet = "";
    $demandStatus = "";
    $personnalInfosC = "";
    $photoC = "";
    $hwdC = "";
    $hsdNotesC = "";
    $hsdAttestationC = "";
    $criminalRecordC = "";
    $nationalityCertificateC = "";
    $medicalCertificateC = "";
    $hivTestC = "";
    $vaccinationBookletC = "";
    $demandStatusC = "";

    $personnalInfos = "incomplet";
    $photo = "incomplet";
    $hwd = "incomplet";
    $hsdNotes = "incomplet";
    $hsdAttestation = "incomplet";
    $criminalRecord = "incomplet";
    $nationalityCertificate = "incomplet";
    $medicalCertificate = "incomplet";
    $hivTest = "incomplet";
    $vaccinationBooklet = "incomplet";
    $demandStatus = "non soumis";
    $personnalInfosC = "incomplete";
    $photoC = "incomplete";
    $hwdC = "incomplete";
    $hsdNotesC = "incomplete";
    $hsdAttestationC = "incomplete";
    $criminalRecordC = "incomplete";
    $nationalityCertificateC = "incomplete";
    $medicalCertificateC = "incomplete";
    $hivTestC = "incomplete";
    $vaccinationBookletC = "incomplete";
    $demandStatusC = "incomplete";

    $progression = 0;
    
    $query = "select * from applications where applicantId = '".$_SESSION['user'] -> userId."'";
    $data = $db_connect -> query($query);
    // if ($data) {
        foreach ($data as $item) {
            if($item[5] == "" && $item[6] == "" && $item[7] == "" && $item[8] == "" && $item[9] == "") {
                $personalInfos = "incomplet";
                $personalInfosC = "incomplete";
            } else {
                $personalInfos = "complet";
                $personalInfosC = "complete";
                $progression += 10;
            }

            if ($item[4] == "") {
                $photo = "incomplet";
                $photoC = "incomplete";
            } else {
                $photo = "complet";
                $photoC = "complete";
                $progression += 10;
            }

            if ($item[10] == "") {
                $hwd = "incomplet";
                $hwdC = "incomplete";
            } else {
                $hwd = "complet";
                $hwdC = "complete";
                $progression += 10;
            }

            if ($item[11] == "") {
                $hsdNotes = "incomplet";
                $hsdNotesC = "incomplete";
            } else {
                $hsdNotes = "complet";
                $hsdNotesC = "complete";
                $progression += 10;
            }

            if ($item[12] == "") {
                $hsdAttestation = "incomplet";
                $hsdAttestationC = "incomplete";
            } else {
                $hsdAttestation = "complet";
                $hsdAttestationC = "complete";
                $progression += 10;
            }

            if ($item[13] == "") {
                $criminalRecord = "incomplet";
                $criminalRecordC = "incomplete";
            } else {
                $criminalRecord = "complet";
                $criminalRecordC = "complete";
                $progression += 10;
            }

            if ($item[14] == "") {
                $nationalityCertificate = "incomplet";
                $nationalityCertificateC = "incomplete";
            } else {
                $nationalityCertificate = "complet";
                $nationalityCertificateC = "complete";
                $progression += 10;
            }

            if ($item[15] == "") {
                $medicalCertificate = "incomplet";
                $medicalCertificateC = "incomplete";
            } else {
                $medicalCertificate = "complet";
                $medicalCertificateC = "complete";
                $progression += 10;
            }

            if ($item[16] == "") {
                $hivTest = "incomplet";
                $hivTestC = "incomplete";
            } else {
                $hivTest = "complet";
                $hivTestC = "complete";
                $progression += 10;
            }

            if ($item[17] == "") {
                $vaccinationBooklet = "incomplet";
                $vaccinationBookletC = "incomplete";
            } else {
                $vaccinationBooklet = "complet";
                $vaccinationBookletC = "complete";
                $progression += 10;
            }
            
        }

    $buttonStatus = "";

    // $prenom = strtolower("Loïs Franck");
    // $nom = strtolower("Matondo");
    // $concatenate = $nom . "_" . $prenom;
    // $name = str_replace(' ', '_', $concatenate);
    // $thisYear = date('Y') . "_";
    // $user = "user-" . $_SESSION['user'] -> userId . "_";

    // $nomDeBase = "Basename";
    // $transformedName = str_replace($nomDeBase, 'New name', $nomDeBase);


    // if (isset($_POST)) {
    //     if (isset($_POST['submit'])) {
    //         $actualPhotoName = explode(".", $_FILES["photo"]["name"]);
    //         $photoExtension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
    //         $newPhotoName = $_SESSION['user'] -> userId . '.' . end($actualPhotoName);
    //         // $newPhotoName = $_FILES['photo']['name'];
    //         var_dump($newPhotoName);
    //         if ($newPhotoName) {
    //             $_SESSION['message']['success'] = $newPhotoName;
    //         } else {
    //             $_SESSION['message']['failure'] = "Error !";
    //         }
    //         header("location:faire-une-demande-de-bourse.php");
    //         exit();
    //     }
    // }



    if (isset($_POST)) {
        if (isset($_POST['submit'])) {
            // echo $_FILES['photo']['name'];
            // $prenom = "Samuel Jean";
            // // $nom = "Matondo";
            // $prenom = strtolower($_POST['firstname']);
            // $nom = strtolower($_POST['lastname']);
            // $concatenated = $nom . "_" . $prenom;
            // $firstFolderName = str_replace(' ', '_', $concatenated);
            // $finalFolderName = strtolower(str_replace("'", "\'", $firstFolderName));
            // date_default_timezone_set("Africa/Brazzaville");
            // $thisYear = date('Y');
            // $userId = "user-" . $_SESSION['user'] -> userId . "_";
            // // Résultat attendu : C:/chemin/vers/le/dossier/YYYY_[userId]_[nom(s)]_[prénom(s)]/ ...[contenu]...
            // //                                           ou 2023_user-1_matondo_loïs_franck
            // mkdir("C:/xampp/htdocs/@4d'.15o'.2b'.1a'.19s'_1a'.4d'.14m'.9i'.15n'.dobas.cg/actions/dossiers/$thisYear");
            // mkdir("C:/xampp/htdocs/@4d'.15o'.2b'.1a'.19s'_1a'.4d'.14m'.9i'.15n'.dobas.cg/actions/dossiers/$thisYear/$userId$finalFolderName");
            // $targetDirectory = "C:/xampp/htdocs/@4d'.15o'.2b'.1a'.19s'_1a'.4d'.14m'.9i'.15n'.dobas.cg/actions/dossiers/$thisYear". "/" . "$userId$finalFolderName" . "/";
            // exit();
            // $concatenated = $nom . "_" . $prenom;
            // $firstFolderName = str_replace(' ', '_', $concatenated);
            // $finalFolderName = strtolower(str_replace("'", "\'", $firstlFolderName) . $firstFolderName);
            // date_default_timezone_set("Africa/Brazzaville");
            // $thisYear = date('Y');
            // $userId = "user-" . $_SESSION['user'] -> userId . "_";
            // $targetDirectory = 'C:/xampp/htdocs/@4d\'.15o\'.2b\'.1a\'.19s\'_1a\'.4d\'.14m\'.9i\'.15n\'.dobas.cg/actions/dossiers/$thisYear/$userId$finalFolderName' . "/";
            // var_dump($targetDirectory);
            // mkdir("C:/xampp/htdocs/@4d'.15o'.2b'.1a'.19s'_1a'.4d'.14m'.9i'.15n'.dobas.cg/actions/dossiers/$thisYear$user$name");
            // $actualPhotoName = explode(".", $_FILES['photo']['name']);
            // $photoExtension = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            // $newPhotoName = round(microtime(true) . '.' . end($actualPhotoName));
            // var_dump($newPhotoName);
            // if ($newPhotoName) {
            //     $_SESSION['message']['success'] = $newPhotoName;
            // } else {
            //     $_SESSION['message']['failure'] = "Error !";
            // }
            // header("location:faire-une-demande-de-bourse.php");
            // exit();
            // $targetDirectory = "C:/xampp/htdocs/@4d'.15o'.2b'.1a'.19s'_1a'.4d'.14m'.9i'.15n'.dobas.cg/actions/dossiers/";
            // $finalPath = $targetDirectory;
            // var_dump($finalPath);
            // exit();
            if (empty($_FILES['photo'])) {
                $_SESSION['message']['failure'] = "Veuillez choisir une photo (format identité) !";
                header("location:faire-une-demande-de-bourse.php");
                exit();
            } else if (empty($_POST['firstname'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le(s) prénom(s) !";
                header("location:faire-une-demande-de-bourse.php");
                exit();
            } else if (strlen($_POST['firstname']) < 2 || strlen($_POST['firstname']) > 30) {
                $_SESSION['message']['failure'] = "Le(s) prénom(s) doi(ven)t comporter 30 caractères au maximum !";
                header("location:faire-une-demande-de-bourse.php");
                exit();
            } else if (empty($_POST['lastname'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le(s) nom(s) !";
                header("location:faire-une-demande-de-bourse.php");
                exit();
            } else if (strlen($_POST['lastname']) < 2 || strlen($_POST['lastname']) > 30) {
                $_SESSION['message']['failure'] = "Le(s) nom(s) doi(ven)t comporter 30 caractères au maximum !";
                header("location:faire-une-demande-de-bourse.php");
                exit();
            } else if (empty($_POST['birthdate'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner votre date de naissance !";
                header("location:faire-une-demande-de-bourse.php");
                exit();
            } else if (empty($_POST['birthplace'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner votre lieu de naissance !";
                header("location:faire-une-demande-de-bourse.php");
                exit();
            } else if (strlen($_POST['birthplace']) < 3 || strlen($_POST['birthplace']) > 30) {
                $_SESSION['message']['failure'] = "Le lieu de naissance doit comporter 30 caractères au maximum !";
                header("location:faire-une-demande-de-bourse.php");
                exit();
            } else if (empty($_POST['sex'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner votre sexe !";
                header("location:faire-une-demande-de-bourse.php");
                exit();
            } else if (empty($_FILES['handwritten-demand'])) {
                $_SESSION['message']['failure'] = "Veuillez insérer votre lettre de demande !";
                header("location:faire-une-demande-de-bourse.php");
                exit();
            } else if (empty($_FILES['hsd-notes'])) {
                $_SESSION['message']['failure'] = "Veuillez insérer le relevé de notes du baccalauréat !";
                header("location:faire-une-demande-de-bourse.php");
                exit();
            } else if (empty($_FILES['hsd-attestation'])) {
                $_SESSION['message']['failure'] = "Veuillez insérer l'attestation de réussite au baccalauréat !";
                header("location:faire-une-demande-de-bourse.php");
                exit();
            } else if (empty($_FILES['criminal-record'])) {
                $_SESSION['message']['failure'] = "Veuillez insérer le casier judiciaire !";
                header("location:faire-une-demande-de-bourse.php");
                exit();
            } else if (empty($_FILES['nationality-certificate'])) {
                $_SESSION['message']['failure'] = "Veuillez insérer le certificat de nationalité !";
                header("location:faire-une-demande-de-bourse.php");
                exit();
            } else if (empty($_FILES['medical-certificate'])) {
                $_SESSION['message']['failure'] = "Veuillez insérer le certificat médical !";
                header("location:faire-une-demande-de-bourse.php");
                exit();
            } else {

                $i = 0;
                $userId = $_SESSION['user'] -> userId;
                $query = "select * from applications where applicantId = $userId and applicantHandwrittenDemand != null";
                $data = $db_connect -> query($query);
                foreach ($data as $item) {
                    $i++;
                }
                if ($i > 0) {
                    $_SESSION['message']['failure'] = "Vous avez enregist !";
                    header('location:faire-une-demande-de-bourse.php');
                    exit();
                }

                $imageExtensionArray = array('png', 'jpg', 'jpeg');
                $pdfExtensionArray = array("pdf");
                $actualPhotoName = $_FILES['photo']["name"];
                $photoExtension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
                $photoSize = $_FILES["photo"]["size"];
                $actualHWDName = $_FILES['handwritten-demand']["name"];
                $HWDExtension = strtolower(pathinfo($_FILES["handwritten-demand"]["name"], PATHINFO_EXTENSION));
                $HWDSize = $_FILES["handwritten-demand"]["size"];
                $HSDNotesName = $_FILES["hsd-notes"]["name"];
                $HSDNotesExtension = strtolower(pathinfo($_FILES["hsd-notes"]["name"], PATHINFO_EXTENSION));
                $HSDNotesSize = $_FILES["hsd-notes"]["size"];
                $HSDAttestationName = $_FILES["hsd-attestation"]["name"];
                $HSDAttestationExtension = strtolower(pathinfo($_FILES["hsd-attestation"]["name"], PATHINFO_EXTENSION));
                $HSDAttestationSize = $_FILES["hsd-attestation"]["size"];
                $CRName = $_FILES["criminal-record"]["name"];
                $CRExtension = strtolower(pathinfo($_FILES["criminal-record"]["name"], PATHINFO_EXTENSION));
                $CRSize = $_FILES["criminal-record"]["size"];
                $NCName = $_FILES["nationality-certificate"]["name"];
                $NCExtension = strtolower(pathinfo($_FILES["nationality-certificate"]["name"], PATHINFO_EXTENSION));
                $NCSize = $_FILES["nationality-certificate"]["size"];
                $MCName = $_FILES["medical-certificate"]["name"];
                $MCExtension = strtolower(pathinfo($_FILES["medical-certificate"]["name"], PATHINFO_EXTENSION));
                $MCSize = $_FILES["medical-certificate"]["size"];
                $HIVTestName = $_FILES["hiv-test"]["name"];
                $HIVTestExtension = strtolower(pathinfo($_FILES["hiv-test"]["name"], PATHINFO_EXTENSION));
                $HIVTestSize = $_FILES["hiv-test"]["size"];
                $VBName = $_FILES["vaccination-booklet"]["name"];
                $VBExtension = strtolower(pathinfo($_FILES["vaccination-booklet"]["name"], PATHINFO_EXTENSION));
                $VBSize = $_FILES["vaccination-booklet"]["size"];

                if (in_array($photoExtension, $imageExtensionArray)) {
                    if (in_array($HWDExtension, $pdfExtensionArray) && in_array($HSDNotesExtension, $pdfExtensionArray) && in_array($HSDAttestationExtension, $pdfExtensionArray) && in_array($CRExtension, $pdfExtensionArray) && in_array($NCExtension, $pdfExtensionArray) && in_array($MCExtension, $pdfExtensionArray) && in_array($HIVTestExtension, $pdfExtensionArray) && in_array($VBExtension, $pdfExtensionArray)) {
                        if ($photoSize < 2000000 && $HWDSize < 2000000 && $HSDNotesSize < 2000000 && $HSDAttestationSize < 2000000 && $CRSize < 2000000 && $NCSize < 2000000 && $MCSize < 2000000 && $HIVTestSize < 2000000 && $VBSize < 2000000) {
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


                            // $actualPhotoName = $_FILES['photo']["name"];
                            // $actualHWDName = $_FILES['handwritten-demand']["name"];
                            // $HSDNotesName = $_FILES["hsd-notes"]["name"];
                            // $HSDAttestationName = $_FILES["hsd-attestation"]["name"];
                            // $CRName = $_FILES["criminal-record"]["name"];
                            // $NCName = $_FILES["nationality-certificate"]["name"];
                            // $MCName = $_FILES["medical-certificate"]["name"];
                            // $HIVTestName = $_FILES["hiv-test"]["name"];
                            // $VBName = $_FILES["vaccination-booklet"]["name"];
                            $targetPhoto = $targetDirectory . basename($_FILES['photo']["name"]);
                            $targetHWD = $targetDirectory . basename($_FILES['handwritten-demand']["name"]);
                            $targetHSDNotes = $targetDirectory . basename($_FILES["hsd-notes"]["name"]);
                            $targettHSDAttestation = $targetDirectory . basename($_FILES["hsd-attestation"]["name"]);
                            $targetCR = $targetDirectory . basename($_FILES["criminal-record"]["name"]);
                            $targetNC = $targetDirectory . basename($_FILES["nationality-certificate"]["name"]);
                            $targetMC = $targetDirectory . basename($_FILES["medical-certificate"]["name"]);
                            $targetHIVTest = $targetDirectory . basename($_FILES["hiv-test"]["name"]);
                            $targetVB = $targetDirectory . basename($_FILES["vaccination-booklet"]["name"]);

                            if(move_uploaded_file($_FILES["photo"]["tmp_name"], $targetPhoto) && move_uploaded_file($_FILES["handwritten-demand"]["tmp_name"], $targetHWD) && move_uploaded_file($_FILES["hsd-notes"]["tmp_name"], $targetHSDNotes) && move_uploaded_file($_FILES["hsd-attestation"]["tmp_name"], $targettHSDAttestation) && move_uploaded_file($_FILES["criminal-record"]["tmp_name"], $targetCR) && move_uploaded_file($_FILES["nationality-certificate"]["tmp_name"], $targetNC) && move_uploaded_file($_FILES["medical-certificate"]["tmp_name"], $targetMC) && move_uploaded_file($_FILES["hiv-test"]["tmp_name"], $targetHIVTest) && move_uploaded_file($_FILES["vaccination-booklet"]["tmp_name"], $targetVB)) {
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
                                $folderPath = "dossiers/$thisYear/$userId$finalFolderName/";

                                $query = "insert into applications values (null, '$userId', '$actualPhotoName', '$firstname', '$lastname', '$birthdate', '$birthplace', '$sex', '$actualHWDName', '$HSDNotesName', '$HSDAttestationName', '$CRName', '$NCName', '$MCName', '$HIVTestName', '$VBName', null, null, '$status', null, null, '".$folderPath."', '$dateTime')";
                                $execute = $db_connect -> query($query);
                                $query = "insert into messages values (null, '4', '$userId', 'Dossier envoyé avec succès !', 'Félicitations, votre demande de bourçe a été soumise. Vous allez recevoir les informations sur le statut de votre demande dans les prochaines semaines.', '$dateTime')";
                                $execute = $db_connect -> query($query);

                                $_SESSION['message']['success'] = "Votre dossier a été envoyé avec succès !";
                                header('location:faire-une-demande-de-bourse.php');
                                exit();
                            } else {
                                $_SESSION['message']['failure'] = "Il y a eu une erreur lors de l'envoi du dossier !";
                                header('location:faire-une-demande-de-bourse.php');
                                exit();
                            }
                        } else {
                        $_SESSION['message']['failure'] = "Tous les fichiers doivent avoir une taille inférieure à 2Mo !";
                        header('location:faire-une-demande-de-bourse.php');
                        exit();
                        }                                                
                    } else {
                        $_SESSION['message']['failure'] = "Veuillez insérer des documents ayant une extension .pdf !";
                        header('location:faire-une-demande-de-bourse.php');
                        exit();
                    }                    
                } else {
                    $_SESSION['message']['failure'] = "Veuillez insérer une image ayant une extension .png, .jpg ou .jpeg !";
                    header('location:faire-une-demande-de-bourse.php');
                    exit();
                }
            }
        }
    }
    
    $query = "select * from applications where applicantId = '".$_SESSION['user'] -> userId."'";
    $data = $db_connect -> query($query);
    if($data) {
        foreach($data as $item) {
            if($item[20] != "Complet") {
                $buttonStatus = "'update'" . " disabled";
            } else {
                $buttonStatus = "submit";
            }
        }
    } else {
        $buttonStatus = "'update'" . " disabled";
    }
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <?php
         require('./program-files/code/html/head.html');
        ?>
        <title>Faire une demande de bourse | userPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
        <script src="http://localhost/dobas.cg/user/program-files/code/js/popup-form.js"></script>
    </head>
    <body>
    <?php require('./program-files/code/html/header.html'); ?>
        <section class="user-main bourse">
            <h4>Faire une demande de bourse</h4>
            <div class="flex">
                <div class="left">
                    <p>Etat d'avancement du dossier</p>
                    <div class="middle">
                        <div class="progression-bar">
                            <div class="progression" style=" width : <?=$progression?>%"> <?="&nbsp;" . $progression . "%"?>
                            </div>
                        </div>
                        <p><b>Informations personnelles :</b><span class="status <?=$personnalInfosC?>"> <?=$personnalInfos?></span></p>
                        <p><b>Photo :</b><span class="status <?=$photoC?>"> <?=$photo?></span></p>
                        <p><b>Demande manuscrite :</b><span class="status <?=$hwdC?>"> <?=$hwd?></span></p>
                        <p><b>Relevé de note :</b><span class="status <?=$hsdNotesC?>"> <?=$hsdNotes?></span></p>
                        <p><b>Attestation de réussite :</b><span class="status <?=$hsdAttestationC?>"> <?=$hsdAttestation?></span></p>
                        <p><b>Casier judiciaire :</b><span class="status <?=$criminalRecordC?>"> <?=$criminalRecord?></span></p>
                        <p><b>Certificat de nationalité :</b><span class="status <?=$nationalityCertificateC?>"> <?=$nationalityCertificate?></span></p>
                        <p><b>Certificat médical :</b><span class="status <?=$medicalCertificateC?>"> <?=$medicalCertificate?></span></p>
                        <p><b>Test VIH :</b><span class="status <?=$hivTestC?>"> <?=$hivTest?></span></p>
                        <p><b>Carnet de vaccination :</b><span class="status <?=$vaccinationBookletC?>"> <?=$vaccinationBooklet?></span></p>
                        <p><b>Status de dossier :</b><span class="status <?=$demandStatusC?>"> <?=$demandStatus?></span></p>
                    </div>
                    <div class="call-to-action">
                        <a href="faire-une-demande-de-bourse.php">Compléter mon dossier</a>
                    </div>
                </div>
                <div class="right">
                    <p>Informations du dossier</p>
                    <div class="informations middle">
                        <p><b>Informations personelles</b></p>
                        <p>
                            Nom : <br>
                            Prénom : <br>
                            Date de naissance : <br>
                            Lieu de naissance : <br>
                            Sexe : <br>
                            Photo : <br>
                        </p>
                        <a href="http://localhost/dobas.cg/user/faire-une-demande-de-bourse/d.php?token=IfSmxknUI7PqZzKLtRZ9H_8h-Gm_s30gJq-tbQ-0" class="button">Completer</a>
                        <p><b>Demande manuscrite</b></p>
                        <p></p>
                        <br>
                        <a href="http://localhost/dobas.cg/user/faire-une-demande-de-bourse/d.php?token=_7Zdii8mw9O2RyxkImTBigtAjl2fm0wlX1bHoAJg" class="button">Completer</a>
                        <br>
                        <p><b>Attestation et relevé de notes</b></p>
                        <br>
                        <a href="http://localhost/dobas.cg/user/faire-une-demande-de-bourse/d.php?token=U3jKiKolBF9_IZB3bmRRUDgrCljSRdZ3zjD_Ksid" class="button">Completer</a>
                        <p><b>Certif. de nationalité et casier judiciaire </b></p>
                        <br>
                        <a href="http://localhost/dobas.cg/user/faire-une-demande-de-bourse/d.php?token=CfejZPXS1eMJ0qDs91QXwHus3RL9sOo_mv4F9EpG" class="button">Completer</a>
                        <p><b>Informations médicales</b></p>
                        <p>
                            
                        </p>
                        <br>
                        <a href="http://localhost/dobas.cg/user/faire-une-demande-de-bourse/d.php?token=3A2_apN7_v6fEsbma54k8PRWs5fBmwjMwUulgncK" class="button">Completer</a>
                        <br><br>
                        <form action="" method="post" class="submit-application">
                            <input type="checkbox" name="infos" id="">  J'ai bien renseigné tous mes noms et tous mes prénoms et toutes les informations que j'ai remplies sont bien correctes *<br><br>
                            <input type="checkbox" name="real-infos" id=""> Je suis informé que si les informations remplies ne sont pas correctes, ma demande ne sera pas validée *<br>
                            <br>
                            <button type="submit" name=<?=$buttonStatus?>>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cloud-arrow-up" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M7.646 5.146a.5.5 0 0 1 .708 0l2 2a.5.5 0 0 1-.708.708L8.5 6.707V10.5a.5.5 0 0 1-1 0V6.707L6.354 7.854a.5.5 0 1 1-.708-.708z"/>
                                    <path d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383m.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8 3a4.53 4.53 0 0 0-2.941 1.1z"/>
                                </svg> Soumettre mon dossier
                            </button>
                        </form>
                    </div>
                    <!-- <form action="" method="post" enctype="multipart/form-data" class="popup">
                        <input type="checkbox" name="infos" id="">  J'ai bien renseigné tous mes noms et tous mes prénoms et toutes les informations que j'ai remplies sont bien correctes *<br><br>
                        <input type="checkbox" name="real-infos" id=""> Je suis informé que si les informations remplies ne sont pas correctes, ma demande ne sera pas validée *<br>
                        <br>
                        <button type="submit" name=<?=$buttonStatus?>>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cloud-arrow-up" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M7.646 5.146a.5.5 0 0 1 .708 0l2 2a.5.5 0 0 1-.708.708L8.5 6.707V10.5a.5.5 0 0 1-1 0V6.707L6.354 7.854a.5.5 0 1 1-.708-.708z"/>
                                <path d="M4.406 3.342A5.53 5.53 0 0 1 8 2c2.69 0 4.923 2 5.166 4.579C14.758 6.804 16 8.137 16 9.773 16 11.569 14.502 13 12.687 13H3.781C1.708 13 0 11.366 0 9.318c0-1.763 1.266-3.223 2.942-3.593.143-.863.698-1.723 1.464-2.383m.653.757c-.757.653-1.153 1.44-1.153 2.056v.448l-.445.049C2.064 6.805 1 7.952 1 9.318 1 10.785 2.23 12 3.781 12h8.906C13.98 12 15 10.988 15 9.773c0-1.216-1.02-2.228-2.313-2.228h-.5v-.5C12.188 4.825 10.328 3 8 3a4.53 4.53 0 0 0-2.941 1.1z"/>
                            </svg> Soumettre mon dossier
                        </button>
                    </form> -->
                </div>
            </div>
        </section>
    </body>
</html>