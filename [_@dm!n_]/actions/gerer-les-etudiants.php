<?php
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminSuperAdmin();
    isAdminDefault();

    if (isset($_POST)) {
        if (isset($_POST['submit'])) {
            if (empty($_POST["firstname"])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le prénom de l'étudiant !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (strlen($_POST["firstname"]) < 3 || strlen($_POST["firstname"]) > 40) {
                $_SESSION['message']['failure'] = "Le prénom de l'étudiant doit contenir entre 3 et 40 caractères !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (empty($_POST["lastname"])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le nom de l'étudiant !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (strlen($_POST["lastname"]) < 3 || strlen($_POST["lastname"]) > 40) {
                $_SESSION['message']['failure'] = "Le nom de l'étudiant doit contenir entre 3 et 40 caractères !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (empty($_POST["course"])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner la filière !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (strlen($_POST["course"]) < 3 || strlen($_POST["course"]) > 40) {
                $_SESSION['message']['failure'] = "La filière doit contenir entre 3 et 40 caractères !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (empty($_POST['school'])) {
                $_SESSION['message']['failure'] = "Veuillez sélectionner une école !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (empty($_POST['start-year'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner la date estimée de début !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else {
                $applicationId = $_POST['application'];
                $firstname = $_POST['firstname'];
                $lastname = $_POST['lastname'];
                $course = $_POST['course'];
                $school = $_POST['school'];
                $startYear = $_POST['start-year'];
                date_default_timezone_set("Africa/Brazzaville");
                $dateTime = date("Y-m-d G:ia");
                $adminId = $_SESSION['admin'] -> adminId;
                $query = "select ssId from scholarship_students";
                $data = $db_connect -> query($query);
                $i = 0;
                foreach ($data as $item) {
                    $i++;
                }
                if ($i == 0) {
                    $i = 1;
                }
                if ($i >= 1) {
                    if($i > 0 && $i < 10) {
                        $i = "000" . $i;
                    } else if ($i > 9 && $i < 100) {
                        $i = "00" . $i;
                    } else if ($i > 99 && $i < 1000) {
                        $i = "0" . $i;
                    } else if ($i > 999 && $i < 10000) {
                        $i = $i + 0;
                    }
                } else {
                    $_SESSION['message']['failure'] = "Erreur ! " . time() . ". La valeur de i ne correspond pas !";
                    header("location:gerer-les-etudiants.php");
                    exit();
                }
                $codeDOBAS = "DOBAS-" . date("Y") . "-" . $i;
                $status = 'En cycle';
                
                
                $query = mysqli_query($db_connect, "select * from applications where applicationId = '$applicationId'");
                while ($data = mysqli_fetch_array($query)) {
                    $userId = $data['applicantId'];
                }
                $query = mysqli_query($db_connect, "select * from schools where schoolId = '$school'");
                while ($data = mysqli_fetch_array($query)) {
                    $schoolName = $data['schoolName'];
                }
                if(isset($userId) && isset($schoolName)) {
                    $query = "insert into scholarship_students (ssId, applicationId, ssFirstName, ssLastName, ssCourse, ssSchoolId, ssDOBASCode, ssStartYear, ssStatus, ssDateTime, addedBy) values (null, '$applicationId', '$firstname', '$lastname', '$course', '$school', '$codeDOBAS', '$startYear', '$status', '$dateTime', '$adminId')";
                    $data = $db_connect -> query($query);
                    $query = "insert into messages values (null, '4', '$userId', 'Vous êtes désormais un étudiant boursier !', 'En tant qu\'étudiant boursier de la DOBAS, vous devez avoir un code unique pour vous identifer. Voici le votre : \'$codeDOBAS\'. C\'est avec ce code que vous ferez toutes vos justifications. L\'école dans laquelle vous serez est \'$schoolName\'. Veuillez vous rapprocher de cette école afin d\'avoir plus de détails sur la prochaine rentrée académique et sur votre filière qui est \'$course\'.', '$dateTime')";
                    $data = $db_connect -> query($query);
                } else {
                    $_SESSION['message']['failure'] = "Erreur ! " . time() . ". L'identifiant ne correspond pas !";
                    header("location:gerer-les-etudiants.php");
                    exit();
                }

                $_SESSION['message']['success'] = "Nouvel étudiant enregistré avec succès !";
                header("location:gerer-les-etudiants.php");
                exit();
            }
        }
    }

    if(isset($_POST)) {
        if(isset($_GET['ssId']) && isset($_POST['update'])) {
            if (empty($_POST['firstname'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le prénom de l'étudiant !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (!preg_match("#^[A-Za-zéèêàâäîïìûüùôöò' ]+$#", $_POST['firstname'])) {
                $_SESSION['message']['failure'] = "Le prénom de l'étudiant est invalide !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (strlen($_POST['firstname']) < 3 || strlen($_POST['$firstname']) > 40) {
                $_SESSION['message']['failure'] = "Le prénom de l'étudiant doit contenir entre 3 et 40 caractères !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (empty($_POST['lastname'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le nom de l'étudiant !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (!preg_match("#^[A-Za-zéèêàâäîïìûüùôöò' ]+$#", $_POST['lastname'])) {
                $_SESSION['message']['failure'] = "Le nom de l'étudiant est invalide !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (strlen($_POST['lastname']) < 3 || strlen($_POST['$lastname']) > 40) {
                $_SESSION['message']['failure'] = "Le nom de l'étudiant doit contenir entre 3 et 40 caractères !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (empty($_POST['course'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner la filière !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (!preg_match("#^[A-Za-z0-9éèêàâäîïìûüùôöò' ]+$#", $_POST['course'])) {
                $_SESSION['message']['failure'] = "La filière est invalide !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (strlen($_POST['course']) < 3 || strlen($_POST['$course']) > 40) {
                $_SESSION['message']['failure'] = "La filière doit contenir entre 3 et 40 caractères !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (empty($_POST['school'])) {
                $_SESSION['message']['failure'] = "Veuillez sélectionner une école !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else if (empty($_POST['start-year'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner la date estimée de début !";
                header("location:gerer-les-etudiants.php");
                exit();
            } else {
                $applicationId = $_POST['application'];
                $firstname = $_POST['firstname'];
                $lastname = $_POST['lastname'];
                $course = $_POST['course'];
                $school = $_POST['school'];
                $startYear = $_POST['start-year'];
                $adminId = $_SESSION['admin'] -> adminId;
                $verificationCheck = 'Présent';
                $marks = $_POST['marks'];
                $status = $_POST['status'];

                if (isset($_POST['semester'])) {
                    if ($_POST['semester'] == 1) {
                        $query = "update scholarship_students set applicationId = '$applicationId', ssFirstName = '$firstname', ssLastName = '$lastname', ssCourse = '$course', ssSchoolId = '$school', ssStartYear = '$startYear', ssSemesterOnePresenceCheck = '$verificationCheck', ssSemesterOneMarks = '$marks'  where ssId = '$ssId'";
                        $data = $db_connect -> query($query);
                    } else if ($_POST['semester'] == 2) {
                        $query = "update scholarship_students set applicationId = '$applicationId', ssFirstName = '$firstname', ssLastName = '$lastname', ssCourse = '$course', ssSchoolId = '$school', ssStartYear = '$startYear', ssSemesterTwoPresenceCheck = '$verificationCheck', ssSemesterTwoMarks = '$marks'  where ssId = '$ssId'";
                        $data = $db_connect -> query($query);
                    } else if ($_POST['semester'] == 3) {
                        $query = "update scholarship_students set applicationId = '$applicationId', ssFirstName = '$firstname', ssLastName = '$lastname', ssCourse = '$course', ssSchoolId = '$school', ssStartYear = '$startYear', ssSemesterThreePresenceCheck = '$verificationCheck', ssSemesterThreeMarks = '$marks'  where ssId = '$ssId'";
                        $data = $db_connect -> query($query);
                    } else if ($_POST['semester'] == 4) {
                        $query = "update scholarship_students set applicationId = '$applicationId', ssFirstName = '$firstname', ssLastName = '$lastname', ssCourse = '$course', ssSchoolId = '$school', ssStartYear = '$startYear', ssSemesterFourPresenceCheck = '$verificationCheck', ssSemesterFourMarks = '$marks'  where ssId = '$ssId'";
                        $data = $db_connect -> query($query);
                    } else if ($_POST['semester'] == 5) {
                        $query = "update scholarship_students set applicationId = '$applicationId', ssFirstName = '$firstname', ssLastName = '$lastname', ssCourse = '$course', ssSchoolId = '$school', ssStartYear = '$startYear', ssSemesterFivePresenceCheck = '$verificationCheck', ssSemesterFiveMarks = '$marks'  where ssId = '$ssId'";
                        $data = $db_connect -> query($query);
                    } else if ($_POST['semester'] == 6) {
                        $query = "update scholarship_students set applicationId = '$applicationId', ssFirstName = '$firstname', ssLastName = '$lastname', ssCourse = '$course', ssSchoolId = '$school', ssStartYear = '$startYear', ssSemesterSixPresenceCheck = '$verificationCheck', ssSemesterSixMarks = '$marks'  where ssId = '$ssId'";
                        $data = $db_connect -> query($query);
                    } else if ($_POST['semester'] == 7) {
                        $query = "update scholarship_students set applicationId = '$applicationId', ssFirstName = '$firstname', ssLastName = '$lastname', ssCourse = '$course', ssSchoolId = '$school', ssStartYear = '$startYear', ssSemesterSevenPresenceCheck = '$verificationCheck', ssSemesterSevenMarks = '$marks'  where ssId = '$ssId'";
                        $data = $db_connect -> query($query);
                    } else if ($_POST['semester'] == 8) {
                        $query = "update scholarship_students set applicationId = '$applicationId', ssFirstName = '$firstname', ssLastName = '$lastname', ssCourse = '$course', ssSchoolId = '$school', ssStartYear = '$startYear', ssSemesterEightPresenceCheck = '$verificationCheck', ssSemesterEightMarks = '$marks'  where ssId = '$ssId'";
                        $data = $db_connect -> query($query);
                    } else if ($_POST['semester'] == 9) {
                        $query = "update scholarship_students set applicationId = '$applicationId', ssFirstName = '$firstname', ssLastName = '$lastname', ssCourse = '$course', ssSchoolId = '$school', ssStartYear = '$startYear', ssSemesterNinePresenceCheck = '$verificationCheck', ssSemesterNineMarks = '$marks'  where ssId = '$ssId'";
                        $data = $db_connect -> query($query);
                    } else if ($_POST['semester'] == 10) {
                        $query = "update scholarship_students set applicationId = '$applicationId', ssFirstName = '$firstname', ssLastName = '$lastname', ssCourse = '$course', ssSchoolId = '$school', ssStartYear = '$startYear', ssSemesterTenPresenceCheck = '$verificationCheck', ssSemesterTenMarks = '$marks'  where ssId = '$ssId'";
                        $data = $db_connect -> query($query);
                    }
                } else if ($_POST['status']) {
                    $query = "update scholarship_students set applicationId = '$applicationId', ssFirstName = '$firstname', ssLastName = '$lastname', ssCourse = '$course', ssSchoolId = '$school', ssStartYear = '$startYear', ssStatus = '$status'  where ssId = '$ssId'";
                    $data = $db_connect -> query($query);
                } else {
                    $query = "update scholarship_students set applicationId = '$applicationId', ssFirstName = '$firstname', ssLastName = '$lastname', ssCourse = '$course', ssSchoolId = '$school', ssStartYear = '$startYear' where ssId = '$ssId'";
                    $data = $db_connect -> query($query);
                }

                $_SESSION['message']['success'] = "Informations modifiées avec succès !";
                header("location:gerer-les-etudiants.php");
                exit();
            }
        }
    }

    if(isset($_POST)) {
        if(isset($_GET['ssId']) && isset($_POST['delete'])) {
            $ssId = $_GET['ssId'];
            $query = "delete from scholarship_students where ssId = '$ssId'";
            $data = $db_connect -> query($query);

            $_SESSION['message']['success'] = "Informations supprimées avec succès !";
            header("location:gerer-les-etudiants.php");
            exit();

        }
    }

    if(isset($_GET['ssId'])) {
        $ssId = $_GET['ssId'];
        $query = mysqli_query($db_connect, "select * from scholarship_students where ssId = '$ssId'");
        while ($data = mysqli_fetch_array($query)) {
            $applicationId = $data['applicationId'];
            $firstname = $data['ssFirstName'];
            $lastname = $data['ssLastName'];
            $course = $data['ssCourse'];
        }
    }
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Gérer les étudiants | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <h4 class="main-title">Gérer les étudiants</h4>
            <div class="flex">
                <div class="left">
                    <h4>Liste des étudiants</h4>
                    <table>
                        <thead>
                            <th>Action</th>
                            <th>Id</th>
                            <th>Demande N°</th>
                            <th>Prénom(s)</th>
                            <th>Nom(s)</th>
                            <th>Filière</th>
                            <th>Ecole (id)</th>
                            <th>Année de début</th>
                            <th>Semestre 1</th>
                            <th>Moyenne</th>
                            <th>Semestre 2</th>
                            <th>Moyenne</th>
                            <th>Semestre 3</th>
                            <th>Moyenne</th>
                            <th>Semestre 4</th>
                            <th>Moyenne</th>
                            <th>Semestre 5</th>
                            <th>Moyenne</th>
                            <th>Semestre 6</th>
                            <th>Moyenne</th>
                            <th>Semestre 7</th>
                            <th>Moyenne</th>
                            <th>Semestre 8</th>
                            <th>Moyenne</th>
                            <th>Semestre 9</th>
                            <th>Moyenne</th>
                            <th>Semestre 10</th>
                            <th>Moyenne</th>
                            <th>Ajouté le</th>
                            <th>Par (admin N°)</th>
                        </thead>
                        <tbody>
                            <?php
                            $query = "select * from scholarship_students order by ssId asc";
                            $data = $db_connect -> query($query);
                            foreach ($data as $item) {
                                ?>
                                <tr>
                                    <td><a href="?ssId=<?=$item[0]?>" class="pencil">&#9998;</a></td>
                                    <td><?=$item[0]?></td>
                                    <td><?=$item[1]?></td>
                                    <td><?=$item[2]?></td>
                                    <td><?=$item[3]?></td>
                                    <td><?=$item[4]?></td>
                                    <td><?=$item[5]?></td>
                                    <td><?=$item[6]?></td>
                                    <td><?=$item[7]?></td>
                                    <td><?=$item[8]?></td>
                                    <td><?=$item[9]?></td>
                                    <td><?=$item[10]?></td>
                                    <td><?=$item[11]?></td>
                                    <td><?=$item[12]?></td>
                                    <td><?=$item[13]?></td>
                                    <td><?=$item[14]?></td>
                                    <td><?=$item[15]?></td>
                                    <td><?=$item[16]?></td>
                                    <td><?=$item[17]?></td>
                                    <td><?=$item[18]?></td>
                                    <td><?=$item[19]?></td>
                                    <td><?=$item[20]?></td>
                                    <td><?=$item[21]?></td>
                                    <td><?=$item[22]?></td>
                                    <td><?=$item[23]?></td>
                                    <td><?=$item[24]?></td>
                                    <td><?=$item[25]?></td>
                                    <td><?=$item[26]?></td>
                                    <td><?=$item[27]?></td>
                                    <td><?=$item[28]?></td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="right">
                    <h4>Modifier un enregistrement</h4>
                    <div class="formular">
                        <form action="" method="post">
                            <?php if (isset($_SESSION['message'])): ?>
                                <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                    <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                                <?php endforeach; ?>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>
                            <?php
                                date_default_timezone_set("Africa/Brazzaville");
                                $thisYear = date_create("2023-01-01");
                                $thisYear = date_format($thisYear, "Y-m-d");
                                $nextYear = date_create("2023-01-01");
                                $nextYear = date_add($nextYear, date_interval_create_from_date_string("1 year"));
                                $nextYear = date_format($nextYear, "Y-m-d");
                                // echo $thisYear . " - " . $nextYear;
                            ?>
                            <select name="application" id="">
                                <option value="" disabled hidden selected>référence de la demande de bourse (optionnel)</option>
                                <?php
                                    $query = "select applicationId, applicantFirstName, applicantLastName from applications where applicationStatus = 'Accordée' and applicationDateTime > '$thisYear' and applicationDateTime < '$nextYear'";
                                    $data = $db_connect -> query($query);
                                    foreach ($data as $item) {
                                    ?>
                                        <option value="<?=$item[0]?>"><?= $item[1] . " " . $item[2] ?></option>
                                    <?php
                                    }
                                ?>
                            </select>
                            <input type="text" name="firstname" id="" placeholder="prénom de l'étudiant"><br>
                            <input type="text" name="lastname" id="" placeholder="nom de l'étudiant"><br>
                            <input type="text" name="course" id="" placeholder="filière">
                            <select name="school" id="">
                                <option value="" disabled hidden selected>école</option>
                                <?php
                                    $query = "select * from schools order by schoolId asc";
                                    $data = $db_connect -> query($query);
                                    foreach ($data as $item) {
                                        ?>
                                        <option value="<?=$item[0]?>"><?=$item[1]?></option>
                                        <?php
                                    }
                                ?>
                            </select><br>
                            <?php
                                date_default_timezone_set("Africa/Brazzaville");
                                $minDate = date_create(date("y-m-d"));
                                $minDate = date_format($minDate, "Y-m-d");
                                $maxDate = date_create(date("y-m-d"));
                                $maxDate = date_add($maxDate, date_interval_create_from_date_string("60 days"));
                                $maxDate = date_format($maxDate, "Y-m-d");
                                // echo $minDate . " - " . $maxDate;
                            ?>
                            <input type="date" name="start-year" id="" min="<?=$minDate?>"><br>
                            <!-- <input type="text" name="" id="" placeholder=""><br> -->
                            <select name="status" id="">
                                <option value="" disabled selected hidden>statut de l'étudiant</option>
                                <option value="En cycle">En cycle</option>
                                <option value="Abandonné">Abandonné</option>
                                <option value="Cycle fini">Cycle fini</option>
                            </select><br>
                            <select name="semester" id="">
                                <option value="" disabled selected hidden>semestre</option>
                                <option value="1">Semestre 1</option>
                                <option value="2">Semestre 2</option>
                                <option value="3">Semestre 3</option>
                                <option value="4">Semestre 4</option>
                                <option value="5">Semestre 5</option>
                                <option value="6">Semestre 6</option>
                                <option value="7">Semestre 7</option>
                                <option value="8">Semestre 8</option>
                                <option value="9">Semestre 9</option>
                                <option value="10">Semestre 10</option>
                            </select><br>
                            <select name="presence" id="">
                                <option value="" disabled selected hidden>vérification de présence</option>
                                <option value="Présent">Présent</option>
                                <option value="Absent">Absent</option>
                            </select><br>
                            <input type="text" name="marks" id="" minlength="1" maxlenght="5" placeholder="moyenne semestrielle (Ex : 02, 17.76, 09.18)">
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