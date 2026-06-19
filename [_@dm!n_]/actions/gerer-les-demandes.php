<?php
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminSuperAdmin();
    isAdminDefault();

    if(isset($_POST)) {
        if (isset($_GET['demandId']) && isset($_POST['submit'])) {
            if (empty($_POST['demand-status'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le statut de la demande !";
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

    if (isset($_GET['demandId'])) {
        $demandId = $_GET['demandId'];
        $query = mysqli_query($db_connect, "select * from demands where demandId = '$demandId'");
        while ($data = mysqli_fetch_array($query)) {
            $demandId = $data['demandId'];
            $codeDOBAS = $data['demandDOBASCode'];
        }
        
    }
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Gérer les demandes | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <h4 class="main-title">Gérer les demandes</h4>
            <div class="flex">
                <div class="left">
                    <h4>Liste des demandes</h4>
                    <table>
                        <thead>
                            <th>Action</th>
                            <th>Id</th>
                            <th>Sujet</th>
                            <th>Code DOBAS</th>
                            <th>Contenu</th>
                            <th>Utilisateur</th>
                            <th>Date et heure de demande</th>
                            <th>Statut de la demande</th>
                            <th>Vérifiée par</th>
                            <!-- <th></th> -->
                        </thead>
                        <tbody>
                            <?php
                            $query = "select * from demands where demandStatus = 'Non traitée' order by demandId asc";
                            $data = $db_connect -> query($query);
                            foreach ($data as $item) {
                                ?>
                                <tr>
                                    <td><a href="?demandId=<?=$item[0]?>" class="pencil">&#9998;</a></td>
                                    <td><?=$item[0]?></td>
                                    <td><?=$item[1]?></td>
                                    <td><?=$item[2]?></td>
                                    <td><?=$item[3]?></td>
                                    <td><?=$item[4]?></td>
                                    <td><?=$item[5]?></td>
                                    <td><?=$item[6]?></td>
                                    <td><?=$item[7]?></td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="right">
                    <h4>Modifier le statut de la demande</h4>
                    <div class="formular">
                        <form action="" method="post">
                            <?php if (isset($_SESSION['message'])): ?>
                                <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                    <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                                <?php endforeach; ?>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>
                            <?php
                                if(isset($_GET['demandId'])) {
                                ?>
                                <p class="lefter advice">
                                    <p>Identifiant : <?=$demandId?></p>
                                    <p>Code DOBAS : <?=$codeDOBAS?></p>
                                </p>
                                <?php
                                }
                            ?>
                            <select name="demand-status" id="">
                                <option value="" disabled selected hidden>status de la demande</option>
                                <option value="Traitée">Traitée</option>
                            </select><br>
                            <input type="submit" name="submit" value="Enregistrer">
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </body>
</html>