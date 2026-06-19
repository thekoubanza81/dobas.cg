<?php
    require('functions.php');
    PDOConnect();
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html'); ?>
        <title>Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
    <?php require('./program-files/code/html/header.html'); ?>
        <section class="main index-main">
            <div class="section presentation">
                <img src="./program-files/images/other/student.png" alt="" class="presentation-img">
                <div class="presentation-text">
                    <h4>Bienvenue à la DOBAS</h4>
                    <p>... une institution de premier plan qui se consacre à l'autonomisation des individus par le biais de l'éducation. En tant qu'organisation réputée offrant des bourses d'études, notre mission première est de fournir une aide financière et un soutien aux étudiants méritants qui poursuivent leurs objectifs académiques.</p>
                </div>
            </div><br><br>
            <div class="section announce box">
                <h4>Annonces</h4>
                <?php
                    $data = "";
                    $query = "select * from announces where announceStatus = 'Activée'";
                    $data = $db_connect -> query($query);
                    if (!$data) {
                        ?>
                        <p class="big-paragraph">Aucune annonce pour le moment ! </p>
                        <?php
                    } else {
                            foreach ($data as $item) {
                            ?>
                            <div class="text">
                                <div class="title"><h6><?=$item[1]?></h6></div>
                                <div class="announce big-paragraph"><?=$item[2]?></div>
                            </div>
                            </div>
                            <?php
                        }
                    }
                ?>
            </div><br><br>
            <div class="section">
                <h4>Plus proche de chez vous</h4>
                <p class="big-paragraph">
                    Grâce au site internet de la Direction d'Orientation des Bourses et Aides Scolaires, vous pouvez désormais faire votre demande en soumettant votre dossier en ligne, consulter le statut de votre demande, recevoir des messages de la DOBAS, faire vos demandes grâce à votre compte depuis chez vous et en toute sécurité.
                    <br><br>
                    Vous voulez faire une demande de bourse ? Créez votre compte utilisateur en cliquant <a href="signup.php">ici</a>.
                </p>
            </div><br><br>
            <div class="section">
                <h4>La DOBAS c'est</h4>
                <div class="grid stats">
                    <div class="box">
                        <h6>Plus de 10 000 demandes de bourses</h6>
                    </div>
                    <div class="box">
                        <h6>Des miliers étudiants placés dans des universités</h6>
                    </div>
                    <div class="box">
                        <h6>Et bien d'autres qui encore. Pourquoi pas vous ?</h6>
                    </div>
                </div>
            </div><br><br>
            <div class="section">
                <h4>Témoignages</h4>
                <div class="grid testimonies">
                    <div class="box">
                        Je remercie beaucoup la DOBAS de m'avoir donné cette opportunité immense de pouvoir faire des études supérieures en entrepreunariat malgré mes problèmes financiers. Je recommande vraiment la DOBAS pour tous ceux qui veulent faire avoir des bourses d'études.
                        <button disabled>Loïs Matondo</button>
                    </div>
                    <div class="box">
                        Grâce à la DOBAS, j'ai pu poursuivre mes études supérieures en ressources humaines. La DOBAS a vraiment été avec moi du début à la fin, j'ai été bien orientée et grâce à eux je suis là où j'en suis. Merci à toute l'équipe qui m'a aidé.
                        <button disabled>Rebecca Itoua</button>
                    </div>
                    <div class="box">
                        Sans la DOBAS, je n'aurai pas pu faire des études supérieures en génie informatique. Merci beaucoup à eux car ils m'ont permis de continuer mes études dans un domaine que j'aimais beaucoup et qui me faisait envie depuis très longtemps. Merci encore à toute l'équipe pour leur aide.
                        <button disabled>Samuel Matondo</button>
                    </div>
                </div><br>
                <center><a href="temoignages.php">Découvrez plus de témoignages</a></center>
            </div>
        </section>
    <?php require('./program-files/code/html/footer.html'); ?>
    </body>
</html>