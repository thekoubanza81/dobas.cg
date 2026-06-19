<?php
    session_start();
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminSuperAdmin();
    isAdminDefault();

    $date = "";
    $time = "";
    $candidate = "";
    $appointmentStatus = "";

    if (isset($_POST)) {
        if (isset($_POST['submit'])) {
            if (empty($_POST['rdv-date'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner la date du rendez-vous !";
                header("location:programmer-un-entretien.php");
                exit();
            } else if (empty($_POST['rdv-time'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner l'heure du rendez-vous !";
                header("location:programmer-un-entretien.php");
                exit();
            } else if (empty($_POST['candidate'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner l'utilisateur convoqué !";
                header("location:programmer-un-entretien.php");
                exit();
            } else if (empty($_POST['appointment-status'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le statut de l'entretien !";
                header("location:programmer-un-entretien.php");
                exit();
            } else {
                date_default_timezone_set("Africa/Brazzaville");
                $date = $_POST['rdv-date'];
                $time = $_POST['rdv-time'];
                $candidate = $_POST['candidate'];
                $appointmentStatus = $_POST['appointment-status'];
                $admin = $_SESSION['admin'] -> adminId;
                $dateTime = date("Y-m-d G:ia");

                $query = "insert into appointments values (null, '$date', '$time', null, '$candidate', '$appointmentStatus', '$dateTime','$admin')";
                $execute = $db_connect -> query($query);
                $query = "insert into messages values (null, '$admin', '$candidate', 'Vous avez un rendez-vous !', 'Vous avez un rendez-vous programmé avec un conseiller de la DOBAS le $date à $time. Veuillez être à l\'heure.', '$dateTime')";
                $execute = $db_connect -> query($query);
                
                $_SESSION['message']['failure'] = "Informations enregistrées avec succès !";
                header("location:programmer-un-entretien.php");
                exit();
            }
        }
    }

    if (isset($_POST)) {
        if (isset($_GET['appointmentId']) && isset($_POST['update'])) {
            if (empty($_POST['rdv-date'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner la date du rendez-vous !";
                header("location:programmer-un-entretien.php");
                exit();
            } else if (strlen($_POST['rdv-date']) < 8 || strlen($_POST['rdv-date']) > 8) {
                $_SESSION['message']['failure'] = "La date que vous avez entré est invalide !";
                header("location:programmer-un-entretien.php");
                exit();
            } else if (empty($_POST['rdv-time'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner l'heure du rendez-vous !";
                header("location:programmer-un-entretien.php");
                exit();
            } else if (strlen($_POST['rdv-time']) < 4 || strlen($_POST['rdv-time']) > 4) {
                $_SESSION['message']['failure'] = "L'heure que vous avez entré est invalide !";
                header("location:programmer-un-entretien.php");
                exit();
            } else if (empty($_POST['candidate'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner l'utilisateur convoqué !";
                header("location:programmer-un-entretien.php");
                exit();
            } else if (empty($_POST['appointment-status'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le statut de l'entretien !";
                header("location:programmer-un-entretien.php");
                exit();
            } else {
                $date = $_POST['rdv-date'];
                $time = $_POST['rdv-time'];
                $candidate = $_POST['candidate'];
                $appointmentStatus = $_POST['appointment-status'];
                $admin = $_SESSION['admin'] -> adminId;
                $appointmentId = $_GET['appointmentId'];

                $query = "update appointments set appointmentDate = '$date', appointmentTime = '$time', appointer = '$candidate', appointmentStatus = '$appointmentStatus', appointedBy = '$admin' where appointmentId = '$appointmentId'";
                $execute = $db_connect -> query($query);
                
                $_SESSION['message']['failure'] = "Informations modifiées avec succès !";
                header("location:programmer-un-entretien.php");
                exit();
            }
        }
    }

    if (isset($_POST)) {
        if (isset($_GET['appointmentId']) && isset($_POST['delete'])) {
            $appointmentId = $_GET['appointmentId'];
            $query = "delete from appointments where appointmentId = '$appointmentId'";
            $execute = $db_connect -> query($query);
            
            $_SESSION['message']['failure'] = "Informations supprimées avec succès !";
            header("location:programmer-un-entretien.php");
            exit();
        }
    }

    if (isset($_GET['appointmentId'])) {
        $appointmentId = $_GET['appointmentId'];
        $query = mysqli_query($db_connect, "select * from appointments where appointmentId = '$appointmentId'");
        while ($data = mysqli_fetch_array($query)) {
            $date = $data['appointmentDate'];
            $time = $data['appointmentTime'];
            $candidate = $data['appointer'];
            $appointmentStatus = $data['appointment-status'];
        }
    }
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Programmer un entretien | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <div class="flex">
                <div class="left">
                    <h4>Listes des entretiens</h4>
                    <table>
                        <thead>
                            <th>Action</th>
                            <th class="small-width">Id</th>
                            <th>Date de rendez-vous</th>
                            <th>Heure de rendez-vous</th>
                            <th>Candidat</th>
                            <th>Date et heure de programmation</th>
                            <th>Statut</th>
                            <th>Programmé par (admin N°)</th>
                        </thead>
                        <tbody>
                            <?php
                                $query = "select * from appointments order by appointmentDate asc, appointmentStatus asc";
                                $data = $db_connect -> query($query);
                                foreach ($data as $item) {
                                    ?>
                                    <tr>
                                        <td><a href="?appointmentId=<?=$item[0]?>" class="pencil">&#9998;</a></td>
                                        <td class="small-width"><?=$item[0]?></td>
                                        <td><?=$item[1]?></td>
                                        <td><?=$item[2]?></td>
                                        <td><?=$item[3]?></td>
                                        <td><?=$item[4]?></td>
                                        <td><?=$item[5]?></td>
                                        <td><?=$item[6]?></td>
                                    </tr>
                                    <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="right">
                    <h4 class="main-title">Ajouter un entretien</h4>
                    <div class="formular">
                        <form action="" method="post">
                            <?php if (isset($_SESSION['message'])): ?>
                                <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                    <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                                <?php endforeach; ?>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>
                            <p class="lefter">Veuillez rentrer les informations relatives à l'entretien en remplissant le formulaire ci-dessous.</p>
                            <!-- <input type="file" name="announce-cover" placeholder="veuillez sélectionner un fichier"><br> -->
                            <!-- <input type="text" name="announce-title" value="<?=$title?>" placeholder="titre de l'announce"><br> -->
                            <?php
                                date_default_timezone_set("Africa/Brazzaville");
                                $minDate = date_create(date("y-m-d"));
                                $minDate = date_format($minDate, "Y-m-d");
                                $maxDate = date_create(date("y-m-d"));
                                $maxDate = date_add($maxDate, date_interval_create_from_date_string("60 days"));
                                $maxDate = date_format($maxDate, "Y-m-d");
                                // echo $minDate . " - " . $maxDate;
                            ?>
                            <input type="date" name="rdv-date" placeholder="YYYY-MM-DD" value="<?=$date?>" min="<?php echo $minDate ?>" max="<?php echo $maxDate ?>" id=""><br>
                            <input type="time" name="rdv-time" value="<?=$time?>" id=""><br>
                            <select name="candidate" id="">
                                <option value="" disabled hidden selected>candidat</option>
                                <?php
                                    $query = "select * from users where accountStatus = 'Actif' order by userId asc";
                                    $data = $db_connect -> query($query);
                                    foreach ($data as $item) {
                                        ?>
                                        <option value="<?=$item[0]?>"><?=$item[0] . " -- " . $item[1]?></option>
                                        <?php
                                    }
                                ?>
                            </select><br>
                            <select name="appointment-status" id="">
                                <option value="" disabled hidden selected>status</option>
                                <option value="En attente">En attente</option>
                                <option value="Annulé">Annulé</option>
                                <option value="Reporté">Reporté</option>
                                <option value="Passé">Passé</option>
                            </select><br>
                            <input type="submit" name="submit" value="Enregistrer">
                            <input type="submit" name="update" value="Modifier">
                            <input type="submit" name="delete" value="Supprimer">
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </body>
</html>