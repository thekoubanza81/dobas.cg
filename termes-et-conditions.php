<!DOCTYPE html>
<html lang="fr">
    <head>
        <?php require('./program-files/code/html/head.html'); ?>
        <title>Termes et conditions | Direction d'Orientation des Bourses et Aides Scolaires</title>
    </head>
    <body>
    <?php require('./program-files/code/html/header.html'); ?>
        <section class="main privacy-policy-main">
            <h4>Termes et conditions</h4>
            <p class="big-paragraph">
                Les présents termes et conditions d'utilisation ont pour objet l'encadrement juridique des modalités de mise à disposition du site Internet <a href="http://localhost/dobas.cg/">https://www.dobas.cg/</a> et des services par et de définir les conditions d’accès et d’utilisation des services par l'utilisateur.
                <br><br>
                Les présentes conditions générales d'utilisation sont accessibles sur le site à la rubrique "Termes et conditions".
                <br><br>
                Toute inscription ou utilisation du site implique l'acceptation sans aucune réserve ni restriction des présents termes par l'utilisateur.
                <br><br>
                En cas de non-acceptation des présents termes, l'utilisateur se doit de renoncer à l'accès des services proposés sur le site.
            </p>
            <?php
                $query = "select * from terms order by termId asc";
                $data = $db_connect -> query($query);
                foreach ($data as $item) {
                    ?>
                    <h5><?=$item[1]?></h5>
                    <p class="big-paragraph"><?=$item[2]?></p>
                    <?php
                }
            ?>
        </section>
    <?php require('./program-files/code/html/footer.html'); ?>
    </body>
</html>