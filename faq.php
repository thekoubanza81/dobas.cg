<!DOCTYPE html>
<html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html'); ?>
        <title>FAQ | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
    <?php require('./program-files/code/html/header.html'); ?>
        <section class="main privacy-policy-main">
            <h4>FAQ</h4>
            <p class="big-paragraph">Vous avez une question à laquelle aucune de réponses ci-dessous ne répond ? N'hésitez pas à nous contacter sur WhatsApp au <a href="tel:+242 06 903 5909">06 903 5909</a> et au <a href="tel:+242 06 903 5909">06 818 2022</a> ou à nous envoyer un mail à l'adresse suivante <a href="mailto:contact@dobas.cg">contact@dobas.cg</a>.</p>
             <?php
                $query = "select * from faq order by faqId asc";
                $data = $db_connect -> query($query);
                foreach ($data as $item) {
                    ?>
                    <h5 class="question"><?=$item[1]?></h5>
                    <p class="big-paragraph answer"><?=$item[2]?></p>
                    <?php
                }
             ?>
        </section>
    <?php require('./program-files/code/html/footer.html'); ?>
    </body>
</html>