<?php
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminSuperAdmin();
    isAdminDefault();

    if(isset($_POST)) {
        if (isset($_GET['applicationId']) && isset($_POST['submit'])) {
            if (empty($_POST['application-status'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le statut de la demande !";
                header('location:attribuer-une-bourse.php');
                exit();
            } else if (empty($_POST['justification'])) {
                $_SESSION['message']['failure'] = "Veuillez justifier la réponse !";
                header('location:attribuer-une-bourse.php');
                exit();
            } else {
                date_default_timezone_set("Africa/Brazzaville");
                $verificationCheck = "check";
                $applicationStatus = $_POST['application-status'];
                $justification = $_POST['justification'];
                $adminId = $_SESSION['admin'] -> adminId;
                $applicationId = $_GET['applicationId'];
                $dateTime = date("Y-m-d G:ia");
                
                $query = mysqli_query($db_connect, "select applicantId from applications where applicationId = '$applicationId'");
                while ($data = mysqli_fetch_array($query)) {
                    $userId = $data['applicantId'];
                }


                $query = "update applications set applicationVerificationCheck = '$verificationCheck', applicationStatus = '$applicationStatus', applicationJustification = '$justification', adminId = '$adminId' where applicationId = '$applicationId'";
                $execute = $db_connect -> query($query);
                if ($applicationStatus == "Accordée") {
                    $query = "insert into messages values (null, '$adminId', '$userId', 'Bourse accordée !', 'Félicitations, votre demande de bourçe a été accordée. Vous allez recevoir les informations sur votre filière et l\'école dans laquelle vous serez dans les prochains jours.', '$dateTime')";
                    $execute = $db_connect -> query($query);
                } else {
                    $query = "insert into messages values (null, '$adminId', '$userId', 'Bourse refusée !', 'Malheureusement, votre demande de bourçe a été refusée à cause du motif suivant : '$justification'. Mais ne vous découragez pas, continuez d\'étudier et retentez votre chance une autre fois.', '$dateTime')";
                    $execute = $db_connect -> query($query);
                }
                
                $_SESSION['message']['success'] = "Informations enregistrées avec succès !";
                header('location:attribuer-une-bourse.php');
                exit();
            }
        }
    }

    if (isset($_GET['applicationId'])) {
        $applicationId = $_GET['applicationId'];
        $query = mysqli_query($db_connect, "select * from applications where applicationId = '$applicationId'");
        while ($data = mysqli_fetch_array($query)) {
            $appId = $data['applicationId'];
            $applicantName = $data['applicantFirstName'] . " " . $data['applicantLastName'];
        }
        
    }
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Attribuer une bourse | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <h4 class="main-title">Attribuer une bourse</h4>
            <div class="flex">
                <div class="left">
                    <h4>Liste des demandes de bourse</h4>
                    <table>
                        <thead>
                            <th>Action</th>
                            <th>Id</th>
                            <th>Utilisateur</th>
                            <th>Photo</th>
                            <th>Prénom(s)</th>
                            <th>Nom(s)</th>
                            <th>Date de naissance</th>
                            <th>Lieu de naissance</th>
                            <th>Sex</th>
                            <th>Lettre de demande</th>
                            <th>Relevé de notes</th>
                            <th>Attestation de réussite</th>
                            <th>Casier judiciaire</th>
                            <th>Certificat de nationalité</th>
                            <th>Certificat médical</th>
                            <th>Test VIH</th>
                            <th>Carnet de vaccination</th>
                            <th>Vérification</th>
                            <th>Status</th>
                            <th>Motif (si refus)</th>
                            <th>Traité par (admin N°)</th>
                            <!-- <th></th> -->
                        </thead>
                        <tbody>
                            <?php
                            $query = "select * from applications where applicationStatus = 'En attente' order by applicationId asc";
                            $data = $db_connect -> query($query);
                            foreach ($data as $item) {
                                $firstname = strtolower($item[3]);
                                $lastname = strtolower($item[4]);
                                $concatenate = $lastname . "_" . $firstname;
                                $name = str_replace(' ', '_', $concatenate);
                                ?>
                                <tr>
                                    <td><a href="?applicationId=<?=$item[0]?>" class="pencil">&#9998;</a></td>
                                    <td><?=$item[0]?></td>
                                    <td><?=$item[1]?></td>
                                    <td><a href="<?=$item[20] . $item[2]?>" target="_blank">Voir</a></td>
                                    <td><?=$item[3]?></td>
                                    <td><?=$item[4]?></td>
                                    <td><?=$item[5]?></td>
                                    <td><?=$item[6]?></td>
                                    <td><?=$item[7]?></td>
                                    <td><a href="<?=$item[20] . $item[8]?>" target="_blank">Voir</a></td>
                                    <td><a href="<?=$item[20] . $item[9]?>" target="_blank">Voir</a></td>
                                    <td><a href="<?=$item[20] . $item[10]?>" target="_blank">Voir</a></td>
                                    <td><a href="<?=$item[20] . $item[11]?>" target="_blank">Voir</a></td>
                                    <td><a href="<?=$item[20] . $item[12]?>" target="_blank">Voir</a></td>
                                    <td><a href="<?=$item[20] . $item[13]?>" target="_blank">Voir</a></td>
                                    <td><a href="<?=$item[20] . $item[14]?>" target="_blank">Voir</a></td>
                                    <td><a href="<?=$item[20] . $item[15]?>" target="_blank">Voir</a></td>
                                    <td><?=$item[16]?></td>
                                    <td><?=$item[18]?></td>
                                    <td><?=$item[19]?></td>
                                    <td><?=$item[20]?></td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="right">
                    <h4>Modifier le statut de la bourse</h4>
                    <div class="formular">
                        <form action="" method="post">
                            <?php if (isset($_SESSION['message'])): ?>
                                <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                    <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                                <?php endforeach; ?>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>
                            <?php
                                if(isset($_GET['applicationId'])) {
                                ?>
                                <p class="lefter advice">
                                    <p>Identifiant : <?=$appId?></p>
                                    <p>Nom : <?=$applicantName?></p>
                                </p>
                                <?php
                                }
                            ?>
                            <select name="application-status" id="">
                                <option value="" disabled selected hidden>status de la bourse</option>
                                <option value="Accordée">Accordée</option>
                                <option value="Refusée">Refusée</option>
                            </select><br>
                            <select name="justification" id="">
                                <option value="" disabled selected hidden>motif si refus</option>
                                <option value="Manque de cohérence dans le projet d'étude">Manque de cohérence dans le projet d'étude</option>
                                <option value="Dossier incomplet">Dossier incomplet</option>
                                <option value="Informations non correspondantes">Informations non correspondantes</option>
                                <option value="Critère(s) d\'admissibilité non rempli(s)">Critère(s) d'admissibilité non rempli(s)</option>
                                <option value="null">null</option>
                            </select><br>
                            <input type="submit" name="submit" value="Enregistrer">
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </body>
</html>