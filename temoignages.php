<?php
    require('@db-connect.php');
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html'); ?>
        <title>Témoignages | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
    <?php require('./program-files/code/html/header.html'); ?>
        <section class="main news-main">
            <h4>Témoignages</h4>
            <p class="big-paragraph">Vous avez déjà obtenu une bourse grâce à la DOBAS et vous souhaitez témoigner ? N'hésitez pas à nous contacter sur WhatsApp au <a href="tel:+242 06 903 5909">06 903 5909</a> et au <a href="tel:+242 06 903 5909">06 818 2022</a> ou à nous envoyer un mail à l'adresse suivante <a href="mailto:contact@dobas.cg">contact@dobas.cg</a>.</p>
            <div class="grid testimonies">
                <?php
                    $query = "select * from testimonies order by testimonyId asc";
                    $data = $db_connect -> query($query);
                    foreach ($data as $item) {
                        ?>
                        <div class="box">
                            <?=$item[2]?>
                            <button disabled><?=$item[1]?></button>
                        </div>
                    <?php
                    }
                ?>
                <div class="box">
                    J'étais un peu sceptique à l'idée de candidater pour une bourse d'étude auprès d'une institution congolaise étant donné tous les problèmes que ça engendre généralement, mais je suis très content de ce que la DOBAS m'a aidé à poursuivre des études en 
                </div>
                <div class="box">
                    Merci beaucoup à la DOBAS, de l'aide financière que j'ai reçu grâce à cette bourse que j'ai obtenu en comptabilité. J'espère que mon témoignage va inspirer plus de personnes à y aller afin de bénéficier de la même opportunité.
                </div>
                <div class="box">
                    Je rends grâce à DIEU de ce que la DOBAS m'a aidé à poursuivre mes études en architecture grâce à une bourse étrangère en France. Et merci de ce que je suis désormais en train de préparer ma soutenance afin d'obtenir ma Licence.
                </div>
            </div>
        </section>
    <?php require('./program-files/code/html/footer.html'); ?>
    </body>
</html>