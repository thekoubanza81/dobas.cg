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
    // } else {
        // $personnalInfos = "incomplet";
        // $photo = "incomplet";
        // $hwd = "incomplet";
        // $hsdNotes = "incomplet";
        // $hsdAttestation = "incomplet";
        // $criminalRecord = "incomplet";
        // $nationalityCertificate = "incomplet";
        // $medicalCertificate = "incomplet";
        // $hivTest = "incomplet";
        // $vaccinationBooklet = "incomplet";
        // $demandStatus = "non soumis";
        // $personnalInfosC = "incomplete";
        // $photoC = "incomplete";
        // $hwdC = "incomplete";
        // $hsdNotesC = "incomplete";
        // $hsdAttestationC = "incomplete";
        // $criminalRecordC = "incomplete";
        // $nationalityCertificateC = "incomplete";
        // $medicalCertificateC = "incomplete";
        // $hivTestC = "incomplete";
        // $vaccinationBookletC = "incomplete";
        // $demandStatusC = "incomplete";
    // }
?>

<!-- Incomplet
En completion
En attente de soumission
En attente de réponse
Accordée
Refusée -->

<!DOCTYPE html>
<html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html'); ?>
        <title>Dashboard | userPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
    <?php require('./program-files/code/html/header.html'); ?>
        <section class="user-main index">
            <div class="flex">
                <div class="left">
                    <div class="top">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                            <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                        </svg>
                        <p>Bonjour ...</p>
                    </div>
                    <div class="middle">
                        <p><b>Identifiant utilisateur : </b> USER-<?=date("Y")?>-0000</p>
                        <p><b>Nom d'utilisateur :</b> @<?=$_SESSION['user'] -> userName?></p>
                        <p><b>Numéro de téléphone :</b> 0<?=$_SESSION['user'] -> userPhoneNumber?></p>
                        <p><b>Adresse mail :</b> <?=$_SESSION['user'] -> userEmailAddress?></p>
                        <p><b>Date de création du compte :</b> <?=$_SESSION['user'] -> accountCreationDate?></p>
                        <p><b>Heure de création du compte :</b> <?=$_SESSION['user'] -> accountCreationTime?></p>
                        <p><b>Dossiers soumis :</b> 0</p>
                    </div>
                    <div class="call-to-action">
                        <a href="profile.php">Modifier mes informations</a>
                    </div>
                </div>
                <div class="right">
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
            </div>
        </section>
    </body>
</html>