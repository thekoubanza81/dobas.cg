<?php
    session_start();
    require('@@db-connect.php');
    require('functions.php');
    isAdminConnected();
    // var_dump($_SESSION['admin'] -> adminUserName);
    // echo '<br>';
    // var_dump($_SESSION['admin'] -> adminRole);
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html') ?>
        <title>Dashboard | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('./program-files/code/html/header.html') ?>
        <section class="admin-main dashboard">
            <h5>
                <center>
                    <?php
                        if ($_SESSION['admin'] -> adminId == 1) {
                            echo "Bonjour " . $_SESSION['admin'] -> adminUserName;
                        } else if ($_SESSION['admin'] -> adminRole == 'default') {
                            // echo "Bonjour " . $_SESSION['admin'] -> adminRole . " admin";
                            echo "default admin";
                        } else {
                            echo "Bonjour " . strtolower($_SESSION['admin'] -> adminRole) . " " . $_SESSION['admin'] -> adminFirstName . " " . $_SESSION['admin'] -> adminLastName;
                        }
                    ?>
                </center>
            </h5>
            <h4 class="main-title">Tableau de bord</h4>
            <div class="grid dashboard">
                <div class="box">
                    <h3>Nombre d'utilisateurs</h3>
                    <?php
                        $total_users = 0;
                        $data = $db_connect -> query("select * from `users`");
                        foreach ($data as $item) {
                            $total_users++;
                        }
                    ?>
                    <h3><?= $total_users; ?></h3>
                    <a href="listes/utilisateurs.php"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Comptes actifs</h3>
                    <?php
                        $total_users = 0;
                        $data = $db_connect -> query("select * from `users` where accountStatus = 'Actif'");
                        foreach ($data as $item) {
                            $total_users++;
                        }
                    ?>
                    <h3><?= $total_users; ?></h3>
                    <a href="listes/utilisateurs.php?accountStatus='Actif'"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Comptes inactifs</h3>
                    <?php
                        $total_users = 0;
                        $data = $db_connect -> query("select * from `users` where accountStatus = 'Inactif'");
                        foreach ($data as $item) {
                            $total_users++;
                        }
                    ?>
                    <h3><?= $total_users; ?></h3>
                    <a href="listes/utilisateurs.php?accountStatus='Inactif'"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Demandes de bourses</h3>
                    <?php
                        $total_demands = 0;
                        $data = $db_connect -> query("select * from `applications`");
                        foreach ($data as $item) {
                            $total_demands++;
                        }
                    ?>
                    <h3><?= $total_demands; ?></h3>
                    <a href="listes/demandes.php"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Bourses accordées</h3>
                    <?php
                        $granted_demands = 0;
                        $data = $db_connect -> query("select * from `applications` where applicationStatus = 'Accordée'");
                        // $data = $db_connect -> query("select * from `applicants` where `applicationStatus` = 'Accordée'");
                        foreach ($data as $item) {
                            $granted_demands++;
                        }
                    ?>
                    <h3><?= $granted_demands; ?></h3>
                    <a href="listes/demandes.php?applicationStatus='Accordée'"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Bourses refusées</h3>
                    <?php
                        $refused_demands = 0;
                        $data = $db_connect -> query("select * from `applications` where applicationStatus = 'Refusée'");
                        // $data = $db_connect -> query("select * from `applicants` where `applicationStatus` = 'Refusée'");
                        foreach ($data as $item) {
                            $refused_demands++;
                        }
                    ?>
                    <h3><?= $refused_demands; ?></h3>
                    <a href="listes/demandes.php?applicationStatus='Refusée'"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Bourses en attente</h3>
                    <?php
                        $waiting_demands = 0;
                        $data = $db_connect -> query("select * from `applications` where applicationStatus = 'En attente'");
                        // $data = $db_connect -> query("select * from `applicants` where `applicationStatus` = ''");
                        foreach ($data as $item) {
                            $waiting_demands++;
                        }
                    ?>
                    <h3><?= $waiting_demands; ?></h3>
                    <a href="listes/demandes.php?applicationStatus='En attente'"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Etudiants boursiers</h3>
                    <?php
                        $schools = 0;
                        // $data = $db_connect -> query("select * from `scholarship_students`");
                        $data = $db_connect -> query("select * from `scholarship_students`");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/etudiants.php"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Etudiants en cycle</h3>
                    <?php
                        $schools = 0;
                        // $data = $db_connect -> query("select * from `scholarship_students`");
                        $data = $db_connect -> query("select * from `scholarship_students` where ssStatus = 'En cycle'");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/etudiants.php?ssStatus='En cycle'"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Etudiants ayant abandonné</h3>
                    <?php
                        $schools = 0;
                        // $data = $db_connect -> query("select * from `scholarship_students`");
                        $data = $db_connect -> query("select * from `scholarship_students` where ssStatus = 'Abandonné'");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/etudiants.php?ssStatus='Abandonné'"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Etudiants ayant fini</h3>
                    <?php
                        $schools = 0;
                        // $data = $db_connect -> query("select * from `scholarship_students`");
                        $data = $db_connect -> query("select * from `scholarship_students` where ssStatus = 'Cycle fini'");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/etudiants.php?ssStatus='Cycle fini'"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Ecoles partenaires</h3>
                    <?php
                        $schools = 0;
                        $data = $db_connect -> query("select * from `schools`");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/ecoles.php"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Nombre d'admins</h3>
                    <?php
                        $schools = 0;
                        $data = $db_connect -> query("select * from `admins`");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/admins.php"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Nombre d'admins actifs</h3>
                    <?php
                        $schools = 0;
                        $data = $db_connect -> query("select * from `admins` where accountStatus = 'Actif'");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/admins.php?accountStatus='Actif'"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Nombre d'admins inactifs</h3>
                    <?php
                        $schools = 0;
                        $data = $db_connect -> query("select * from `admins` where accountStatus = 'Inactif'");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/admins.php?accountStatus='Inactif'"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Nombre d'annonces</h3>
                    <?php
                        $schools = 0;
                        $data = $db_connect -> query("select * from `announces`");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/annonces.php"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Annonces activées</h3>
                    <?php
                        $schools = 0;
                        $data = $db_connect -> query("select * from `announces` where announceStatus = 'Activée'");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/annonces.php?announceStatus='Activée'"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Annonces désactivées</h3>
                    <?php
                        $schools = 0;
                        $data = $db_connect -> query("select * from `announces` where announceStatus = 'Désactivée'");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/annonces.php?announceStatus='Désactivée'"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Nombre de demandes</h3>
                    <?php
                        $schools = 0;
                        $data = $db_connect -> query("select * from `demands`");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/demandes.php"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Demandes traitées</h3>
                    <?php
                        $schools = 0;
                        $data = $db_connect -> query("select * from `demands` where demandStatus = 'Traitée'");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/demandes.php?demandStatus='Traitée'"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Demandes non traitées</h3>
                    <?php
                        $schools = 0;
                        $data = $db_connect -> query("select * from `demands` where demandStatus = 'Non traitée'");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/demandes.php?demandStatus='Non traitée'"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Nombre de témoignages</h3>
                    <?php
                        $schools = 0;
                        $data = $db_connect -> query("select * from `testimonies`");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/temoignages.php"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Eléments de la FAQ</h3>
                    <?php
                        $schools = 0;
                        $data = $db_connect -> query("select * from `faq`");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/faq.php"><button href="more">Plus</button></a>
                </div>
                <div class="box">
                    <h3>Nombre de messages</h3>
                    <?php
                        $schools = 0;
                        $data = $db_connect -> query("select * from `messages`");
                        foreach ($data as $item) {
                            $schools++;
                        }
                    ?>
                    <h3><?= $schools; ?></h3>
                    <a href="listes/messages.php"><button href="more">Plus</button></a>
                </div>
                <!-- <div class="box">
                    <h3>Nombre de filières</h3> -->
                    <?php
                        // $schools = 0;
                        // $data = $db_connect -> query("select * from `courses`");
                        // foreach ($data as $item) {
                        //     $schools++;
                        // }
                    ?>
                    <!-- <h3><?= $schools; ?></h3> -->
                    <!-- <a href="ecoles-partenaires.php"><button href="more">Plus</button></a>
                </div> -->
                <!-- <div class="box">
                    <h3>Nombre de domaine d'étude</h3> -->
                    <?php
                        // $schools = 0;
                        // $data = $db_connect -> query("select * from `study_domains`");
                        // foreach ($data as $item) {
                        //     $schools++;
                        // }
                    ?>
                    <!-- <h3><?= $schools; ?></h3> -->
                    <!-- <a href="ecoles-partenaires.php"><button href="more">Plus</button></a>
                </div> -->
                <!-- <br><br><br><br><br><br><br><br><br><br><br> -->
                <?php
                    // $day = date("d");
                    // $month = date("m");
                    // $year = date("Y");  
                    // echo 'Destructured date : ', $day, '/', $month, '/', $year, '<br>';

                    // $date = date('d/m/Y');
                    // echo 'Structured date : ', $date, '<br>';
                    
                    // $hour = date("h") + 11;
                    // $minutes = date("i");
                    // $seconds = date("s");
                    // echo $hour, ':', $minutes, ':',$seconds, '<br>';
                ?>
            </div>
        </section>
    </body>
</html>