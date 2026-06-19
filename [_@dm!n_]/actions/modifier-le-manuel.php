<?php
    require('../@@db-connect.php');
    require('../functions.php');
    isAdminConnected();
    isAdminNotSuperAdmin();
    isAdminDefault();

    if (isset($_POST)) {
        if (isset($_POST['submit'])) {
        }
    }
?>
<!DOCTYPE html>
    <html lang="fr">
    <head>
        <?php require('../program-files/code/html/head.html') ?>
        <title>Modifier le manuel | Actions | adminPanel | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
        <?php require('../program-files/code/html/header.html') ?>
        <section class="admin-main admins">
            <div class="flex">
                <div class="left">
                    <h4>Listes des prescriptions</h4>
                    <table>
                        <thead>
                            <th>Action</th>
                            <th class="small-width">Id</th>
                            <th>Titre</th>
                            <th>Contenu</th>
                            <th>Ajouté le</th>
                            <th>Par (admin N°)</th>
                        </thead>
                        <tbody>
                            <?php
                                $query = "select * from manual order by manualDateTime asc";
                                $data = $db_connect -> query($query);
                                foreach ($data as $item) {
                                    ?>
                                    <tr>
                                        <td><a href="?manualId=<?=$item[0]?>" class="pencil">&#9998;</a></td>
                                        <td class="small-width"><?=$item[0]?></td>
                                        <td><?=$item[1]?></td>
                                        <td><?=$item[2]?></td>
                                        <td><?=$item[3]?></td>
                                        <td><?=$item[4]?></td>
                                    </tr>
                                    <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="right">
                    <h4>Ajouter une prescription</h4>
                    <div class="formular">
                        <form action="" method="post">
                            <?php if (isset($_SESSION['message'])): ?>
                                <?php foreach ($_SESSION['message'] as $type => $value): ?>
                                    <p class="form-message <?=$type?>"><span><?=$value?></span><span class="close-form-message" onclick="this.parentElement.remove();">&#10006;</span></p>
                                <?php endforeach; ?>
                                <?php unset($_SESSION['message']); ?>
                            <?php endif; ?>
                            <p class="lefter">Veuillez ajoutez le contenu du mode d'emploi.</p>
                            <input type="text" name="section-title" id="" placeholder="Titre"><br>
                            <!-- <input type="text" name="" id="" placeholder="R : Pour créer un compte dobas, rendez-vous sur la page 'Inscription' et remplissez les champs."><br> -->
                            <textarea name="section-title" id="" cols="30" rows="10" placeholder="Contenu"></textarea>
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