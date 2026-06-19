<?php
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminSuperAdmin();
    isAdminDefault();

    if (isset($_POST)) {
        if (isset($_POST['submit'])) {
            if (empty($_POST['school-name'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le nom de l'école !";
                header("location:ajouter-une-ecole.php");
                exit();
            } else if (strlen($_POST['school-name']) < 3 || strlen($_POST['school-name']) > 80) {
                $_SESSION['message']['failure'] = "Le nom de l'école doit contenir entre 3 et 80 caractères !";
                header("location:ajouter-une-ecole.php");
                exit();
            } else if (empty($_POST['school-country'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le pays dans lequel se trouve l'école !";
                header("location:ajouter-une-ecole.php");
                exit();
            } else if (empty($_POST['school-city'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner la ville dans laquelle se trouve l'école !";
                header("location:ajouter-une-ecole.php");
                exit();
            } else if (strlen($_POST['school-city']) < 3 || strlen($_POST['school-city']) > 30) {
                $_SESSION['message']['failure'] = "Le nom de la ville doit contenir entre 3 et 30 caractères !";
                header("location:ajouter-une-ecole.php");
                exit();
            } else if (empty($_POST['school-address'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner l'adresse de l'école !";
                header("location:ajouter-une-ecole.php");
                exit();
            } else if (strlen($_POST['school-address']) < 8 || strlen($_POST['school-address']) > 100) {
                $_SESSION['message']['failure'] = "L'adresse de l'école doit contenir entre 8 et 100 caractères !";
                header("location:ajouter-une-ecole.php");
                exit();
            } else {
                $name = $_POST['school-name'];
                $country = $_POST['school-country'];
                $city = $_POST['school-city'];
                $address = $_POST['school-address'];
                date_default_timezone_set("Africa/Brazzaville");
                $date = date("y/m/d G:ia");
                $admin = $_SESSION['admin'] -> adminId;

                $query = "insert into schools values (null, '$name', '$country', '$city', '$address', '$date', '$admin')";
                $execute = $db_connect -> query($query);

                $_SESSION['message']['success'] = "Informations enregistrées avec succès !";
                header("location:ajouter-une-ecole.php");
                exit();
            }
        }
    }

    if (isset($_POST)) {
        if (isset($_GET['schoolId']) && isset($_POST['update'])) {
            if (empty($_POST['school-name'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le nom de l'école !";
                header("location:ajouter-une-ecole.php");
                exit();
            } else if (strlen($_POST['school-name']) < 3 || strlen($_POST['school-name']) > 80) {
                $_SESSION['message']['failure'] = "Le nom de l'école doit contenir entre 3 et 80 caractères !";
                header("location:ajouter-une-ecole.php");
                exit();
            } else if (empty($_POST['school-country'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner le pays dans lequel se trouve l'école !";
                header("location:ajouter-une-ecole.php");
                exit();
            } else if (empty($_POST['school-city'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner la ville dans laquelle se trouve l'école !";
                header("location:ajouter-une-ecole.php");
                exit();
            } else if (strlen($_POST['school-city']) < 3 || strlen($_POST['school-city']) > 30) {
                $_SESSION['message']['failure'] = "Le nom de la ville doit contenir entre 3 et 30 caractères !";
                header("location:ajouter-une-ecole.php");
                exit();
            } else if (empty($_POST['school-address'])) {
                $_SESSION['message']['failure'] = "Veuillez renseigner l'adresse de l'école !";
                header("location:ajouter-une-ecole.php");
                exit();
            } else if (strlen($_POST['school-address']) < 8 || strlen($_POST['school-address']) > 100) {
                $_SESSION['message']['failure'] = "L'adresse de l'école doit contenir entre 8 et 100 caractères !";
                header("location:ajouter-une-ecole.php");
                exit();
            } else {
                $name = $_POST['school-name'];
                $country = $_POST['school-country'];
                $city = $_POST['school-city'];
                $address = $_POST['school-address'];
                $admin = $_SESSION['admin'] -> adminId;
                $schoolId = $_GET['schoolId'];

                $query = "update schools set schoolName = '$name', schoolCountry = '$country', schoolCity = '$city', schoolAddress = '$address', addedBy = '$admin' where schoolId = '$schoolId'";
                $execute = $db_connect -> query($query);

                $_SESSION['message']['success'] = "Informations modifiées avec succès !";
                header("location:ajouter-une-ecole.php");
                exit();
            }
        }
    }
    
    if (isset($_POST)) {
        if (isset($_GET['schoolId']) && isset($_POST['delete'])) {
            $schoolId = $_GET['schoolId'];
            $query = "delete from schools where schoolId = '$schoolId'";
            $execute = $db_connect -> query($query);

            $_SESSION['message']['success'] = "Informations supprimées avec succès !";
            header("location:ajouter-une-ecole.php");
            exit();
        }
    }

    if (isset($_GET['schoolId'])) {
        $schoolId = $_GET['schoolId'];
        $query = mysqli_query($db_connect, "select * from schools where schoolId = '$schoolId'");
        while ($data = mysqli_fetch_array($query)) {
            $schoolName = $data['schoolName'];
            $schoolCountry = $data['schoolCountry'];
            $schoolCity = $data['schoolCity'];
            $schoolAddress = $data['schoolAddress'];
        }
    }
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Ajouter une école | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <div class="flex">
                <div class="left">
                    <h4>Liste des écoles</h4>
                    <table>
                        <thead>
                            <th>Action</th>
                            <th>Id</th>
                            <th>Nom</th>
                            <th>Pays</th>
                            <th>Ville</th>
                            <th>Adresse</th>
                            <th>Ajoutée le</th>
                            <th>Par (admin N°)</th>
                        </thead>
                        <tbody>
                            <?php
                                $query = "select * from schools order by schoolId asc";
                                $data = $db_connect -> query($query);
                                foreach ($data as $item) {
                                    ?>
                                    <tr>
                                        <td><a href="?schoolId=<?=$item[0]?>" class="pencil">&#9998;</a></td>
                                        <td><?=$item[0]?></td>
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
                    <h4 class="main-title">Ajouter une école</h4>
                    <div class="formular">
                        <form action="" method="post">
                            <!-- <input type="file" name="school-photo" id=""><br> -->
                            <input type="text" name="school-name" id="" value="<?=$schoolName?>" placeholder="nom de l'école">
                            <select name="school-country" id="">
                                <option value="">pays</option>
                                <option value="Congo">Congo</option>
                            </select>
                            <input type="text" name="school-city" value="<?=$schoolCity?>" id="" placeholder="ville de l'école">
                            <input type="text" name="school-address" id="" value="<?=$schoolAddress?>" placeholder="adresse de l'école">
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